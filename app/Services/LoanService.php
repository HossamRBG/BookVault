<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanService
{
    /**
     * Check out one book and update its inventory as one database operation.
     */
    public function borrow(Book $book, Member $member, Carbon $dueAt): Loan
    {
        // A transaction commits every change together, or rolls them all back on error.
        return DB::transaction(function () use ($book, $member, $dueAt): Loan {
            // Lock the rows so two simultaneous requests cannot borrow the last copy twice.
            $lockedBook = Book::query()->lockForUpdate()->findOrFail($book->id);
            Member::query()->lockForUpdate()->findOrFail($member->id);

            if ($lockedBook->available_copies < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'This title has no copies available right now.',
                ]);
            }

            // Create the loan record, then subtract the checked-out copy from stock.
            $loan = $lockedBook->loans()->create([
                'member_id' => $member->id,
                'checked_out_at' => today(),
                'due_at' => $dueAt->toDateString(),
            ]);

            $lockedBook->decrement('available_copies');

            return $loan;
        }, attempts: 3);
    }

    /**
     * Mark a loan as returned and add its copy back to the available stock.
     */
    public function returnBook(Loan $loan): Loan
    {
        // Return date and inventory are also changed together in one transaction.
        return DB::transaction(function () use ($loan): Loan {
            $lockedLoan = Loan::query()->lockForUpdate()->findOrFail($loan->id);

            if ($lockedLoan->returned_at !== null) {
                throw ValidationException::withMessages([
                    'loan' => 'This book has already been returned.',
                ]);
            }

            $book = Book::query()->lockForUpdate()->findOrFail($lockedLoan->book_id);

            if ($book->available_copies >= $book->total_copies) {
                throw ValidationException::withMessages([
                    'loan' => 'The inventory count needs review before this return can be recorded.',
                ]);
            }

            $lockedLoan->update(['returned_at' => today()]);
            $book->increment('available_copies');

            return $lockedLoan->refresh();
        }, attempts: 3);
    }
}