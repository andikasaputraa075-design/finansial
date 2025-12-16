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
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->String('jumlah');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_pembeli');

            $table->unsignedBiginteger('id_anggota');          
            $table->foreign('id_anggota')->references('id')->on('anggotas')->oneDelete('cascade');
            $table->unsignedBiginteger('id_petugas');
            $table->foreign('id_petugas')->references('id')->on('petugass')->oneDelete('cascade');
            $table->unsignedBiginteger('id_buku');
            $table->foreign('id_buku')->references('id')->on('bukus')->oneDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
