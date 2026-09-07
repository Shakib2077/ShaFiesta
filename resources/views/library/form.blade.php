@csrf
<div class="row g-3">
    <div class="col-md-8"><x-input name="title" label="Book title" value="{{ $book->title ?? '' }}" required placeholder="e.g. Programming with Laravel" /></div>
    <div class="col-md-4"><x-input name="isbn" label="ISBN" value="{{ $book->isbn ?? '' }}" placeholder="e.g. 978-3-16-148410-0" /></div>
    <div class="col-md-6"><x-input name="author" label="Author" value="{{ $book->author ?? '' }}" placeholder="Author name" /></div>
    <div class="col-md-6"><x-input name="category" label="Category" value="{{ $book->category ?? '' }}" placeholder="e.g. Fiction, Science, Textbook" /></div>
    <div class="col-md-6"><x-input name="quantity" label="Number of copies" type="number" min="1" max="999" value="{{ $book->quantity ?? 1 }}" required hint="{{ isset($book) ? 'Available copies are adjusted automatically.' : '' }}" /></div>
    <div class="col-md-6"><x-input name="location" label="Rack / shelf location" value="{{ $book->location ?? '' }}" placeholder="e.g. Shelf B-3" /></div>
    <div class="col-12 mt-2">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($book) ? 'Update' : 'Add' }} Book</button>
        <a href="{{ route('library.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
