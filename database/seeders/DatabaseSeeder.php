<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['email' => 'admin@ecommerce.test'],
            [
                'nama_lengkap' => 'Admin Toko Tas',
                'password_hash' => Hash::make('password123'),
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 1',
                'role' => 'admin',
                'created_at' => now(),
            ]
        );

        Pengguna::updateOrCreate(
            ['email' => 'pelanggan@ecommerce.test'],
            [
                'nama_lengkap' => 'Pelanggan Demo',
                'password_hash' => Hash::make('password123'),
                'no_hp' => '081298765432',
                'alamat' => 'Jl. Sudirman No. 10',
                'role' => 'pelanggan',
                'created_at' => now(),
            ]
        );

        $kategoriData = [
            ['nama_kategori' => 'Tote', 'slug' => 'tote', 'deskripsi' => 'Tas tote serbaguna untuk kuliah, kerja, dan harian'],
            ['nama_kategori' => 'Sling', 'slug' => 'sling', 'deskripsi' => 'Tas selempang praktis untuk aktivitas santai'],
            ['nama_kategori' => 'Clutch', 'slug' => 'clutch', 'deskripsi' => 'Tas genggam ringkas untuk acara khusus'],
            ['nama_kategori' => 'Ransel', 'slug' => 'ransel', 'deskripsi' => 'Tas punggung nyaman dengan kapasitas luas'],
        ];

        $kategoriModels = [];
        foreach ($kategoriData as $item) {
            $kategoriModels[$item['slug']] = Kategori::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $produkData = [
            [
                'id_kategori' => $kategoriModels['tote']->id_kategori,
                'nama_produk' => 'Classic Structured Tote',
                'merek' => 'Aurelia',
                'deskripsi' => 'Tas tote kulit sintetis premium dengan kompartemen luas.',
                'harga' => 285000,
                'stok' => 15,
                'gambar' => 'tote-1.jpg',
                'status_aktif' => 1,
                'created_at' => now(),
            ],
            [
                'id_kategori' => $kategoriModels['sling']->id_kategori,
                'nama_produk' => 'Minimalist Crossbody Sling',
                'merek' => 'Vespera',
                'deskripsi' => 'Tas selempang ringan dengan tali yang dapat disesuaikan.',
                'harga' => 195000,
                'stok' => 4,
                'gambar' => 'sling-1.jpg',
                'status_aktif' => 1,
                'created_at' => now(),
            ],
            [
                'id_kategori' => $kategoriModels['clutch']->id_kategori,
                'nama_produk' => 'Evening Envelope Clutch',
                'merek' => 'Soraia',
                'deskripsi' => 'Clutch elegan dengan penutup magnetik.',
                'harga' => 165000,
                'stok' => 10,
                'gambar' => 'clutch-1.jpg',
                'status_aktif' => 1,
                'created_at' => now(),
            ],
            [
                'id_kategori' => $kategoriModels['ransel']->id_kategori,
                'nama_produk' => 'Urban Daypack Backpack',
                'merek' => 'NordicBag',
                'deskripsi' => 'Ransel harian dengan slot laptop dan resleting kuat.',
                'harga' => 340000,
                'stok' => 8,
                'gambar' => 'ransel-1.jpg',
                'status_aktif' => 1,
                'created_at' => now(),
            ],
        ];

        foreach ($produkData as $produk) {
            Produk::updateOrCreate(
                ['nama_produk' => $produk['nama_produk']],
                $produk
            );
        }
    }
}