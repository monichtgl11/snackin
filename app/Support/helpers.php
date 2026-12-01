<?php

use App\Models\FlashSale;
use App\Models\Notification as InboxNotification;
use App\Models\Setting;
use App\Models\User;

if (! function_exists('flash_info')) {
    /** Flash sale aktif untuk produk tertentu (di-cache per request). */
    function flash_info($product): ?FlashSale
    {
        static $cache = [];

        if (is_numeric($product)) {
            $id = (int) $product;
        } else {
            $id = (int) ($product->id ?? 0);
        }
        if (! $id) return null;

        if (! array_key_exists($id, $cache)) {
            $cache[$id] = FlashSale::query()->active()->where('product_id', $id)->first();
        }
        return $cache[$id];
    }
}

if (! function_exists('effective_price')) {
    /** Harga yang dipakai pembeli: selalu harga normal (tanpa promo). */
    function effective_price($product): int
    {
        return (int) ($product->price ?? 0);
    }
}

if (! function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp ' . number_format((int) $amount, 0, ',', '.');
    }
}

if (! function_exists('display_categories')) {
    /** Kategori tampilan tambahan: tidak disimpan di DB, dipakai lintas halaman. */
    function display_categories(): array
    {
        return [
            ['name' => 'Buah', 'slug' => 'buah', 'icon' => 'apple'],
            ['name' => 'Minuman', 'slug' => 'minuman', 'icon' => 'cup-soda'],
        ];
    }
}

if (! function_exists('notify_user')) {
    /** Notifikasi in-app untuk satu pengguna. */
    function notify_user($userId, string $title, string $body, ?string $type = null, ?string $link = null): void
    {
        $userId = (int) $userId;
        if (! $userId) return;

        InboxNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'link' => $link,
        ]);
    }
}

if (! function_exists('notify_role')) {
    /** Notifikasi in-app untuk semua pengguna aktif pada satu role. */
    function notify_role(string $role, string $title, string $body, ?string $type = null, ?string $link = null): void
    {
        User::where('role', $role)->where('is_active', true)->each(
            fn (User $user) => notify_user($user->id, $title, $body, $type, $link)
        );
    }
}

if (! function_exists('setting_value')) {
    /** Nilai pengaturan dari database (di-cache per request). */
    function setting_value(string $key, $default = null)
    {
        static $cache = [];

        if (! array_key_exists($key, $cache)) {
            $cache[$key] = Setting::where('key', $key)->value('value');
        }

        return $cache[$key] ?? $default;
    }
}

if (! function_exists('commission_rate')) {
    /** Rate komisi aktif (persen), diambil dari tabel settings. */
    function commission_rate(): float
    {
        return (float) setting_value('commission_rate', config('midtrans.commission_rate', 5));
    }
}
