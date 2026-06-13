<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      Schema::create('transaksis', function (Blueprint $table) {
        $table->id('id'); 
        $table->foreignId('id_buku')->constrained('bukus')
          ->onDelete('cascade');
        $table->foreignId('id_anggota')->constrained('anggotas')
          ->onDelete('cascade');
        $table->date('tgl_pinjam');
        $table->date('tgl_kembali')->nullable(); // null jika belum dikembalikan
        $table->enum('status', ['peminjaman', 'pengembalian'])
          ->default('peminjaman');
        $table->timestamps();
      });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
