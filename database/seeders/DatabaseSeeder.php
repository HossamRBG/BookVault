<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'librarian@bookvault.test'],
            ['name' => 'Morgan Lee', 'password' => 'BookVault123!'],
        );

        $books = Book::factory(32)->create();
        $members = Member::factory(24)->create();

        foreach (range(1, 18) as $index) {
            $book = $books->where('available_copies', '>', 0)->random();
            $member = $members->random();
            $checkedOutDaysAgo = fake()->numberBetween(2, 35);
            $isOverdue = $index % 4 === 0;

            Loan::create([
                'book_id' => $book->id,
                'member_id' => $member->id,
                'checked_out_at' => today()->subDays($checkedOutDaysAgo),
                'due_at' => $isOverdue ? today()->subDays(fake()->numberBetween(1, 12)) : today()->addDays(fake()->numberBetween(1, 21)),
                'returned_at' => null,
            ]);

            $book->decrement('available_copies');
            $book->refresh();
        }

        foreach (range(1, 14) as $index) {
            $checkedOut = today()->subDays(fake()->numberBetween(10, 90));
            Loan::create([
                'book_id' => $books->random()->id,
                'member_id' => $members->random()->id,
                'checked_out_at' => $checkedOut,
                'due_at' => $checkedOut->copy()->addDays(14),
                'returned_at' => $checkedOut->copy()->addDays(fake()->numberBetween(2, 14)),
            ]);
        }
    }
}
