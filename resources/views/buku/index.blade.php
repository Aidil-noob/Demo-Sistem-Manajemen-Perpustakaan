@extends('layout.master')

@section('content')
<div class="p-0 sm:p-6 bg-gray-50 min-h-screen">
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Manajemen Buku</h1>
    <a class="w-full sm:w-auto text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-md transition" href="{{ route('buku.create') }}">
      + Tambah Buku
    </a>
  </div>

  @if(session('success'))
  <div class="bg-green-200 p-3 mb-4 rounded">
      {{ session('success') }}
  </div>
  @endif
    
  <div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider">
          <tr>
            <th class="px-6 py-3 text-left">Judul</th>
            <th class="px-6 py-3 text-left hidden sm:table-cell">Pengarang</th>
            <th class="px-6 py-3 text-left hidden md:table-cell">Tahun</th>
            <th class="px-6 py-3 text-left">Stok</th>
            <th class="px-6 py-3 text-left">Sampul</th>
            <th class="px-6 py-3 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
          @forelse($buku as $b)
          <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 font-medium text-gray-900">
              <a href="{{ route('buku.show', $b->id) }}" class="hover:text-blue-600 transition underline decoration-dotted underline-offset-4">{{ $b->judul }}</a>
              <div class="sm:hidden text-xs text-gray-500 mt-1">{{ $b->pengarang }} ({{ $b->tahun }})</div>
            </td>
            <td class="px-6 py-4 hidden sm:table-cell">{{ $b->pengarang }}</td>
            <td class="px-6 py-4 hidden md:table-cell">{{ $b->tahun }}</td>
            <td class="px-6 py-4">
              <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full whitespace-nowrap">{{ $b->stok }} Tersedia</span>
            </td>
            <td class="px-6 py-4">
              <img src="{{ asset('storage/' . $b->sampul) }}"
                  class="w-12 h-16 sm:w-20 sm:h-28 rounded-lg border border-gray-200 object-cover shadow-sm">
            </td>
            <td class="px-6 py-4 text-center">
              <div class="flex flex-col sm:flex-row justify-center items-center gap-2">
                <a href="{{ route('buku.show', $b->id) }}" class="text-blue-600 hover:text-blue-700 font-medium text-xs sm:text-sm">Detail</a>
                <a href="{{ route('buku.edit', $b->id) }}" class="text-yellow-600 hover:text-yellow-700 font-medium text-xs sm:text-sm">Edit</a>
                <form action="{{ route('buku.destroy', $b->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-700 font-medium text-xs sm:text-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
          @empty
  <tr>
      <td colspan="6" class="px-4 py-6">
          <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3">Belum ada buku</div>
      </td>
  </tr>
  @endforelse
</tbody>
      </table>
  </div>
</div>
@endsection