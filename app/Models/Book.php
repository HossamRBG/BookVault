<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'isbn', 'category', 'publisher', 'published_year',
        'total_copies', 'available_copies',
    ];

    protected function casts(): array
    {
        return ['published_year' => 'integer', 'total_copies' => 'integer', 'available_copies' => 'integer'];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->loans()->whereNull('returned_at');
    }

    public function getAvailabilityLabelAttribute(): string
    {
        return $this->available_copies > 0 ? 'Available' : 'Checked out';
    }
}
