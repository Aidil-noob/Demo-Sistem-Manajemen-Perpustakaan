@extends('layout.master')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Edit Buku</h1>
            <p class="text-gray-600">Perbarui informasi buku dalam koleksi perpustakaan.</p>
        </div>
        <a href="{{ route('buku.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Judul Buku -->
                <div class="md:col-span-2">
                    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">Judul Buku</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul', $buku->judul) }}" 
                        class="w-full px-4 py-3 rounded-lg border @error('judul') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                        placeholder="Masukkan judul lengkap buku">
                    @error('judul')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pengarang -->
                <div>
                    <label for="pengarang" class="block text-sm font-semibold text-gray-700 mb-2">Pengarang</label>
                    <input type="text" name="pengarang" id="pengarang" value="{{ old('pengarang', $buku->pengarang) }}" 
                        class="w-full px-4 py-3 rounded-lg border @error('pengarang') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                        placeholder="Nama penulis">
                    @error('pengarang')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tahun & Stok -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="tahun" class="block text-sm font-semibold text-gray-700 mb-2">Tahun Terbit</label>
                        <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $buku->tahun) }}" 
                            class="w-full px-4 py-3 rounded-lg border @error('tahun') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                            placeholder="Contoh: 2024">
                        @error('tahun')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="stok" class="block text-sm font-semibold text-gray-700 mb-2">Stok</label>
                        <input type="number" name="stok" id="stok" value="{{ old('stok', $buku->stok) }}" 
                            class="w-full px-4 py-3 rounded-lg border @error('stok') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                            placeholder="Jumlah">
                        @error('stok')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Sampul -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Sampul Buku</label>
                    <div class="flex items-start space-x-6">
                        <div class="flex-shrink-0">
                            <p class="text-xs text-gray-500 mb-2">Sampul Saat Ini:</p>
                            <img src="{{ asset('storage/' . $buku->sampul) }}" alt="Sampul {{ $buku->judul }}" class="w-32 h-48 object-cover rounded-lg shadow-sm border border-gray-200">
                        </div>
                        <div class="flex-grow">
                            <p class="text-xs text-gray-500 mb-2">Ganti Sampul (Opsional):</p>
                            <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-all">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk unggah</span> atau seret file</p>
                                    <p class="text-xs text-gray-500">PNG, JPG atau WEBP (Maks. 2MB)</p>
                                </div>
                                <input type="file" name="sampul" class="hidden" accept="image/*" />
                            </label>
                            @error('sampul')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex items-center justify-end space-x-4">
                <button type="reset" class="px-6 py-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:outline-none focus:ring-blue-100 transition-all">
                    Reset Perubahan
                </button>
                <button type="submit" class="px-6 py-3 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 transition-all shadow-lg shadow-blue-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
