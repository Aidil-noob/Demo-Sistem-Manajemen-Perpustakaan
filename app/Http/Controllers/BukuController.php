<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $buku = Buku::latest()->get();

    return view("buku.index", compact("buku"));
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    return view("buku.create");
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $request->validate([
      "judul" => "required",
      "pengarang" => "required",
      "tahun" => "required|numeric|digits:4|between:1900," . date("Y"),
      "stok" => "required|numeric",
      "sampul" => "required|image|mimes:png,jpg,jpeg,webp",
    ]);

    $lokasi_sampul = $request->file("sampul")->store("sampul", "public");

    Buku::create([
      "judul" => $request->judul,
      "pengarang" => $request->pengarang,
      "tahun" => $request->tahun,
      "stok" => $request->stok,
      "sampul" => $lokasi_sampul,
    ]);

    return redirect()
      ->route("buku.index")
      ->with("success", "Buku berhasil ditambahkan");
  }

  /**
   * Display the specified resource.
   */
  public function show(Buku $buku)
  {
    return view("buku.show", compact("buku"));
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Buku $buku)
  {
    return view("buku.edit", compact("buku"));
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Buku $buku)
  {
    $request->validate([
      "judul" => "required",
      "pengarang" => "required",
      "tahun" => "required|numeric|digits:4|between:1900," . date("Y"),
      "stok" => "required|numeric",
      "sampul" => "nullable|image|mimes:png,jpg,jpeg,webp",
    ]);

    if ($request->hasFile("sampul")) {
      if ($buku->sampul) {
        Storage::disk("public")->delete($buku->sampul);
      }

      $lokasi_foto = $request->file("sampul")->store("sampul", "public");

      $buku->update([
        "judul" => $request->judul,
        "pengarang" => $request->pengarang,
        "tahun" => $request->tahun,
        "stok" => $request->stok,
        "sampul" => $lokasi_foto,
      ]);
    } else {
      $buku->update([
        "judul" => $request->judul,
        "pengarang" => $request->pengarang,
        "tahun" => $request->tahun,
        "stok" => $request->stok,
      ]);
    }

    return redirect()
      ->route("buku.index")
      ->with("success", "Buku berhasil diperbarui");
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Buku $buku)
  {
    Storage::disk("public")->delete($buku->sampul);

    $buku->delete();

    return redirect()
      ->route("buku.index")
      ->with("success", "Buku berhasil dihapus");
  }
}
