<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;

use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        
        $loans = Loan::with(['member', 'book'])
            ->when($status === 'aktif', function ($q) {
                $q->whereNull('return_date')->whereDate('due_date', '>=', now());
            })
            ->when($status === 'terlambat', function ($q) {
                $q->whereNull('return_date')->whereDate('due_date', '<', now());
            })
            ->when($status === 'dikembalikan', function ($q) {
                $q->whereNotNull('return_date');
            })
            ->when($search, function ($query) use ($search) {
                $query->whereHas('member', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nik', 'like', "%{$search}%");
                })->orWhereHas('book', function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                });
            })
            ->latest('loan_date')
            ->paginate(10);
            
        return view('loans.index', compact('loans', 'search', 'status'));
    }

    public function create()
    {
        $members = Member::all();
        $books = Book::where('stock', '>', 0)->get();
        return view('loans.create', compact('members', 'books'));
    }

    public function store(StoreLoanRequest $request)
    {
        $member = Member::findOrFail($request->member_id);
        $book = Book::findOrFail($request->book_id);

        if (!$member->is_active) {
            return back()->withInput()->with('error', 'Anggota sudah kadaluarsa dan tidak bisa meminjam buku.');
        }

        if ($book->stock <= 0) {
            return back()->withInput()->with('error', 'Stok buku habis.');
        }

        $activeLoansCount = $member->loans()->whereNull('return_date')->count();
        if ($activeLoansCount >= 3) {
            return back()->withInput()->with('error', 'Anggota ini sudah mencapai batas maksimal peminjaman (3 buku aktif).');
        }

        DB::beginTransaction();
        try {
            Loan::create($request->validated());
            DB::commit();
            
            return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat menyimpan peminjaman.');
        }
    }

    public function returnBook(Request $request, Loan $loan)
    {
        if ($loan->return_date) {
            return back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        $returnDate = now();
        $fine = 0;

        if ($returnDate->startOfDay()->gt($loan->due_date->startOfDay())) {
            $daysLate = $returnDate->startOfDay()->diffInDays($loan->due_date->startOfDay());
            $fine = $daysLate * 1000;
        }

        DB::beginTransaction();
        try {
            $loan->update([
                'return_date' => $returnDate,
                'fine' => $fine
            ]);
            
            DB::commit();
            
            $message = 'Buku berhasil dikembalikan.';
            if ($fine > 0) {
                $message .= ' Terdapat denda keterlambatan sebesar Rp ' . number_format($fine, 0, ',', '.');
            }
            
            return redirect()->route('loans.index')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem saat proses pengembalian.');
        }
    }

    public function show(Loan $loan)
    {
        return redirect()->route('loans.index');
    }

    public function edit(Loan $loan)
    {
        return redirect()->route('loans.index');
    }

    public function update(UpdateLoanRequest $request, Loan $loan)
    {
        return redirect()->route('loans.index');
    }

    public function destroy(Loan $loan)
    {
        return redirect()->route('loans.index');
    }
}
