<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight print:hidden">
                {{ __('Laporan Peminjaman') }}
            </h2>
            <div class="space-x-2 print:hidden">
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Print Laporan
                </button>
                
                <a href="{{ request()->fullUrlWithQuery(['export' => 1]) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export Excel
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Header Cetak Khusus (Hanya muncul saat di-print) -->
    <div class="hidden print:block text-center mb-8 pb-4 border-b-2 border-black">
        <h1 class="text-2xl font-bold uppercase">Laporan Peminjaman Buku</h1>
        <h2 class="text-xl font-bold uppercase">SIM Perpustakaan</h2>
        <p class="text-sm mt-1">Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Filter Section -->
            <div class="bg-white p-6 shadow-sm sm:rounded-xl border border-gray-100 print:hidden">
                <form method="GET" action="{{ route('reports.loans') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <x-input-label for="start_date" value="Dari Tanggal" />
                        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" value="{{ $startDate }}" />
                    </div>
                    <div>
                        <x-input-label for="end_date" value="Sampai Tanggal" />
                        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" value="{{ $endDate }}" />
                    </div>
                    <div>
                        <x-input-label for="status" value="Status Peminjaman" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ $status == 'aktif' ? 'selected' : '' }}>Aktif / Sedang Dipinjam</option>
                            <option value="terlambat" {{ $status == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                            <option value="dikembalikan" {{ $status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit" class="w-full justify-center inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Terapkan Filter
                        </button>
                        @if($startDate || $status)
                        <a href="{{ route('reports.loans') }}" class="justify-center inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition ease-in-out duration-150">
                            Reset
                        </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-indigo-50 p-6 rounded-xl border border-indigo-100 flex items-center justify-between print:bg-transparent print:border-black print:rounded-none">
                    <div>
                        <p class="text-sm font-medium text-indigo-600 print:text-black">Total Transaksi Sesuai Filter</p>
                        <p class="mt-1 text-3xl font-bold text-indigo-900 print:text-black">{{ number_format($totalTransactions) }}</p>
                    </div>
                    <div class="p-3 bg-indigo-100 rounded-full print:hidden">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                </div>
                
                <div class="bg-yellow-50 p-6 rounded-xl border border-yellow-100 flex items-center justify-between print:bg-transparent print:border-black print:rounded-none">
                    <div>
                        <p class="text-sm font-medium text-yellow-700 print:text-black">Total Denda Terkumpul Sesuai Filter</p>
                        <p class="mt-1 text-3xl font-bold text-yellow-900 print:text-black">Rp {{ number_format($totalFines, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-yellow-100 rounded-full print:hidden">
                        <svg class="w-8 h-8 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg print:shadow-none print:border print:border-black">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 print:text-black">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b print:bg-gray-200">
                            <tr>
                                <th scope="col" class="px-6 py-3 border-r print:border-black">No</th>
                                <th scope="col" class="px-6 py-3 border-r print:border-black">Peminjam</th>
                                <th scope="col" class="px-6 py-3 border-r print:border-black">Buku</th>
                                <th scope="col" class="px-6 py-3 border-r print:border-black">Tgl Pinjam</th>
                                <th scope="col" class="px-6 py-3 border-r print:border-black">Jatuh Tempo</th>
                                <th scope="col" class="px-6 py-3 border-r print:border-black text-center">Status</th>
                                <th scope="col" class="px-6 py-3 text-right">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($loans as $loan)
                                @php
                                    $statusBg = 'bg-blue-100 text-blue-800';
                                    $statusText = 'Aktif';
                                    if ($loan->return_date) {
                                        $statusBg = 'bg-green-100 text-green-800';
                                        $statusText = 'Dikembalikan';
                                    } elseif ($loan->due_date < now()) {
                                        $statusBg = 'bg-red-100 text-red-800';
                                        $statusText = 'Terlambat';
                                    }
                                @endphp
                                <tr class="bg-white border-b hover:bg-gray-50 print:border-black">
                                    <td class="px-6 py-4 border-r print:border-black">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-900 border-r print:border-black print:text-black">
                                        {{ $loan->member->name ?? 'Dihapus' }}
                                    </td>
                                    <td class="px-6 py-4 border-r print:border-black">
                                        {{ $loan->book->title ?? 'Dihapus' }}
                                    </td>
                                    <td class="px-6 py-4 border-r print:border-black">
                                        {{ $loan->loan_date->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 border-r print:border-black">
                                        {{ $loan->due_date->format('d/m/Y') }}
                                        @if(!$loan->return_date && $loan->due_date < now())
                                            <div class="text-xs text-red-600 mt-1 print:text-black">
                                                (Terlambat {{ floor(now()->diffInDays($loan->due_date)) }} hari)
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center border-r print:border-black">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusBg }} print:bg-transparent print:text-black print:border print:border-black print:px-1">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-medium {{ $loan->fine > 0 ? 'text-red-600 print:text-black' : '' }}">
                                        {{ $loan->fine > 0 ? 'Rp ' . number_format($loan->fine, 0, ',', '.') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        Tidak ada data peminjaman yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="hidden print:block mt-8 pt-8">
                <div class="flex justify-end pr-12">
                    <div class="text-center">
                        <p class="mb-16">Mengetahui,<br>Kepala Perpustakaan</p>
                        <p class="font-bold border-b border-black inline-block px-4">________________________</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
