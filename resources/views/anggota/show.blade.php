@extends('layout.master')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header & Navigation -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detail Anggota</h2>
        <div class="flex gap-3">
            <a href="{{ route('anggota.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg transition duration-200 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali
            </a>
            <a href="{{ route('anggota.edit', $anggota->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 flex items-center gap-2 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                </svg>
                Edit Profil
            </a>
        </div>
    </div>

    <!-- Member Profile Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-blue-600 h-32 md:h-48 w-full relative">
            <!-- Background Decoration -->
            <svg class="absolute bottom-0 left-0 mb-8" viewBox="0 0 375 283" fill="none" style="transform: scale(1.5); opacity: 0.1;">
                <rect x="159.52" y="175" width="152" height="152" rx="8" transform="rotate(-45 159.52 175)" fill="white"/>
                <rect y="107.48" width="152" height="152" rx="8" transform="rotate(-45 0 107.48)" fill="white"/>
            </svg>
        </div>
        
        <div class="px-8 pb-8">
            <div class="relative flex justify-center md:justify-start">
                <!-- Profile Image -->
                <div class="-mt-16 md:-mt-24 mb-4">
                    <img class="h-32 w-32 md:h-48 md:w-48 rounded-full object-cover border-4 border-white shadow-2xl bg-white" 
                         src="{{ asset('storage/' . $anggota->foto) }}" 
                         alt="{{ $anggota->nama }}">
                </div>
            </div>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $anggota->nama }}</h3>
                    <p class="text-blue-600 font-medium flex items-center gap-1 mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        Anggota Aktif Perpustakaan
                    </p>
                </div>
                <div class="flex items-center text-gray-500 text-sm italic">
                    Bergabung pada {{ $anggota->created_at->format('d M Y') }}
                </div>
            </div>

            <hr class="my-8 border-gray-100">

            <!-- Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Email Information -->
                <div class="flex items-start gap-4">
                    <div class="bg-blue-50 p-3 rounded-lg text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Alamat Email</p>
                        <p class="text-gray-800 font-medium text-lg">{{ $anggota->email }}</p>
                    </div>
                </div>

                <!-- Phone Information -->
                <div class="flex items-start gap-4">
                    <div class="bg-green-50 p-3 rounded-lg text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Nomor Telepon</p>
                        <p class="text-gray-800 font-medium text-lg">{{ $anggota->telepon }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats / History Placeholder -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
            <p class="text-sm text-gray-500 font-medium">Total Peminjaman</p>
            <p class="text-2xl font-bold text-gray-800">0</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-500">
            <p class="text-sm text-gray-500 font-medium">Buku Dipinjam</p>
            <p class="text-2xl font-bold text-gray-800">0</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-red-500">
            <p class="text-sm text-gray-500 font-medium">Terlambat</p>
            <p class="text-2xl font-bold text-gray-800">0</p>
        </div>
    </div>
</div>
@endsection
