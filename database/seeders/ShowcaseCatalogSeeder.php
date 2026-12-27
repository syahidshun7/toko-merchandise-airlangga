<?php

namespace Database\Seeders;

use App\Models\{Category, Product};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Storage};

class ShowcaseCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Fixed slugs make repeated runs safe. Existing/archived products are never overwritten.
        $rows = [
            ['hoodie-navy', 'Hoodie Navy Airlangga', 'Pakaian', 'hoodie', 185000, 24, true],
            ['hoodie-po', 'Hoodie Angkatan Pre-Order', 'Pakaian', 'hoodie', 195000, 0, false, 'po'],
            ['kaus-navy', 'Kaus Navy Airlangga', 'Pakaian', 'kaus', 85000, 36, true],
            ['kaus-komunitas', 'Kaus Komunitas Sekolah PO', 'Pakaian', 'kaus', 90000, 0, false, 'po'],
            ['topi-sekolah', 'Topi Navy Sekolah', 'Aksesori', 'topi', 75000, 20, true],
            ['topi-angkatan', 'Topi Angkatan PO', 'Aksesori', 'topi', 80000, 0, false, 'po'],
            ['tumbler-putih', 'Tumbler Putih 500 ml', 'Tumbler & Botol', 'tumbler', 95000, 18, true],
            ['tumbler-kegiatan', 'Tumbler Paket Kegiatan', 'Tumbler & Botol', 'tumbler', 89000, 12, false],
            ['tas-kanvas', 'Totebag Kanvas Sekolah', 'Tas', 'tas', 60000, 22, false],
            ['tas-kegiatan', 'Tas Kanvas Kegiatan PO', 'Tas', 'tas', 65000, 0, false, 'po'],
            ['perbaikan-wifi', 'Pemeriksaan dan Perbaikan WiFi', 'Jaringan', 'jasa-jaringan', 75000, 0, false, 'service'],
            ['instalasi-lan', 'Instalasi Jaringan LAN', 'Jaringan', 'jasa-jaringan', 0, 0, false, 'contact'],
        ];
        foreach ($rows as [$key, $name, $categoryName, $asset, $price, $stock, $featured]) {
            $ext = in_array($asset, ['kaus', 'tas']) ? 'webp' : 'png';
            if (! is_file(public_path("images/demo/{$asset}.{$ext}"))) {
                throw new \RuntimeException("Aset foto belum tersedia: {$asset}.webp");
            }
        }
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                [$key, $name, $categoryName, $asset, $price, $stock, $featured] = $row;
                $kind = $row[7] ?? 'goods';
                $service = in_array($kind, ['service', 'contact'], true);
                $slug = 'contoh-koleksi-'.$key;
                if (Product::withTrashed()->where('slug', $slug)->exists()) continue;
                $category = Category::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($categoryName)], ['name' => $categoryName, 'is_active' => true]);
                $description = match ($asset) {
                    'hoodie' => 'Hoodie navy dengan kantong depan dan tudung. Cocok untuk kegiatan sekolah dan penggunaan sehari-hari.',
                    'kaus' => 'Kaus navy dengan desain sederhana untuk kegiatan komunitas sekolah. Pilih ukuran dan warna sebelum memesan.',
                    'topi' => 'Topi navy bergaya kasual dengan pengaturan ukuran di belakang.',
                    'tumbler' => 'Tumbler putih dengan tutup hitam untuk menemani aktivitas sehari-hari. Kapasitas contoh 500 ml.',
                    'tas' => 'Tas kanvas warna natural untuk membawa buku dan perlengkapan kegiatan.',
                    default => 'Layanan pemeriksaan koneksi, konfigurasi perangkat, dan penataan jaringan. Konsultasikan kendala serta lokasi terlebih dahulu. Biaya akhir dan jadwal disepakati setelah pemeriksaan; perangkat dan material tambahan belum termasuk.',
                };
                $product = Product::create([
                    'slug' => $slug, 'name' => $name.' (Contoh)', 'category_id' => $category->id,
                    'description' => $description."\n\nData dan foto ilustrasi untuk demonstrasi toko; harga serta ketersediaan bukan penawaran layanan atau produk nyata.",
                    'base_price' => $price, 'is_active' => true, 'is_featured' => $featured,
                    'product_type' => $service ? 'service' : 'goods',
                    'is_preorder' => $kind === 'po', 'preorder_estimate' => $kind === 'po' ? '10–14 hari kerja setelah PO ditutup' : null,
                    'service_price_type' => $kind === 'contact' ? 'contact' : ($service ? 'starting' : 'fixed'),
                    'service_available' => true, 'service_duration' => $service ? '1–3 hari kerja setelah pemeriksaan' : null,
                    'service_location' => $service ? 'Di sekolah atau lokasi pelanggan sesuai kesepakatan' : null,
                ]);
                if (! $service) {
                    if (in_array($asset, ['hoodie', 'kaus'], true)) {
                        foreach (['M', 'L', 'XL'] as $size) {
                            $product->variants()->create(['name' => $size.' · Navy', 'size' => $size, 'color' => 'Navy', 'stock' => intdiv($stock, 3)]);
                        }
                    } else {
                        $product->variants()->create(['name' => 'Default', 'stock' => $stock]);
                    }
                }
                $ext = in_array($asset, ['kaus', 'tas']) ? 'webp' : 'png';
                $path = "products/sample-{$asset}.{$ext}";
                Storage::disk('public')->put($path, file_get_contents(public_path("images/demo/{$asset}.{$ext}")));
                $product->images()->create(['path' => $path, 'is_primary' => true, 'sort_order' => 0]);
            }
        });
    }
}
