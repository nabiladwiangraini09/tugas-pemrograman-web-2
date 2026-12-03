<?php

namespace Tests\Feature;

use App\Models\Book;
use Database\Seeders\BookSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_seeder_creates_indonesian_book_data_and_can_run_repeatedly(): void
    {
        app(BookSeeder::class)->run();

        $this->assertDatabaseCount('books', 100);
        $this->assertSame(
            0,
            Book::query()->whereNotIn('kategori', ['Novel', 'Pendidikan', 'Sejarah', 'Teknologi', 'Komputer'])->count()
        );
        $this->assertDatabaseHas('books', [
            'judul' => 'Sejarah Nusantara',
            'penulis' => 'Budi Santoso',
            'penerbit' => 'Penerbit Cakrawala',
        ]);
        $this->assertSame(100, Book::query()->distinct('isbn')->count('isbn'));

        app(BookSeeder::class)->run();

        $this->assertDatabaseCount('books', 100);
    }

    public function test_book_factory_generates_indonesian_display_text(): void
    {
        $book = Book::factory()->make();

        $this->assertContains($book->judul, [
            'Senja di Tanah Jawa',
            'Langkah Kecil Menuju Rumah',
            'Rahasia di Balik Hujan',
            'Panduan Belajar Sepanjang Hayat',
            'Mengenal Ilmu Pengetahuan',
            'Cara Menumbuhkan Minat Baca',
            'Teknologi untuk Kehidupan Sehari-hari',
            'Mengenal Perkembangan Teknologi',
            'Pemanfaatan Teknologi di Indonesia',
            'Sejarah Perjuangan Nusantara',
            'Kisah Kerajaan di Indonesia',
            'Perjalanan Menuju Kemerdekaan',
            'Belajar Komputer dari Dasar',
            'Panduan Merawat Komputer',
            'Mengenal Perangkat Komputer',
        ]);
        $this->assertContains($book->penulis, [
            'Siti Rahmawati',
            'Budi Santoso',
            'Dewi Anggraini',
            'Agus Setiawan',
            'Rina Marlina',
            'Ahmad Fauzi',
            'Lestari Wulandari',
            'Rudi Hartono',
            'Maya Puspitasari',
            'Dian Permata',
        ]);
        $this->assertContains($book->penerbit, [
            'Pustaka Nusantara',
            'Penerbit Cakrawala',
            'Pustaka Pelajar',
            'Pustaka Bahasa',
            'Pustaka Cendekia',
        ]);
        $this->assertContains($book->kategori, [
            'Novel',
            'Pendidikan',
            'Teknologi',
            'Sejarah',
            'Komputer',
        ]);

        $this->get(route('books.create'))
            ->assertOk()
            ->assertSee('Tambah Buku')
            ->assertSee('<html lang="id">', false);
    }
}
