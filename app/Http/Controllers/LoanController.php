<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Services\LoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $filter = (string) $request->query('filter', 'active');

        // Load each loan's book and member so the page can show their names.
        $loanQuery = Loan::with(['book', 'member']);

        // Each filter adds a simple condition to the same database query.
        if ($filter === 'active') {
            $loanQuery->whereNull('returned_at');
        } elseif ($filter === 'overdue') {
            $loanQuery->whereNull('returned_at')
                ->whereDate('due_at', '<', today());
        } elseif ($filter === 'returned') {
            $loanQuery->whereNotNull('returned_at');
        }

        $loans = $loanQuery->latest('checked_out_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'filter' => $filter,
        ]);
    }

    public function create(): View
    {
        // Only books with at least one available copy can be checked out.
        $books = Book::where('available_copies', '>', 0)
            ->orderBy('title')
            ->get();

        $members = Member::orderBy('name')->get();

        return view('loans.create', [
            'books' => $books,
            'members' => $members,
        ]);
    }

    public function store(Request $request, LoanService $loanService): RedirectResponse
    {
        // Reject missing IDs and due dates before starting the borrowing workflow.
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'due_at' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $book = Book::findOrFail($data['book_id']);
        $member = Member::findOrFail($data['member_id']);
        $dueDate = Carbon::parse($data['due_at']);

        // LoanService updates the loan and book stock together.
        $loanService->borrow($book, $member, $dueDate);

        return redirect()->route('loans.index')->with('status', 'The book has been checked out.');
    }

    public function returnBook(Loan $loan, LoanService $loanService): RedirectResponse
    {
        // The service records the return and restores one available copy.
        $loanService->returnBook($loan);

        return back()->with('status', 'The book return was recorded and stock was updated.');
    }
}