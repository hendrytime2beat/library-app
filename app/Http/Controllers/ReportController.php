<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $startDate = $request->date('start_date')?->format('Y-m-d');
        $endDate = $request->date('end_date')?->format('Y-m-d');
        $perPage = $request->integer('per_page', 10);
        $perPage = in_array($perPage, [5, 10, 25, 50], true) ? $perPage : 10;

        $baseQuery = Borrowing::with(['member', 'book'])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('borrow_number', 'like', "%{$search}%")
                        ->orWhere('return_number', 'like', "%{$search}%")
                        ->orWhereRaw('CAST(borrow_date AS TEXT) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('CAST(return_date AS TEXT) LIKE ?', ["%{$search}%"])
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
            ->when(in_array($status, ['borrowed', 'returned', 'overdue'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($startDate, function ($query) use ($startDate) {
                $query->whereDate('borrow_date', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate('borrow_date', '<=', $endDate);
            });

        $summaryQuery = clone $baseQuery;

        $summary = [
            'total' => (clone $summaryQuery)->count(),
            'borrowed' => (clone $summaryQuery)->where('status', 'borrowed')->count(),
            'returned' => (clone $summaryQuery)->where('status', 'returned')->count(),
            'overdue' => (clone $summaryQuery)->where('status', 'overdue')->count(),
        ];

        $borrowings = $baseQuery
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('reports.index', compact(
            'borrowings',
            'summary',
            'search',
            'status',
            'startDate',
            'endDate',
            'perPage'
        ));
    }
}
