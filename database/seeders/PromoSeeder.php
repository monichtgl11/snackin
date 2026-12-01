<?php

namespace Database\Seeders;

use App\Models\{Banner, Coupon, FlashSale, Product};
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $flash = [
            ['Kopi Arabika Gayo 250g', 79000, 40, 2],
            ['Sambal Roa Botol', 35000, 60, 3],
        ];

        foreach ($flash as [$name, $price, $quota, $days]) {
            $product = Product::where('name', $name)->first();
            if (! $product) continue;

            FlashSale::firstOrCreate(
                ['product_id' => $product->id],
                [
                    'flash_price' => $price,
                    'quota' => $quota,
                    'sold' => 0,
                    'starts_at' => now()->subHour(),
                    'ends_at' => now()->addDays($days),
                    'is_active' => true,
                ]
            );
        }

        foreach ([
            ['SNACKIN10', 'percent', 10, 100000, 100, 7],
            ['HEMAT25K', 'fixed', 25000, 200000, 50, 3],
            ['BARU15', 'percent', 15, 50000, 100, 14],
            ['ONGKIR0', 'shipping', 100, 50000, 100, 7],
        ] as [$code, $type, $value, $min, $quota, $days]) {
            Coupon::firstOrCreate(
                ['code' => $code],
                [
                    'type' => $type,
                    'value' => $value,
                    'min_purchase' => $min,
                    'quota' => $quota,
                    'used_count' => 0,
                    'expires_at' => now()->addDays($days),
                    'is_active' => true,
                ]
            );
        }

        Banner::firstOrCreate(
            ['title' => 'Flash Sale Akhir Pekan'],
            [
                'subtitle' => 'Harga spesial dari toko pilihan, kuota terbatas. Cek sebelum kehabisan!',
                'link' => '#flash-sale',
                'is_active' => true,
            ]
        );

        Banner::firstOrCreate(
            ['title' => 'Voucher belanja Snackin'],
            [
                'subtitle' => 'Pakai kode SNACKIN10 saat checkout dan hemat 10% dari subtotal cemilan.',
                'link' => '/keranjang',
                'is_active' => true,
            ]
        );
    }
}
