<?php

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function barangData(Kategori $kategori, array $overrides = []): array
{
    return array_merge([
        'kategori_id' => $kategori->id,
        'kode_barang' => 'TST-001',
        'nama_barang' => 'Barang Uji',
        'spesifikasi' => 'Spesifikasi uji',
        'stok' => 2,
        'kondisi' => 'Baik',
        'status' => 'Tersedia',
    ], $overrides);
}

it('rejects a non-image upload', function () {
    Storage::fake('public');
    $laboran = User::factory()->create(['role' => 'laboran']);
    $kategori = Kategori::factory()->create();

    $this->actingAs($laboran)
        ->post('/barang', barangData($kategori, [
            'foto' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))
        ->assertSessionHasErrors('foto');

    expect(Barang::count())->toBe(0);
});

it('stores and deletes the uploaded photo', function () {
    Storage::fake('public');
    $laboran = User::factory()->create(['role' => 'laboran']);
    $kategori = Kategori::factory()->create();

    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

    $this->actingAs($laboran)
        ->post('/barang', barangData($kategori, [
            'foto' => UploadedFile::fake()->createWithContent('barang.png', $png),
        ]))
        ->assertRedirect(route('barang.index'));

    $barang = Barang::firstOrFail();
    Storage::disk('public')->assertExists($barang->foto);

    $this->actingAs($laboran)
        ->delete('/barang/'.$barang->id)
        ->assertRedirect(route('barang.index'));

    Storage::disk('public')->assertMissing($barang->foto);
    expect(Barang::count())->toBe(0);
});
