<?php

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;

it('filters the catalog by keyword and category', function () {
    $siswa = User::factory()->create(['role' => 'siswa']);
    $jaringan = Kategori::factory()->create(['nama_kategori' => 'Jaringan']);
    $komputer = Kategori::factory()->create(['nama_kategori' => 'Komputer']);

    Barang::factory()->create(['nama_barang' => 'Switch Cisco', 'kategori_id' => $jaringan->id]);
    Barang::factory()->create(['nama_barang' => 'Laptop Dell', 'kategori_id' => $komputer->id]);

    $this->actingAs($siswa)
        ->get('/katalog?q=Switch&kategori='.$jaringan->id)
        ->assertOk()
        ->assertSee('Switch Cisco')
        ->assertDontSee('Laptop Dell');
});
