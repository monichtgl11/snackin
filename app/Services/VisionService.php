<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Throwable;

class VisionService
{
    /**
     * Analisis foto jajanan.
     *
     * Tanpa kunci API, kami TIDAK mengarang hasil deteksi. Frontend tetap bisa
     * memakai keyword yang diketik pengguna sebagai fallback.
     *
     * @return array{detected_label:?string, confidence:?float, keywords:array<int,string>, note:?string, available:bool}
     */
    public function analyze(?UploadedFile $photo, ?string $keyword): array
    {
        $fallback = [
            'detected_label' => null,
            'confidence' => null,
            'keywords' => $this->keywordTerms($keyword),
            'note' => null,
            'available' => false,
        ];

        $key = trim((string) config('services.vision.key'));
        if (! $photo || $key === '' || str_starts_with($key, 'sk-xxxx')) {
            $fallback['note'] = $photo
                ? 'Pencarian foto belum aktif karena kunci API vision belum diisi. Ketik nama jajanan untuk mencari.'
                : null;

            return $fallback;
        }

        try {
            $endpoint = (string) config('services.vision.endpoint', 'https://api.openai.com/v1/chat/completions');
            $model = (string) config('services.vision.model', 'gpt-4o-mini');

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $key,
                'Content-Type' => 'application/json',
            ])->timeout(20)->post($endpoint, [
                'model' => $model,
                'temperature' => 0,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Kamu adalah asisten katalog marketplace jajanan Indonesia. '
                            . 'Identifikasi makanan ringan/camilan pada foto. Balas HANYA JSON valid dengan bentuk: '
                            . '{"label":"nama jajanan singkat","confidence":0.0,"keywords":["kata kunci 1","kata kunci 2"]}. '
                            . 'Gunakan Bahasa Indonesia. Jika bukan jajanan, isi label dengan null.',
                    ],
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => 'Identifikasi jajanan pada foto ini untuk pencarian produk.'],
                            ['type' => 'image_url', 'image_url' => [
                                'url' => 'data:' . ($photo->getMimeType() ?: 'image/jpeg') . ';base64,' . base64_encode((string) file_get_contents($photo->getRealPath())),
                            ]],
                        ],
                    ],
                ],
            ]);

            if (! $response->successful()) {
                $fallback['note'] = 'Foto belum bisa dianalisis otomatis. Coba ketik nama jajanan ya.';

                return $fallback;
            }

            $content = $response->json('choices.0.message.content', '');
            $parsed = $this->parseJson($content);
            if (! $parsed) {
                $fallback['note'] = 'Hasil analisis foto tidak dikenali. Coba ketik nama jajanan ya.';

                return $fallback;
            }

            $label = isset($parsed['label']) && is_string($parsed['label']) && trim($parsed['label']) !== ''
                ? trim($parsed['label'])
                : null;

            return [
                'detected_label' => $label,
                'confidence' => isset($parsed['confidence']) && is_numeric($parsed['confidence'])
                    ? round(min(1, max(0, (float) $parsed['confidence'])), 2)
                    : null,
                'keywords' => $this->keywordTerms($keyword, $parsed['keywords'] ?? []),
                'note' => $label ? null : 'Foto ini belum dikenali sebagai jajanan. Coba foto lain atau ketik namanya.',
                'available' => true,
            ];
        } catch (Throwable $e) {
            report($e);
            $fallback['note'] = 'Analisis foto sedang terganggu. Silakan ketik nama jajanan dulu ya.';

            return $fallback;
        }
    }

    /** @return array<int,string> */
    private function keywordTerms(?string $keyword, mixed $extra = []): array
    {
        $terms = [(string) $keyword];
        if (is_array($extra)) {
            foreach ($extra as $value) {
                if (is_string($value)) $terms[] = $value;
            }
        }

        return collect($terms)
            ->map(fn ($v) => trim(preg_replace('/[^\p{L}\p{N}\s-]+/u', ' ', mb_strtolower($v)) ?? ''))
            ->filter(fn ($v) => mb_strlen($v) >= 3)
            ->unique()
            ->take(8)
            ->values()
            ->all();
    }

    /** @return array<string,mixed>|null */
    private function parseJson(string $content): ?array
    {
        $clean = trim($content);
        $clean = preg_replace('/^```(?:json)?\s*/i', '', $clean) ?? $clean;
        $clean = preg_replace('/\s*```$/', '', $clean) ?? $clean;

        $data = json_decode($clean, true);

        return is_array($data) ? $data : null;
    }
}
