<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $activeMembers = Member::where('active_until', '>=', now())->count();
        $loansToday = Loan::whereDate('loan_date', now())->count();
        $currentlyBorrowed = Loan::whereNull('return_date')->count();

        $lateLoansCount = Loan::whereNull('return_date')->whereDate('due_date', '<', now())->count();

        $currentMonthFines = Loan::whereYear('return_date', now()->year)
                                 ->whereMonth('return_date', now()->month)
                                 ->sum('fine');

        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[] = Loan::whereDate('loan_date', $date->format('Y-m-d'))->count();
        }

        $topBooks = Book::withCount('loans')
                        ->orderByDesc('loans_count')
                        ->take(5)
                        ->get();

        $overdueLoans = Loan::with(['book', 'member'])
            ->whereNull('return_date')
            ->whereDate('due_date', '<', now())
            ->get();

        return view('dashboard', compact(
            'totalBooks',
            'activeMembers',
            'loansToday',
            'currentlyBorrowed',
            'lateLoansCount',
            'currentMonthFines',
            'chartLabels',
            'chartData',
            'topBooks',
            'overdueLoans'
        ));
    }
}
