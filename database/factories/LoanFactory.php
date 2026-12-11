<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    protected $model = Loan::class;

    public function definition(): array
    {
        $checkedOut = fake()->dateTimeBetween('-45 days', 'now');

        return [
            'book_id' => Book::factory(),
            'member_id' => Member::factory(),
            'checked_out_at' => $checkedOut->format('Y-m-d'),
            'due_at' => fake()->dateTimeBetween($checkedOut, '+30 days')->format('Y-m-d'),
            'returned_at' => null,
        ];
    }

    public function overdue(): static
    {
        $daysLate = fake()->numberBetween(1, 20);

        return $this->state(fn () => [
            'checked_out_at' => now()->subDays($daysLate + 14)->toDateString(),
            'due_at' => now()->subDays($daysLate)->toDateString(),
            'returned_at' => null,
        ]);
    }

    public function returned(): static
    {
        $daysSinceReturn = fake()->numberBetween(0, 15);
        $daysOnLoan = fake()->numberBetween(2, 14);

        return $this->state(fn () => [
            'checked_out_at' => now()->subDays($daysSinceReturn + $daysOnLoan)->toDateString(),
            'due_at' => now()->subDays($daysSinceReturn + $daysOnLoan - 14)->toDateString(),
            'returned_at' => now()->subDays($daysSinceReturn)->toDateString(),
        ]);
    }
}
