<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_librarian_can_create_update_and_search_members(): void
    {
        $this->post(route('members.store'), ['name' => 'Jamie Park', 'email' => 'jamie@example.test', 'phone' => '555-0134', 'address' => '14 Oak Lane'])
            ->assertRedirect(route('members.index'));

        $member = Member::where('email', 'jamie@example.test')->firstOrFail();
        $this->assertSame(today()->toDateString(), $member->joined_at->toDateString());
        $this->get(route('members.index', ['search' => 'Jamie']))->assertOk()->assertSee('Jamie Park');

        $this->put(route('members.update', $member), ['name' => 'Jamie Rivera', 'email' => 'jamie@example.test', 'phone' => '555-9999', 'address' => '15 Oak Lane'])
            ->assertRedirect(route('members.index'));
        $this->assertDatabaseHas('members', ['id' => $member->id, 'name' => 'Jamie Rivera', 'phone' => '555-9999']);
    }

    public function test_member_with_loan_history_cannot_be_deleted(): void
    {
        $member = Member::factory()->create();
        $book = Book::factory()->create();
        Loan::create([
            'book_id' => $book->id, 'member_id' => $member->id,
            'checked_out_at' => today()->subDays(20), 'due_at' => today()->subDays(6), 'returned_at' => today()->subDays(3),
        ]);

        $this->from(route('members.index'))->delete(route('members.destroy', $member))->assertSessionHasErrors('member');
        $this->assertDatabaseHas('members', ['id' => $member->id]);
    }
}
