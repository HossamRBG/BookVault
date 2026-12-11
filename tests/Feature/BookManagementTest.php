<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Member;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_librarian_can_create_search_and_filter_books(): void
    {
        $this->post(route('books.store'), [
            'title' => 'The Quiet Library', 'author' => 'M. Rowan', 'isbn' => '9781111111111',
            'category' => 'Fiction', 'publisher' => 'Paper House', 'published_year' => 2022, 'total_copies' => 3,
        ])->assertRedirect(route('books.index'));

        $book = Book::where('isbn', '9781111111111')->firstOrFail();
        $this->assertSame(3, $book->available_copies);
        $this->get(route('books.show', $book))->assertOk()->assertSee('The Quiet Library')->assertSee('Loan history');
        $this->get(route('books.index', ['search' => 'Quiet', 'category' => 'Fiction']))
            ->assertOk()->assertSee('The Quiet Library');
        $this->get(route('books.index', ['category' => 'History']))->assertDontSee('The Quiet Library');
    }

    public function test_book_crud_and_stock_edits_preserve_checked_out_copies(): void
    {
        $book = Book::factory()->create(['total_copies' => 3, 'available_copies' => 3]);
        $member = Member::factory()->create();
        app(LoanService::class)->borrow($book, $member, Carbon::today()->addDays(14));

        $this->put(route('books.update', $book), [
            'title' => 'Updated title', 'author' => $book->author, 'isbn' => $book->isbn,
            'category' => $book->category, 'publisher' => $book->publisher,
            'published_year' => $book->published_year, 'total_copies' => 4,
        ])->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('books', ['id' => $book->id, 'title' => 'Updated title', 'total_copies' => 4, 'available_copies' => 3]);

        $this->delete(route('books.destroy', $book))->assertSessionHasErrors('book');
        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_total_stock_cannot_drop_below_the_number_already_on_loan(): void
    {
        $book = Book::factory()->create(['total_copies' => 3, 'available_copies' => 3]);
        app(LoanService::class)->borrow($book, Member::factory()->create(), Carbon::today()->addDays(10));
        app(LoanService::class)->borrow($book, Member::factory()->create(), Carbon::today()->addDays(10));

        $this->from(route('books.edit', $book))->put(route('books.update', $book), [
            'title' => $book->title, 'author' => $book->author, 'isbn' => $book->isbn,
            'category' => $book->category, 'publisher' => $book->publisher,
            'published_year' => $book->published_year, 'total_copies' => 1,
        ])->assertSessionHasErrors('total_copies');

        $this->assertDatabaseHas('books', ['id' => $book->id, 'total_copies' => 3, 'available_copies' => 1]);
    }
}
