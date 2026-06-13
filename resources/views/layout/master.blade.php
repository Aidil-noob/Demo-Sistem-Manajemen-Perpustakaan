<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sistem Manajemen Perpustakaan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body class="bg-gray-100 font-sans leading-normal tracking-normal text-gray-800">
    <div class="flex flex-col md:flex-row min-h-screen">
      <!-- Sidebar -->
      <aside class="bg-blue-800 text-white w-full md:w-64 flex-shrink-0">
        <div class="p-6">
          <h1 class="text-2xl font-bold uppercase">Perpustakaan</h1>
        </div>
        <nav class="mt-4">
          <a href="{{ route('buku.index') }}" class="block py-3 px-6 hover:bg-blue-700 transition duration-200 {{ request()->routeIs('buku.*') ? 'bg-blue-900' : '' }}">
            Manajemen Buku
          </a>
          <a href="{{ route('anggota.index') }}" class="block py-3 px-6 hover:bg-blue-700 transition duration-200 {{ request()->routeIs('anggota.*') ? 'bg-blue-900' : '' }}">
            Manajemen Anggota
          </a>
          <a href="{{ route('transaksi.index') }}" class="block py-3 px-6 hover:bg-blue-700 transition duration-200 {{ request()->routeIs('transaksi.*') ? 'bg-blue-900' : '' }}">
            Manajemen Peminjaman
          </a>
        </nav>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 p-6 md:p-10">
        @yield('content')
      </main>
    </div>
  </body>
</html>