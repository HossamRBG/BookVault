<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = ['book_id', 'member_id', 'checked_out_at', 'due_at', 'returned_at'];

    protected function casts(): array
    {
        return ['checked_out_at' => 'date', 'due_at' => 'date', 'returned_at' => 'date'];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->returned_at === null && $this->due_at?->lt(today()) === true;
    }

    public function getStatusAttribute(): string
    {
        if ($this->returned_at !== null) {
            return 'Returned';
        }

        return $this->is_overdue ? 'Overdue' : 'On loan';
    }
}
