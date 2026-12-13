<?php

use App\Models\User;

it('blocks siswa from laboran routes', function () {
    $siswa = User::factory()->create(['role' => 'siswa']);

    $this->actingAs($siswa)->get('/barang/create')->assertForbidden();
    $this->actingAs($siswa)->get('/admin/peminjaman')->assertForbidden();
    $this->actingAs($siswa)->get('/admin/laporan/pdf')->assertForbidden();
});

it('blocks laboran from student routes', function () {
    $laboran = User::factory()->create(['role' => 'laboran']);

    $this->actingAs($laboran)->get('/katalog')->assertForbidden();
    $this->actingAs($laboran)->get('/riwayat-pinjam')->assertForbidden();
});
