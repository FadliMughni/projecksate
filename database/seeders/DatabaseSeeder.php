<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Aman dijalankan ulang: hanya mengisi menu kalau masih kosong.
        if (Product::exists()) {
            return;
        }

        Product::create([
            'name' => 'Sate Maranggi',
            'description' => '1 porsi isi 10 tusuk',
            'price' => 23000,
            'image' => 'images/sate.svg',
        ]);

        Product::create([
            'name' => 'Nasi',
            'description' => '1 porsi',
            'price' => 5000,
            'image' => 'images/nasi.svg',
        ]);
    }
}
