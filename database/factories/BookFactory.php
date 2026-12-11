<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        $copies = fake()->numberBetween(1, 8);

        return [
            'title' => fake()->unique()->sentence(3),
            'author' => fake()->name(),
            'isbn' => '978'.fake()->unique()->numerify('##########'),
            'category' => fake()->randomElement(['Fiction', 'History', 'Science', 'Biography', 'Technology', 'Travel']),
            'publisher' => fake()->company(),
            'published_year' => fake()->numberBetween(1980, (int) now()->year),
            'total_copies' => $copies,
            'available_copies' => $copies,
        ];
    }
}
