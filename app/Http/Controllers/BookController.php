<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        // These values come from the search box and category dropdown.
        $search = trim((string) $request->query('search', ''));
        $category = (string) $request->query('category', '');

        // Start with every book, then add filters only when the user supplied them.
        $bookQuery = Book::query();

        if ($search !== '') {
            // The grouped conditions mean a match in title OR author OR ISBN is enough.
            $bookQuery->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($category !== '') {
            $bookQuery->where('category', $category);
        }

        $books = $bookQuery->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        // The dropdown needs the categories already used by book records.
        $categories = Book::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('books.index', [
            'books' => $books,
            'search' => $search,
            'category' => $category,
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('books.create', ['book' => new Book()]);
    }

    public function show(Book $book): View
    {
        $loans = $book->loans()
            ->with('member')
            ->latest('checked_out_at')
            ->latest('id')
            ->paginate(8);

        return view('books.show', compact('book', 'loans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        // A new book starts with every copy available.
        $data['available_copies'] = $data['total_copies'];
        Book::create($data);

        return redirect()->route('books.index')->with('status', 'Book added to your collection.');
    }

    public function edit(Book $book): View
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $this->validatedData($request, $book);

        DB::transaction(function () use ($book, $data): void {
            // Lock this row while changing stock so another checkout cannot change it midway.
            $lockedBook = Book::query()->lockForUpdate()->findOrFail($book->id);
            $checkedOut = $lockedBook->total_copies - $lockedBook->available_copies;

            if ($data['total_copies'] < $checkedOut) {
                throw ValidationException::withMessages([
                    'total_copies' => "There are {$checkedOut} copies currently on loan. Total copies cannot be lower than that.",
                ]);
            }

            // Keep the same number of copies checked out; only update copies in the library.
            $lockedBook->fill($data);
            $lockedBook->available_copies = $data['total_copies'] - $checkedOut;
            $lockedBook->save();
        });

        return redirect()->route('books.index')->with('status', 'Book details and stock were updated.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        // Keep a book record if it is part of the library's loan history.
        if ($book->loans()->exists()) {
            return back()->withErrors(['book' => 'This book has loan history, so it cannot be removed. You can update its details instead.']);
        }

        try {
            $book->delete();
        } catch (QueryException) {
            return back()->withErrors(['book' => 'This book is linked to a loan and cannot be removed.']);
        }

        return redirect()->route('books.index')->with('status', 'Book removed from your collection.');
    }

    private function validatedData(Request $request, ?Book $book = null): array
    {
        // Laravel checks the data before it is saved. The ISBN must be unique,
        // except when we are editing the same book that already has that ISBN.
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'author' => ['required', 'string', 'max:140'],
            'isbn' => ['nullable', 'string', 'max:32', Rule::unique('books', 'isbn')->ignore($book?->id)],
            'category' => ['required', 'string', 'max:80'],
            'publisher' => ['nullable', 'string', 'max:140'],
            'published_year' => ['nullable', 'integer', 'between:1000,'.(now()->year + 1)],
            'total_copies' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);
    }
}