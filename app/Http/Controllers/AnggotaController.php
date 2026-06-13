<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnggotaController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $anggota = Anggota::latest()->get();

    return view("anggota.index", compact("anggota"));
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    return view("anggota.create");
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $request->validate([
    'nama' => 'required|string|max:255',
    'email' => 'required|string|email|max:255|unique:anggotas,email',
    'telepon' => 'required|string|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|max:15',
    'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    $lokasi_foto = $request->file('foto')->store('foto', 'public');

    Anggota::create([
      'nama' => $request->nama,
      'email' => $request->email,
      'telepon' => $request->telepon,
      'foto' => $lokasi_foto,
    ]);

    return redirect()
      ->route('anggota.index')
      ->with('success', 'Anggota berhasil ditambahkan');
  }

  /**
   * Display the specified resource.
   */
  public function show(Anggota $anggota)
  {
    return view("anggota.show", compact('anggota'));
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Anggota $anggota)
  {
    return view("anggota.edit", compact("anggota"));
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Anggota $anggota)
  {
    $request->validate([
      "nama" => "required|string|max:255",
      "email" => "required|string|email|max:255|unique:anggotas,email," . $anggota->id,
      "telepon" => "required|string|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|max:15",
      "foto" => "nullable|image|mimes:jpeg,png,jpg,webp|max:2048",
    ]);

    if ($request->hasFile("foto")) {
      // Hapus foto lama jika ada
      if ($anggota->foto) {
        Storage::disk("public")->delete($anggota->foto);
      }

      $lokasi_foto = $request->file("foto")->store("foto", "public");

      $anggota->update([
        "nama" => $request->nama,
        "email" => $request->email,
        "telepon" => $request->telepon,
        "foto" => $lokasi_foto,
      ]);
    } else {
      $anggota->update([
        "nama" => $request->nama,
        "email" => $request->email,
        "telepon" => $request->telepon,
      ]);
    }

    return redirect()
      ->route("anggota.index")
      ->with("success", "Data anggota berhasil diperbarui");
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Anggota $anggota)
  {
    if ($anggota->foto) {
      Storage::disk("public")->delete($anggota->foto);
    }

    $anggota->delete();

    return redirect()
      ->route("anggota.index")
      ->with("success", "Anggota berhasil dihapus");
  }
}
