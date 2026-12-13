<?php

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;

function peminjamanData(Barang $barang, array $overrides = []): array
{
    return array_merge([
        'barang_id' => $barang->id,
        'jumlah' => 2,
        'tanggal_pinjam' => now()->toDateString(),
        'tanggal_kembali_rencana' => now()->addDays(3)->toDateString(),
    ], $overrides);
}

function buatPeminjaman(User $siswa, Barang $barang, array $overrides = []): Peminjaman
{
    return Peminjaman::create(array_merge([
        'kode_transaksi' => 'TRX-TEST-'.fake()->unique()->numerify('####'),
        'user_id' => $siswa->id,
        'barang_id' => $barang->id,
        'jumlah' => 2,
        'tanggal_pinjam' => now()->toDateString(),
        'tanggal_kembali_rencana' => now()->addDays(3)->toDateString(),
        'status_transaksi' => 'Pending',
    ], $overrides));
}

it('rejects a loan request above available stock', function () {
    $siswa = User::factory()->create(['role' => 'siswa']);
    $barang = Barang::factory()->create(['stok' => 4]);

    $this->actingAs($siswa)
        ->post('/peminjaman', peminjamanData($barang, ['jumlah' => 10]))
        ->assertSessionHasErrors('jumlah');

    expect(Peminjaman::count())->toBe(0);
});

it('decrements stock when a loan is approved', function () {
    $laboran = User::factory()->create(['role' => 'laboran']);
    $siswa = User::factory()->create(['role' => 'siswa']);
    $barang = Barang::factory()->create(['stok' => 5]);
    $peminjaman = buatPeminjaman($siswa, $barang);

    $this->actingAs($laboran)
        ->patch(route('admin.peminjaman.approve', $peminjaman))
        ->assertRedirect();

    expect($barang->fresh()->stok)->toBe(3)
        ->and($peminjaman->fresh()->status_transaksi)->toBe('Disetujui');
});

it('refuses approval when stock is no longer enough', function () {
    $laboran = User::factory()->create(['role' => 'laboran']);
    $siswa = User::factory()->create(['role' => 'siswa']);
    $barang = Barang::factory()->create(['stok' => 3]);
    $pertama = buatPeminjaman($siswa, $barang);
    $kedua = buatPeminjaman($siswa, $barang);

    $this->actingAs($laboran)->patch(route('admin.peminjaman.approve', $pertama));
    $this->actingAs($laboran)->patch(route('admin.peminjaman.approve', $kedua));

    expect($barang->fresh()->stok)->toBe(1)
        ->and($kedua->fresh()->status_transaksi)->toBe('Pending');
});

it('restores stock and records the actual return date', function () {
    $laboran = User::factory()->create(['role' => 'laboran']);
    $siswa = User::factory()->create(['role' => 'siswa']);
    $barang = Barang::factory()->create(['stok' => 3]);
    $peminjaman = buatPeminjaman($siswa, $barang, ['status_transaksi' => 'Disetujui']);

    $this->actingAs($laboran)
        ->patch(route('admin.peminjaman.return', $peminjaman), ['kondisi' => 'Rusak Ringan', 'catatan_laboran' => 'Kondisi baik'])
        ->assertRedirect();

    $peminjaman->refresh();

    expect($barang->fresh()->stok)->toBe(5)
        ->and($barang->fresh()->kondisi)->toBe('Rusak Ringan')
        ->and($peminjaman->status_transaksi)->toBe('Dikembalikan')
        ->and($peminjaman->tanggal_kembali_aktual)->toBe(now()->toDateString())
        ->and($peminjaman->catatan_laboran)->toBe('Kondisi baik');
});

it('stores a pending request with a generated transaction code', function () {
    $siswa = User::factory()->create(['role' => 'siswa']);
    $barang = Barang::factory()->create(['stok' => 5]);

    $this->actingAs($siswa)
        ->post('/peminjaman', peminjamanData($barang, ['jumlah' => 2]))
        ->assertRedirect(route('peminjaman.index'));

    $peminjaman = Peminjaman::firstOrFail();

    expect($peminjaman->status_transaksi)->toBe('Pending')
        ->and($peminjaman->user_id)->toBe($siswa->id)
        ->and($peminjaman->kode_transaksi)->toStartWith('TRX-'.now()->format('Ymd').'-');
});
