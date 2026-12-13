<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Barang>
 */
class BarangFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::factory(),
            'kode_barang' => fake()->unique()->bothify('BRG-###??'),
            'nama_barang' => fake()->words(3, true),
            'spesifikasi' => fake()->sentence(),
            'stok' => 10,
            'kondisi' => 'Baik',
            'status' => 'Tersedia',
        ];
    }
}
