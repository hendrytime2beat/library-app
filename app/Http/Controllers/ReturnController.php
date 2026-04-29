<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $perPage = $request->integer('per_page', 10);
        $perPage = in_array($perPage, [5, 10, 25, 50], true) ? $perPage : 10;

        $borrowings = Borrowing::with(['member', 'book'])
            ->where(function ($query) {
                $query->where('status', 'borrowed')
                    ->orWhere('status', 'overdue');
            })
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
            ->orderBy('borrow_date')
            ->paginate($perPage)
            ->withQueryString();

        return view('returns.index', compact('borrowings', 'search', 'perPage'));
    }

    public function process(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->isReturned()) {
            return back()->withErrors(['error' => 'This book has already been returned.']);
        }

        $validated = $request->validate([
            'return_date' => 'required|date|after_or_equal:' . $borrowing->borrow_date->format('Y-m-d'),
        ]);

        DB::beginTransaction();
        try {
            $borrowing->update([
                'return_date' => Carbon::parse($validated['return_date']),
                'status' => 'returned',
            ]);

            if (empty($borrowing->return_number)) {
                $borrowing->updateQuietly([
                    'return_number' => 'RTN-' . str_pad((string) $borrowing->id, 6, '0', STR_PAD_LEFT),
                ]);
            }

            $borrowing->book->increment('stock');
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to process return.']);
        }

        return redirect()->route('returns.index')
            ->with('success', 'Book returned successfully.');
    }
}
