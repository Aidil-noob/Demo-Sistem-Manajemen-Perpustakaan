@extends('layout.master')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 space-y-4 md:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Riwayat Transaksi</h1>
            <p class="mt-2 text-sm text-gray-600">Kelola peminjaman dan pengembalian buku dalam satu tempat.</p>
        </div>
        <a href="{{ route('transaksi.create') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-all duration-200">
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-0h6m-6 0H6"/>
            </svg>
            Tambah Peminjaman
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-md bg-green-50 p-4 border border-green-200 flex items-center">
            <svg class="h-5 w-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm font-medium text-green-800">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-md bg-red-50 p-4 border border-red-200 flex items-center">
            <svg class="h-5 w-5 text-red-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm font-medium text-red-800">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Content Card -->
    <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl overflow-hidden">
        @if($transaksi->isEmpty())
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">Belum ada transaksi</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai dengan mencatat peminjaman buku pertama.</p>
                <div class="mt-6">
                    <a href="{{ route('transaksi.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        Tambah Peminjaman
                    </a>
                </div>
            </div>
        @else
            <!-- Desktop View (Table) - Hidden on Mobile -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Anggota</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Buku</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($transaksi as $t)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        @if($t->anggota->foto)
                                            <img class="h-10 w-10 rounded-full object-cover border border-gray-200" src="{{ asset('storage/' . $t->anggota->foto) }}" alt="{{ $t->anggota->nama }}">
                                        @else
                                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center border border-blue-200">
                                                <span class="text-blue-700 font-bold">{{ substr($t->anggota->nama, 0, 1) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $t->anggota->nama }}</div>
                                        <div class="text-sm text-gray-500">{{ $t->anggota->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs truncate font-medium">{{ $t->buku->judul }}</div>
                                <div class="text-xs text-gray-500">{{ $t->buku->pengarang }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-xs text-gray-500 uppercase tracking-tighter">Pinjam: <span class="text-gray-900 font-medium">{{ \Carbon\Carbon::parse($t->tgl_pinjam)->format('d M Y') }}</span></div>
                                @if($t->tgl_kembali)
                                    <div class="text-xs text-gray-500 uppercase tracking-tighter mt-1">Kembali: <span class="text-green-600 font-medium">{{ \Carbon\Carbon::parse($t->tgl_kembali)->format('d M Y') }}</span></div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($t->status == 'peminjaman')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        <span class="mr-1.5 h-2 w-2 rounded-full bg-yellow-400"></span>
                                        Dipinjam
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                        <span class="mr-1.5 h-2 w-2 rounded-full bg-green-400"></span>
                                        Kembali
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if($t->status == 'peminjaman')
                                <form action="{{ route('transaksi.update', $t->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-blue-600 text-sm font-medium rounded-md text-blue-600 bg-white hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-150" onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                        Selesaikan
                                    </button>
                                </form>
                                @else
                                    <span class="text-gray-400">
                                        <svg class="ml-auto h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile View (Card List) - Shown only on Mobile -->
            <div class="md:hidden divide-y divide-gray-200">
                @foreach($transaksi as $t)
                <div class="p-4 space-y-3">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center">
                            @if($t->anggota->foto)
                                <img class="h-8 w-8 rounded-full object-cover border border-gray-200" src="{{ asset('storage/' . $t->anggota->foto) }}" alt="{{ $t->anggota->nama }}">
                            @else
                                <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm border border-blue-200">
                                    {{ substr($t->anggota->nama, 0, 1) }}
                                </div>
                            @endif
                            <span class="ml-2 font-bold text-gray-900">{{ $t->anggota->nama }}</span>
                        </div>
                        @if($t->status == 'peminjaman')
                            <span class="px-2 py-1 text-[10px] font-bold uppercase rounded bg-yellow-100 text-yellow-800">Pinjam</span>
                        @else
                            <span class="px-2 py-1 text-[10px] font-bold uppercase rounded bg-green-100 text-green-800">Selesai</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">{{ $t->buku->judul }}</p>
                        <p class="text-xs text-gray-500 italic">{{ $t->buku->pengarang }}</p>
                    </div>
                    <div class="flex justify-between items-center text-xs text-gray-500 pt-2 border-t border-gray-50">
                        <span>{{ \Carbon\Carbon::parse($t->tgl_pinjam)->format('d/m/Y') }}</span>
                        @if($t->status == 'peminjaman')
                        <form action="{{ route('transaksi.update', $t->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="text-blue-600 font-bold uppercase tracking-widest text-[10px]" onclick="return confirm('Kembalikan?')">
                                Kembalikan &rarr;
                            </button>
                        </form>
                        @else
                            <span class="text-green-600 font-bold uppercase tracking-widest text-[10px]">Lunas</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection