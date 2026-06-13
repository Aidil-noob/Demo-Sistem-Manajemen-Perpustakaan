<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksi = Transaksi::with(['buku', 'anggota'])->latest()
          ->get();
        return view('transaksi.index', compact('transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $buku = Buku::where('stok', '>', 0)->get();
        $anggota = Anggota::all();
        return view('transaksi.create', compact('buku', 'anggota'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => 'required|exists:bukus,id',
            'id_anggota' => 'required|exists:anggotas,id',
            'tgl_pinjam' => 'required|date',
        ]);

        $buku = Buku::find($request->id_buku);

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        Transaksi::create([
            'id_buku' => $request->id_buku,
            'id_anggota' => $request->id_anggota,
            'tgl_pinjam' => $request->tgl_pinjam,
            'status' => 'peminjaman'
        ]);

        $buku->decrement('stok');

        return redirect()
          ->route('transaksi.index')
          ->with('success', 'Peminjaman berhasil dicatat!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status == 'pengembalian') {
            return back()
              ->with('error', 'Buku ini sudah dikembalikan.');
        }

        $transaksi->update([
            'tgl_kembali' => now(),
            'status' => 'pengembalian'
        ]);

        $transaksi->buku->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan!');
    }
}
