<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_checkout_and_return_keep_inventory_in_sync(): void
    {
        $book = Book::factory()->create(['total_copies' => 1, 'available_copies' => 1]);
        $member = Member::factory()->create();

        $this->post(route('loans.store'), [
            'book_id' => $book->id, 'member_id' => $member->id, 'due_at' => today()->addDays(14)->toDateString(),
        ])->assertRedirect(route('loans.index'));

        $loan = Loan::firstOrFail();
        $this->assertDatabaseHas('books', ['id' => $book->id, 'total_copies' => 1, 'available_copies' => 0]);
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'returned_at' => null]);

        $this->post(route('loans.return', $loan))->assertRedirect();
        $this->assertDatabaseHas('books', ['id' => $book->id, 'total_copies' => 1, 'available_copies' => 1]);
        $this->assertDatabaseMissing('loans', ['id' => $loan->id, 'returned_at' => null]);
    }

    public function test_cannot_borrow_a_book_when_no_copies_are_available(): void
    {
        $book = Book::factory()->create(['total_copies' => 2, 'available_copies' => 0]);
        $member = Member::factory()->create();

        $this->from(route('loans.create'))->post(route('loans.store'), [
            'book_id' => $book->id, 'member_id' => $member->id, 'due_at' => today()->addDays(7)->toDateString(),
        ])->assertRedirect(route('loans.create'))->assertSessionHasErrors('book_id');

        $this->assertDatabaseCount('loans', 0);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'available_copies' => 0]);
    }

    public function test_due_date_must_be_today_or_later(): void
    {
        $book = Book::factory()->create();
        $member = Member::factory()->create();

        $this->from(route('loans.create'))->post(route('loans.store'), [
            'book_id' => $book->id, 'member_id' => $member->id, 'due_at' => today()->subDay()->toDateString(),
        ])->assertSessionHasErrors('due_at');
    }

    public function test_returning_a_loan_twice_is_rejected_without_inflating_stock(): void
    {
        $book = Book::factory()->create(['total_copies' => 1, 'available_copies' => 0]);
        $member = Member::factory()->create();
        $loan = Loan::create([
            'book_id' => $book->id, 'member_id' => $member->id,
            'checked_out_at' => today()->subDays(10), 'due_at' => today()->subDay(), 'returned_at' => null,
        ]);

        $this->post(route('loans.return', $loan))->assertRedirect();
        $this->from(route('loans.index'))->post(route('loans.return', $loan))->assertSessionHasErrors('loan');
        $this->assertDatabaseHas('books', ['id' => $book->id, 'available_copies' => 1]);
    }

    public function test_dashboard_shows_overdue_loans(): void
    {
        $book = Book::factory()->create(['total_copies' => 1, 'available_copies' => 0]);
        $member = Member::factory()->create();
        Loan::create([
            'book_id' => $book->id, 'member_id' => $member->id,
            'checked_out_at' => today()->subDays(20), 'due_at' => today()->subDays(4), 'returned_at' => null,
        ]);

        $this->get(route('dashboard'))->assertOk()->assertSee('Past due')->assertSee($member->name)->assertSee('Overdue');
    }
}
