<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Peminjaman') }}
            </h2>
            <a href="{{ route('loans.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                Catat Peminjaman
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    
                    {{-- Form Pencarian dan Filter --}}
                    <form action="{{ route('loans.index') }}" method="GET" class="mb-6 flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2">
                        <select name="status" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm text-gray-700">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                            <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                        <div class="flex flex-grow">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama anggota, NIK, atau judul buku..." class="flex-grow rounded-l-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-r-md">Filter</button>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                <tr>
                                    <th scope="col" class="px-4 py-3">No</th>
                                    <th scope="col" class="px-4 py-3">Nama Anggota</th>
                                    <th scope="col" class="px-4 py-3">Buku yang Dipinjam</th>
                                    <th scope="col" class="px-4 py-3 text-center">Tgl Pinjam</th>
                                    <th scope="col" class="px-4 py-3 text-center">Jatuh Tempo</th>
                                    <th scope="col" class="px-4 py-3 text-center">Status</th>
                                    <th scope="col" class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($loans as $index => $loan)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-4 py-4">{{ $loans->firstItem() + $index }}</td>
                                        <td class="px-4 py-4">
                                            <div class="font-medium text-gray-900">{{ $loan->member->name ?? 'Anggota Dihapus' }}</div>
                                            <div class="text-xs text-gray-500">NIK: {{ $loan->member->nik ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="font-medium text-gray-900">{{ $loan->book->title ?? 'Buku Dihapus' }}</div>
                                            <div class="text-xs text-gray-500">Kategori: {{ $loan->book->category->name ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-4 text-center">{{ $loan->loan_date->format('d M Y') }}</td>
                                        <td class="px-4 py-4 text-center font-semibold {{ !$loan->return_date && $loan->due_date < now() ? 'text-red-600' : 'text-gray-900' }}">
                                            {{ $loan->due_date->format('d M Y') }}
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            @if($loan->return_date)
                                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Dikembalikan</span>
                                            @elseif($loan->due_date < now())
                                                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Terlambat</span>
                                            @else
                                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Aktif</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-center" x-data="{ openModal: false }">
                                            @if(!$loan->return_date)
                                                @php
                                                    $daysLate = now()->startOfDay()->gt($loan->due_date->startOfDay()) ? now()->startOfDay()->diffInDays($loan->due_date->startOfDay()) : 0;
                                                    $fine = $daysLate * 1000;
                                                @endphp
                                                <button @click="openModal = true" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1 px-3 rounded text-xs shadow">Kembalikan</button>

                                                <!-- Modal -->
                                                <div x-show="openModal" class="fixed inset-0 z-50 overflow-y-auto text-left" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
                                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                                        <div x-show="openModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="openModal = false"></div>
                                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                                        <div x-show="openModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                                <div class="sm:flex sm:items-start">
                                                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                                                        <h3 class="text-lg leading-6 font-medium text-gray-900">Konfirmasi Pengembalian</h3>
                                                                        <div class="mt-2 text-sm text-gray-500">
                                                                            <p>Buku: <strong>{{ $loan->book->title ?? '-' }}</strong></p>
                                                                            <p>Peminjam: <strong>{{ $loan->member->name ?? '-' }}</strong></p>
                                                                            
                                                                            <div class="mt-4 p-3 bg-gray-50 rounded border border-gray-200">
                                                                                <div class="flex justify-between mb-1"><span class="text-gray-500">Keterlambatan:</span><span class="font-medium {{ $daysLate > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $daysLate }} hari</span></div>
                                                                                <div class="flex justify-between"><span class="text-gray-500">Total Denda:</span><span class="font-bold text-lg {{ $fine > 0 ? 'text-red-600' : 'text-green-600' }}">Rp {{ number_format($fine, 0, ',', '.') }}</span></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                                <form action="{{ route('loans.return', $loan->id) }}" method="POST">
                                                                    @csrf
                                                                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">Konfirmasi</button>
                                                                </form>
                                                                <button type="button" @click="openModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-gray-400 italic text-xs">Selesai</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                            Tidak ada data peminjaman yang cocok.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $loans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
