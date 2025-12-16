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
            $table->id();
            $table->String('tanggal_transaksi');
            $table->Integer('jumlah');
            $table->Integer('total_harga');

            $table->unsignedBiginteger('id_produk');          
            $table->foreign('id_produk')->references('id')->on('produks')->oneDelete('cascade');
            $table->unsignedBiginteger('id_pembeli');
            $table->foreign('id_pembeli')->references('id')->on('pembelis')->oneDelete('cascade');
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
