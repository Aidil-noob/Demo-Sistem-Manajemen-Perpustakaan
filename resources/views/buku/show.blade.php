@extends('layout.master')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('buku.index') }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Daftar Buku
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="md:flex">
                <div class="md:flex-shrink-0 bg-gray-200 flex items-center justify-center p-8 md:w-1/3">
                    @if($buku->sampul)
                        <img src="{{ asset('storage/' . $buku->sampul) }}" alt="{{ $buku->judul }}" class="w-full max-w-[250px] rounded-lg shadow-md border border-gray-200 object-cover">
                    @else
                        <div class="w-full h-64 bg-gray-300 flex items-center justify-center rounded-lg">
                            <span class="text-gray-500 italic">Tidak ada sampul</span>
                        </div>
                    @endif
                </div>
                <div class="p-8 md:w-2/3">
                    <div class="uppercase tracking-wide text-sm text-blue-600 font-semibold mb-1">Detail Buku</div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $buku->judul }}</h1>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                        <div>
                            <p class="text-sm text-gray-500 uppercase font-bold">Pengarang</p>
                            <p class="text-lg text-gray-800">{{ $buku->pengarang }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 uppercase font-bold">Tahun Terbit</p>
                            <p class="text-lg text-gray-800">{{ $buku->tahun }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 uppercase font-bold">Stok</p>
                            <p class="text-lg">
                                <span class="px-3 py-1 text-sm font-semibold bg-green-100 text-green-800 rounded-full">
                                    {{ $buku->stok }} Tersedia
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-100 flex gap-3">
                        <a class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg font-semibold transition shadow-sm" href="{{ route('buku.edit', $buku->id) }}">
                            Edit Buku
                        </a>
                        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-semibold transition shadow-sm">
                                Hapus Buku
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
