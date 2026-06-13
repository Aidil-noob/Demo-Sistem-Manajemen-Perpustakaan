@extends('layout.master')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back Button -->
    <a href="{{ route('transaksi.index') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 mb-6 transition-colors duration-200">
        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Riwayat
    </a>

    <!-- Main Card -->
    <div class="bg-white shadow-xl ring-1 ring-gray-900/5 sm:rounded-2xl overflow-hidden">
        <div class="flex flex-col md:flex-row">
            <!-- Left Side: Visual/Instruction -->
            <div class="bg-blue-600 md:w-1/3 p-8 text-white flex flex-col justify-center">
                <div class="h-12 w-12 bg-white/20 rounded-lg flex items-center justify-center mb-6">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold mb-2">Formulir Peminjaman</h2>
                <p class="text-blue-100 text-sm">Pastikan data anggota dan buku yang dipilih sudah benar sebelum memproses peminjaman.</p>
                
                <ul class="mt-8 space-y-4 text-sm text-blue-50">
                    <li class="flex items-center">
                        <svg class="h-5 w-5 mr-3 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Verifikasi ID Anggota
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 mr-3 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Cek Ketersediaan Stok
                    </li>
                </ul>
            </div>

            <!-- Right Side: Form -->
            <div class="md:w-2/3 p-8 lg:p-12 bg-white">
                <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Select Anggota -->
                    <div>
                        <label for="id_anggota" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Nama Anggota</label>
                        <div class="relative">
                            <select name="id_anggota" id="id_anggota" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('id_anggota') border-red-500 @enderror">
                                <option value="">Cari Nama Anggota...</option>
                                @foreach($anggota as $a)
                                    <option value="{{ $a->id }}">{{ $a->nama }} (ID: {{ $a->id }})</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                            </div>
                        </div>
                        @error('id_anggota') <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <!-- Select Buku -->
                    <div>
                        <label for="id_buku" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Pilih Buku</label>
                        <div class="relative">
                            <select name="id_buku" id="id_buku" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('id_buku') border-red-500 @enderror">
                                <option value="">Judul Buku atau Pengarang...</option>
                                @foreach($buku as $b)
                                    <option value="{{ $b->id }}">{{ $b->judul }} — Stok: {{ $b->stok }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('id_buku') <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <!-- Input Tanggal -->
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="tgl_pinjam" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Tanggal Pinjam</label>
                            <input type="date" name="tgl_pinjam" id="tgl_pinjam" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('tgl_pinjam') border-red-500 @enderror" value="{{ date('Y-m-d') }}">
                            @error('tgl_pinjam') <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6">
                        <button type="submit" class="w-full flex justify-center items-center px-6 py-4 border border-transparent text-base font-bold rounded-xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-lg shadow-blue-200 transition-all duration-200">
                            Konfirmasi Peminjaman
                            <svg class="ml-2 -mr-1 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection