<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;  // <-- INI HARUS DIIMPORT
use App\Models\Produk;
use Faker\Factory as Faker;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $kategori = ['Elektronik', 'Pakaian', 'Makanan', 'Minuman', 'Alat Tulis', 'Kesehatan', 'Olahraga', 'Lainnya'];

        for ($i = 1; $i <= 50; $i++) {
            Produk::create([
                'kode_produk' => 'PRD-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama_produk' => 'Produk ' . $faker->word . ' ' . $faker->word,
                'kategori' => $faker->randomElement($kategori),
                'harga' => $faker->numberBetween(10000, 1000000),
                'stok' => $faker->numberBetween(0, 100),
                'deskripsi' => $faker->sentence(10),
                'status' => $faker->randomElement(['tersedia', 'habis', 'preorder']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('ProdukSeeder berhasil menambahkan 50 data!');
    }
}
