<div class="form-grid">
    <div class="field field-span-2">
        <label for="title">Book title</label>
        <input class="text-input" id="title" name="title"
            value="{{ old('title', $book->title) }}" required maxlength="180">
    </div>

    <div class="field">
        <label for="author">Author</label>
        <input class="text-input" id="author" name="author"
            value="{{ old('author', $book->author) }}" required maxlength="140">
    </div>

    <div class="field">
        <label for="isbn">ISBN (optional)</label>
        <input class="text-input" id="isbn" name="isbn"
            value="{{ old('isbn', $book->isbn) }}" maxlength="32">
    </div>

    <div class="field">
        <label for="category">Category</label>
        <input class="text-input" id="category" name="category"
            value="{{ old('category', $book->category) }}" required maxlength="80">
    </div>

    <div class="field">
        <label for="publisher">Publisher (optional)</label>
        <input class="text-input" id="publisher" name="publisher"
            value="{{ old('publisher', $book->publisher) }}" maxlength="140">
    </div>

    <div class="field">
        <label for="published_year">Publication year (optional)</label>
        <input class="text-input" id="published_year" type="number" name="published_year"
            value="{{ old('published_year', $book->published_year) }}"
            min="1000" max="{{ now()->year + 1 }}">
    </div>

    <div class="field">
        <label for="total_copies">Total copies</label>
        <input class="text-input" id="total_copies" type="number" name="total_copies"
            value="{{ old('total_copies', $book->total_copies ?: 1) }}"
            min="1" max="10000" required>
    </div>
</div>