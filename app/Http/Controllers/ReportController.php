<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Exports\LoansExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function loans(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $status = $request->get('status');

        $query = Loan::with(['member', 'book']);

        if ($startDate && $endDate) {
            $query->whereBetween('loan_date', [$startDate, $endDate]);
        }

        if ($status === 'aktif') {
            $query->whereNull('return_date')->whereDate('due_date', '>=', now());
        } elseif ($status === 'terlambat') {
            $query->whereNull('return_date')->whereDate('due_date', '<', now());
        } elseif ($status === 'dikembalikan') {
            $query->whereNotNull('return_date');
        }

        $loans = $query->latest('loan_date')->get();
        
        $totalTransactions = $loans->count();
        $totalFines = $loans->sum('fine');

        if ($request->has('export')) {
            return Excel::download(new LoansExport($loans), 'Laporan_Peminjaman_' . now()->format('Ymd') . '.xlsx');
        }

        return view('reports.loans', compact('loans', 'totalTransactions', 'totalFines', 'startDate', 'endDate', 'status'));
    }
}
