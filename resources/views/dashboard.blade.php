<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Overdue Notifications --}}
            @if($overdueLoans->count() > 0)
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
                <div class="flex items-start">
                    <div class="flex-shrink-0 mt-0.5">
                        <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">
                            Peringatan: Terdapat {{ $overdueLoans->count() }} Peminjaman Terlambat!
                        </h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($overdueLoans as $loan)
                                    <li>Buku <strong>{{ $loan->book->title ?? 'Tidak diketahui' }}</strong> dipinjam oleh <strong>{{ $loan->member->name ?? 'Tidak diketahui' }}</strong> (Jatuh tempo: {{ $loan->due_date->format('d M Y') }})</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Stats Grid --}}
            <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 md:gap-6">
                <!-- Total Books -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Total Buku</p>
                                <p class="mt-1 text-3xl font-semibold text-gray-900">{{ number_format($totalBooks) }}</p>
                            </div>
                            <div class="p-3 bg-blue-50 rounded-full hidden sm:block">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Members -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Anggota Aktif</p>
                                <p class="mt-1 text-3xl font-semibold text-gray-900">{{ number_format($activeMembers) }}</p>
                            </div>
                            <div class="p-3 bg-green-50 rounded-full hidden sm:block">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loans Today -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Pinjam Hari Ini</p>
                                <p class="mt-1 text-3xl font-semibold text-gray-900">{{ number_format($loansToday) }}</p>
                            </div>
                            <div class="p-3 bg-purple-50 rounded-full hidden sm:block">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Currently Borrowed -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Sedang Dipinjam</p>
                                <p class="mt-1 text-3xl font-semibold text-gray-900">{{ number_format($currentlyBorrowed) }}</p>
                            </div>
                            <div class="p-3 bg-orange-50 rounded-full hidden sm:block">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                <!-- Late Loans -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Peminjaman Terlambat</p>
                                <p class="mt-1 text-3xl font-semibold text-red-600">{{ number_format($lateLoansCount) }}</p>
                            </div>
                            <div class="p-3 bg-red-50 rounded-full hidden sm:block">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Monthly Fines -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Denda Bulan Ini</p>
                                <p class="mt-1 text-xl lg:text-2xl font-semibold text-gray-900">Rp {{ number_format($currentMonthFines, 0, ',', '.') }}</p>
                            </div>
                            <div class="p-3 bg-yellow-50 rounded-full hidden sm:block">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                <!-- Bar Chart -->
                <div class="bg-white p-6 shadow-sm sm:rounded-xl border border-gray-100">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Grafik Peminjaman (7 Hari Terakhir)</h3>
                    <div class="relative h-64 w-full">
                        <canvas id="loanChart"></canvas>
                    </div>
                </div>

                <!-- Top Books Table -->
                <div class="bg-white p-6 shadow-sm sm:rounded-xl border border-gray-100">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Top 5 Buku Paling Banyak Dipinjam</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                <tr>
                                    <th scope="col" class="px-4 py-2">Judul Buku</th>
                                    <th scope="col" class="px-4 py-2 text-center">Total Pinjam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topBooks as $book)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium text-gray-900">{{ $book->title }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $book->loans_count }}x</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-6 text-center text-gray-500">Belum ada data peminjaman.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const ctx = document.getElementById('loanChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: {!! json_encode($chartLabels) !!},
                            datasets: [{
                                label: 'Jumlah Peminjaman',
                                data: {!! json_encode($chartData) !!},
                                backgroundColor: 'rgba(79, 70, 229, 0.6)',
                                borderColor: 'rgb(79, 70, 229)',
                                borderWidth: 1,
                                borderRadius: 4,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: false
                                }
                            }
                        }
                    });
                });
            </script>
        </div>
    </div>
</x-app-layout>
