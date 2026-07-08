<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Category;
use App\Models\Author;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard Cards
        $totalBooks = Book::count();

        $totalMembers = Member::count();

        $activeMembers = Member::whereHas('borrows', function ($query) {
            $query->where('status', 'Borrowed');
        })->count();

        $borrowedBooks = Borrow::where('status', 'Borrowed')->count();

        $availableBooks = Book::sum('available_quantity');

        $overdueBooks = Borrow::where('status', 'Borrowed')
            ->whereDate('return_date', '<', Carbon::today())
            ->count();

        $totalFine = Borrow::sum('fine');

        // Recent Borrows
        $recentBorrows = Borrow::with(['book', 'member.user'])
            ->latest()
            ->take(5)
            ->get();

        // Low Stock Books
        $lowStockBooks = Book::where('available_quantity', '<=', 5)
            ->orderBy('available_quantity')
            ->take(5)
            ->get();

        // Latest Members
        $latestMembers = Member::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Monthly Borrow Statistics
        $monthLabels = [];
        $monthlyBorrows = [];

        for ($i = 1; $i <= 12; $i++) {

            $monthLabels[] = Carbon::create()->month($i)->format('M');

            $monthlyBorrows[] = Borrow::whereMonth('borrow_date', $i)
                ->whereYear('borrow_date', Carbon::now()->year)
                ->count();
        }

        // Most Borrowed Books
        $popularBooks = Borrow::select(
                'book_id',
                DB::raw('COUNT(*) as total')
            )
            ->with('book')
            ->groupBy('book_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Monthly Fine Collection
        $monthlyFine = [];

        for ($i = 1; $i <= 12; $i++) {

            $monthlyFine[] = Borrow::whereMonth('return_date', $i)
                ->whereYear('return_date', Carbon::now()->year)
                ->sum('fine');
        }
        $categoriesCount = Category::count();

$authorsCount = Author::count();

$membersCount = $totalMembers;

$borrowsCount = $borrowedBooks;

$recentMembers = $latestMembers;

$borrowedCount = Borrow::where('status', 'Borrowed')->count();

$returnedCount = Borrow::where('status', 'Returned')->count();
$trendLabels = [];
$trendData = [];

for ($i = 6; $i >= 0; $i--) {

    $date = Carbon::today()->subDays($i);

    $trendLabels[] = $date->format('d M');

    $trendData[] = Borrow::whereDate('borrow_date', $date)->count();
}

        return view('dashboard', compact(

    'totalBooks',
    'totalMembers',
    'activeMembers',
    'borrowedBooks',
    'availableBooks',
    'overdueBooks',
    'totalFine',

    'recentBorrows',

    'lowStockBooks',

    'latestMembers',

    'monthLabels',

    'monthlyBorrows',

    'popularBooks',

    'monthlyFine',

    'categoriesCount',

    'authorsCount',

    'membersCount',

    'borrowsCount',

    'recentMembers',

    'borrowedCount',

    'returnedCount',

    'trendLabels',

    'trendData'

));
    }
}