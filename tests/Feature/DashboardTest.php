<?php

use App\Models\User;

it('renders the dashboard and pages for each role', function () {
    $laboran = User::factory()->create(['role' => 'laboran']);
    $siswa = User::factory()->create(['role' => 'siswa']);

    $this->actingAs($laboran)->get('/dashboard')->assertOk()->assertSee('Dashboard Laboran');
    $this->actingAs($laboran)->get('/admin/peminjaman')->assertOk();
    $this->actingAs($laboran)->get('/barang')->assertOk();

    $this->actingAs($siswa)->get('/dashboard')->assertOk()->assertSee('Dashboard Siswa');
    $this->actingAs($siswa)->get('/riwayat-pinjam')->assertOk();
});
