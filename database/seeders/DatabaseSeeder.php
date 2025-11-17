<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Jalankan CategorySeeder lebih dulu
        $this->call(CategorySeeder::class);

        // Setelah kategori ada, baru buat 100 produk
        \App\Models\Product::factory(1000)->create();
    }
}
