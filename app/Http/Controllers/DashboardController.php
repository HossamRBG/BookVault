<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = today();

        // These totals are calculated from the database each time the dashboard loads.
        $bookTitles = Book::count();
        $copiesInLibrary = Book::sum('total_copies');
        $availableCopies = Book::sum('available_copies');
        $activeLoans = Loan::whereNull('returned_at')->count();
        $overdueLoans = Loan::whereNull('returned_at')
            ->whereDate('due_at', '<', $today)
            ->count();
        $memberCount = Member::count();

        // Load the related book and member with each loan to avoid extra page queries.
        $recentLoans = Loan::with(['book', 'member'])
            ->latest('checked_out_at')
            ->latest('id')
            ->limit(7)
            ->get();

        $overdueList = Loan::with(['book', 'member'])
            ->whereNull('returned_at')
            ->whereDate('due_at', '<', $today)
            ->orderBy('due_at')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'bookTitles' => $bookTitles,
            'copiesInLibrary' => $copiesInLibrary,
            'availableCopies' => $availableCopies,
            'activeLoans' => $activeLoans,
            'overdueLoans' => $overdueLoans,
            'memberCount' => $memberCount,
            'recentLoans' => $recentLoans,
            'overdueList' => $overdueList,
        ]);
    }
}