@extends('layout.master')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Koleksi Buku</h2>
        <a href="{{ route('buku.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 font-medium transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali ke Katalog
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Judul Buku -->
                <div class="col-span-1 md:col-span-2">
                    <label for="judul" class="block text-sm font-bold text-gray-700 mb-2">Judul Lengkap Buku</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </span>
                        <input type="text" name="judul" id="judul" value="{{ old('judul') }}" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl border @error('judul') border-red-500 @else border-gray-300 @enderror focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition outline-none" 
                               placeholder="Contoh: Harry Potter and the Philosopher's Stone">
                    </div>
                    @error('judul')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pengarang -->
                <div class="col-span-1 md:col-span-2">
                    <label for="pengarang" class="block text-sm font-bold text-gray-700 mb-2">Nama Pengarang</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        <input type="text" name="pengarang" id="pengarang" value="{{ old('pengarang') }}" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl border @error('pengarang') border-red-500 @else border-gray-300 @enderror focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition outline-none" 
                               placeholder="Nama penulis atau pengarang">
                    </div>
                    @error('pengarang')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tahun Terbit -->
                <div>
                    <label for="tahun" class="block text-sm font-bold text-gray-700 mb-2">Tahun Terbit</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <input type="number" name="tahun" id="tahun" value="{{ old('tahun') }}" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl border @error('tahun') border-red-500 @else border-gray-300 @enderror focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition outline-none" 
                               placeholder="Contoh: 2023">
                    </div>
                    @error('tahun')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stok -->
                <div>
                    <label for="stok" class="block text-sm font-bold text-gray-700 mb-2">Jumlah Stok</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </span>
                        <input type="number" name="stok" id="stok" value="{{ old('stok') }}" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl border @error('stok') border-red-500 @else border-gray-300 @enderror focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition outline-none" 
                               placeholder="Buku yang tersedia">
                    </div>
                    @error('stok')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sampul Buku -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Sampul Buku</label>
                    <div class="flex flex-col md:flex-row gap-6">
                        <!-- Preview Box -->
                        <div id="image-preview-container" class="flex-shrink-0 w-40 h-56 bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center overflow-hidden">
                            <img id="image-preview" src="#" alt="Pratinjau Sampul" class="hidden w-full h-full object-cover">
                            <div id="preview-placeholder" class="text-center p-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-xs text-gray-400">Pratinjau Sampul</p>
                            </div>
                        </div>

                        <!-- Upload Area -->
                        <div class="flex-1">
                            <div class="relative group h-full">
                                <input type="file" name="sampul" id="sampul" accept="image/*" onchange="previewImage(event)"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div class="h-full border-2 border-dashed border-gray-300 group-hover:border-blue-400 group-hover:bg-blue-50 transition rounded-xl flex flex-col items-center justify-center p-6 text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400 group-hover:text-blue-500 mb-2 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    <p class="text-sm font-medium text-gray-600">Klik atau seret file sampul ke sini</p>
                                    <p class="text-xs text-gray-400 mt-1">PNG, JPG atau WEBP (Maks. 2MB)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @error('sampul')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-10 flex justify-end gap-4 border-t border-gray-100 pt-8">
                <a href="{{ route('buku.index') }}" class="px-8 py-3 rounded-xl text-gray-600 font-bold hover:bg-gray-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-200 transform transition active:scale-95">
                    Simpan Buku
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('preview-placeholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
