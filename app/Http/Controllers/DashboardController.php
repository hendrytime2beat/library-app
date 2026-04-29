<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers = Member::count();
        $totalBooks = Book::count();
        $totalBorrowings = Borrowing::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();

        // Weekly borrowing statistics for the last 8 weeks
        $weeklyStats = Borrowing::select(
                DB::raw('EXTRACT(WEEK FROM borrow_date) as week'),
                DB::raw('EXTRACT(YEAR FROM borrow_date) as year'),
                DB::raw('COUNT(*) as total')
            )
            ->where('borrow_date', '>=', Carbon::now()->subWeeks(8))
            ->groupBy('year', 'week')
            ->orderBy('year')
            ->orderBy('week')
            ->get();

        // Prepare chart data
        $chartLabels = [];
        $chartData = [];

        for ($i = 7; $i >= 0; $i--) {
            $date = Carbon::now()->subWeeks($i);
            $label = 'Week ' . $date->format('W');
            $chartLabels[] = $label;

            $weekNumber = $date->format('W');
            $year = $date->format('Y');

            $count = $weeklyStats->firstWhere(function ($stat) use ($weekNumber, $year) {
                return $stat->week == $weekNumber && $stat->year == $year;
            });

            $chartData[] = $count ? $count->total : 0;
        }

        return view('dashboard.index', compact(
            'totalMembers',
            'totalBooks',
            'totalBorrowings',
            'activeBorrowings',
            'chartLabels',
            'chartData'
        ));
    }
}
