<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpenDisputeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user() && $this->user()->role === 'customer';
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'min:10', 'max:2000'],
            'evidence' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Alasan sengketa wajib diisi.',
            'reason.min' => 'Alasan sengketa minimal 10 karakter agar jelas.',
            'reason.max' => 'Alasan sengketa maksimal 2000 karakter.',
            'evidence.image' => 'Bukti harus berupa gambar.',
            'evidence.mimes' => 'Format bukti harus JPG, PNG, atau WebP.',
            'evidence.max' => 'Ukuran bukti maksimal 2 MB.',
        ];
    }
}
