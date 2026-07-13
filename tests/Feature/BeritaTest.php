<?php

use App\Models\Berita;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('dapat menampilkan daftar berita', function () {
    Berita::factory()->create([
        'title' => 'Berita Teknologi Terbaru',
        'status' => 'published',
    ]);

    $response = $this->get(route('berita.index'));

    $response->assertSuccessful();
    $response->assertSee('Berita Teknologi Terbaru');
});

test('dapat menampilkan form pembuatan berita', function () {
    $response = $this->get(route('berita.create'));

    $response->assertSuccessful();
    $response->assertSee('Tulis Berita Baru');
});

test('dapat menyimpan berita baru', function () {
    Storage::fake('public');

    $image = UploadedFile::fake()->image('cover.jpg');

    $response = $this->post(route('berita.store'), [
        'title' => 'Judul Berita Baru',
        'content' => 'Isi berita yang panjang sekali di sini.',
        'image' => $image,
        'category' => 'Teknologi',
        'tags' => 'php, laravel',
        'author' => 'Budi',
        'status' => 'published',
    ]);

    $response->assertRedirect(route('berita.index'));
    
    $this->assertDatabaseHas('berita', [
        'title' => 'Judul Berita Baru',
        'category' => 'Teknologi',
        'author' => 'Budi',
    ]);

    // Check slug auto generation
    $berita = Berita::first();
    expect($berita->slug)->toBe('judul-berita-baru');

    // Assert file was stored
    Storage::disk('public')->assertExists($berita->image);
});

test('dapat menampilkan detail berita', function () {
    $berita = Berita::factory()->create();

    $response = $this->get(route('berita.show', $berita));

    $response->assertSuccessful();
    $response->assertSee($berita->title);
});

test('dapat menampilkan form edit berita', function () {
    $berita = Berita::factory()->create();

    $response = $this->get(route('berita.edit', $berita));

    $response->assertSuccessful();
    $response->assertSee('Ubah Berita');
});

test('dapat memperbarui berita', function () {
    Storage::fake('public');
    $berita = Berita::factory()->create([
        'title' => 'Judul Lama',
        'image' => 'berita/lama.jpg',
    ]);

    $newImage = UploadedFile::fake()->image('baru.jpg');

    $response = $this->put(route('berita.update', $berita), [
        'title' => 'Judul Baru',
        'content' => 'Isi berita diperbarui.',
        'image' => $newImage,
        'category' => 'Edukasi',
        'tags' => 'sekolah',
        'author' => 'Andi',
        'status' => 'draft',
    ]);

    $response->assertRedirect(route('berita.index'));

    $this->assertDatabaseHas('berita', [
        'id' => $berita->id,
        'title' => 'Judul Baru',
        'status' => 'draft',
        'author' => 'Andi',
    ]);

    // Refresh model & assert slug updated
    $berita->refresh();
    expect($berita->slug)->toBe('judul-baru');

    // Assert old image deleted and new stored
    Storage::disk('public')->assertExists($berita->image);
    Storage::disk('public')->assertMissing('berita/lama.jpg');
});

test('dapat menghapus berita', function () {
    Storage::fake('public');
    $berita = Berita::factory()->create([
        'image' => 'berita/hapus.jpg',
    ]);

    // Fake store image
    Storage::disk('public')->put('berita/hapus.jpg', 'content');

    $response = $this->delete(route('berita.destroy', $berita));

    $response->assertRedirect(route('berita.index'));

    $this->assertDatabaseMissing('berita', [
        'id' => $berita->id,
    ]);

    // Assert image deleted from disk
    Storage::disk('public')->assertMissing('berita/hapus.jpg');
});
