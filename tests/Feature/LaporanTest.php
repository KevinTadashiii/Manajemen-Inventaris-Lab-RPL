<?php

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;

it('downloads the loan recap as a PDF', function () {
    $laboran = User::factory()->create(['role' => 'laboran']);
    $siswa = User::factory()->create(['role' => 'siswa']);
    $barang = Barang::factory()->create();

    Peminjaman::create([
        'kode_transaksi' => 'TRX-20261213-001',
        'user_id' => $siswa->id,
        'barang_id' => $barang->id,
        'jumlah' => 1,
        'tanggal_pinjam' => now()->toDateString(),
        'tanggal_kembali_rencana' => now()->addDays(3)->toDateString(),
        'status_transaksi' => 'Pending',
    ]);

    $response = $this->actingAs($laboran)->get('/admin/laporan/pdf');

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('application/pdf');
});
