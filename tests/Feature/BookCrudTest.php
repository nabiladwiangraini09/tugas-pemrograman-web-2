<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_books_can_be_created_updated_and_deleted(): void
    {
        $bookData = [
            'judul' => 'Belajar Laravel',
            'penulis' => 'Nabila',
            'penerbit' => 'Pustaka',
            'tahun_terbit' => '1111',
            'isbn' => '978123456789',
            'kategori' => 'Pendidikan',
        ];

        $this->get(route('books.create'))->assertOk();
        $this->post(route('books.store'), $bookData)
            ->assertRedirect(route('books.index'));

        $book = Book::query()->firstOrFail();
        $this->assertDatabaseHas('books', $bookData);
        $this->get(route('books.edit', $book))
            ->assertOk()
            ->assertSee('id="kategori"', false)
            ->assertSee('name="kategori"', false)
            ->assertSee('<select', false)
            ->assertSee('value="Novel"', false)
            ->assertDontSee('contohnya 1111')
            ->assertDontSee('ISBN boleh berisi huruf dan angka');
        $this->get(route('books.index'))
            ->assertOk()
            ->assertSee('Belajar Laravel')
            ->assertSee('1111');

        $updatedData = array_merge($bookData, [
            'judul' => 'Laravel Lanjutan',
            'isbn' => 'ISBN-perbarui-acak',
        ]);

        $this->put(route('books.update', $book), $updatedData)
            ->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', $updatedData);

        $this->delete(route('books.destroy', $book))
            ->assertRedirect(route('books.index'));
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_book_creation_rejects_invalid_data(): void
    {
        $this->from(route('books.create'))
            ->post(route('books.store'), [
                'judul' => '',
                'penulis' => '',
                'penerbit' => '',
                'tahun_terbit' => '24',
                'isbn' => '',
                'kategori' => '',
            ])
            ->assertRedirect(route('books.create'))
            ->assertSessionHasErrors([
                'judul',
                'penulis',
                'penerbit',
                'tahun_terbit',
                'isbn',
                'kategori',
            ]);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_book_creation_accepts_random_words_and_numbers_in_text_fields(): void
    {
        $this->get(route('books.create'))
            ->assertOk()
            ->assertSee('id="kategori"', false)
            ->assertSee('name="kategori"', false)
            ->assertSee('<select', false)
            ->assertSee('value="Novel"', false)
            ->assertDontSee('contohnya 1111')
            ->assertDontSee('ISBN boleh berisi huruf dan angka');

        $this->post(route('books.store'), [
            'judul' => 'Judul Acak 123 XYZ',
            'penulis' => 'Penulis 456',
            'penerbit' => 'Penerbit Acak 789',
            'tahun_terbit' => '1111',
            'isbn' => 'ISBN-acak-77-X',
            'kategori' => 'Komputer',
        ])->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('books', [
            'judul' => 'Judul Acak 123 XYZ',
            'penulis' => 'Penulis 456',
            'penerbit' => 'Penerbit Acak 789',
            'tahun_terbit' => 1111,
            'isbn' => 'ISBN-acak-77-X',
            'kategori' => 'Komputer',
        ]);
    }
}
