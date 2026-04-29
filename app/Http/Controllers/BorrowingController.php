<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $perPage = $request->integer('per_page', 10);
        $perPage = in_array($perPage, [5, 10, 25, 50], true) ? $perPage : 10;

        $borrowings = Borrowing::with(['member', 'book'])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('borrow_number', 'like', "%{$search}%")
                        ->orWhere('return_number', 'like', "%{$search}%")
                        ->orWhereRaw('CAST(borrow_date AS TEXT) LIKE ?', ["%{$search}%"])
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('member', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('member_number', 'like', "%{$search}%");
                        })
                        ->orWhereHas('book', function ($query) use ($search) {
                            $query->where('sku', 'like', "%{$search}%")
                                ->orWhere('title', 'like', "%{$search}%")
                                ->orWhere('publisher', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings', 'search', 'perPage'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();
        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
        ]);

        $validated['status'] = 'borrowed';

        try {
            DB::transaction(function () use ($validated) {
                $book = Book::whereKey($validated['book_id'])->lockForUpdate()->firstOrFail();

                if (!$book->isAvailable()) {
                    throw new \RuntimeException('This book is not available for borrowing.');
                }

                Borrowing::create($validated);
                $book->decrement('stock');
            });
        } catch (\Exception $e) {
            $message = $e->getMessage() === 'This book is not available for borrowing.'
                ? ['book_id' => $e->getMessage()]
                : ['error' => 'Failed to create borrowing.'];

            return back()->withErrors($message)->withInput();
        }

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing created successfully.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'book']);
        return view('borrowings.show', compact('borrowing'));
    }

    public function destroy(Borrowing $borrowing)
    {
        if (!$borrowing->isReturned()) {
            return back()->withErrors(['error' => 'Cannot delete an active borrowing. Return the book first.']);
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing record deleted successfully.');
    }
}
