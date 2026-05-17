<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Anggota') }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('members.edit', $member->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
                    Edit Anggota
                </a>
                <a href="{{ route('members.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded shadow">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Informasi Profil</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $member->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">NIK</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $member->nik }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">No. Telepon</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $member->phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Alamat Lengkap</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $member->address }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Aktif Sampai</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $member->active_until->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status Keanggotaan</dt>
                            <dd class="mt-1">
                                @if($member->is_active)
                                    <span class="bg-green-100 text-green-800 text-sm font-medium px-2.5 py-0.5 rounded-full">Aktif</span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-sm font-medium px-2.5 py-0.5 rounded-full">Kadaluarsa</span>
                                @endif
                            </dd>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Riwayat Peminjaman ({{ $member->loans->count() }} Peminjaman)</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                <tr>
                                    <th scope="col" class="px-4 py-3">No</th>
                                    <th scope="col" class="px-4 py-3">Buku</th>
                                    <th scope="col" class="px-4 py-3">Tanggal Pinjam</th>
                                    <th scope="col" class="px-4 py-3">Jatuh Tempo</th>
                                    <th scope="col" class="px-4 py-3">Tanggal Kembali</th>
                                    <th scope="col" class="px-4 py-3 text-right">Denda (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($member->loans as $index => $loan)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-4 py-4">{{ $index + 1 }}</td>
                                        <td class="px-4 py-4 font-medium text-gray-900">{{ $loan->book->title ?? 'Buku Dihapus' }}</td>
                                        <td class="px-4 py-4">{{ $loan->loan_date->format('d/m/Y') }}</td>
                                        <td class="px-4 py-4">{{ $loan->due_date->format('d/m/Y') }}</td>
                                        <td class="px-4 py-4">
                                            @if($loan->return_date)
                                                <span class="text-green-600 font-medium">{{ $loan->return_date->format('d/m/Y') }}</span>
                                            @else
                                                <span class="text-red-500 font-medium italic">Belum kembali</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-right">
                                            {{ number_format($loan->fine, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                            Anggota ini belum pernah meminjam buku.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
