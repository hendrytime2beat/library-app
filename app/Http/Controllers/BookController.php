<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $perPage = $request->integer('per_page', 10);
        $perPage = in_array($perPage, [5, 10, 25, 50], true) ? $perPage : 10;

        $books = Book::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('sku', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%")
                        ->orWhere('dimensions', 'like', "%{$search}%")
                        ->orWhereRaw('CAST(stock AS TEXT) LIKE ?', ["%{$search}%"]);
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('books.index', compact('books', 'search', 'perPage'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:100|unique:books,sku',
            'title' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'dimensions' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book created successfully.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function show(Book $book)
    {
        $book->loadCount([
            'borrowings',
            'activeBorrowings',
        ]);

        $borrowings = $book->borrowings()
            ->with('member')
            ->latest()
            ->take(5)
            ->get();

        return view('books.show', compact('book', 'borrowings'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:100|unique:books,sku,' . $book->id,
            'title' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'dimensions' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
