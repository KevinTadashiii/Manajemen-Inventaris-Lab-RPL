<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            KategoriSeeder::class,
            BarangSeeder::class,
        ]);

        User::factory()->create([
            'nis_nip' => '198001012005011001',
            'name' => 'Laboran Lab RPL',
            'email' => 'laboran@simlab.test',
            'role' => 'laboran',
        ]);

        User::factory()->create([
            'nis_nip' => '2210001',
            'name' => 'Siswa Satu',
            'email' => 'siswa1@simlab.test',
            'role' => 'siswa',
        ]);

        User::factory()->create([
            'nis_nip' => '2210002',
            'name' => 'Siswa Dua',
            'email' => 'siswa2@simlab.test',
            'role' => 'siswa',
        ]);
    }
}
