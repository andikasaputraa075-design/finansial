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
        Schema::create('tb_transaksis', function (Blueprint $table) {
            $table->id();

            $table->integer('id_transaksi');
            $table->date('tanggal_transaksi');
            $table->string('jumlah_beli');
            $table->string('total_bayar');

            // Foreign key ke tb_customers
            $table->unsignedBigInteger('datatb_transaksi');
            $table->foreign('datatb_transaksi')
                ->references('id')->on('tb_customers')
                ->onDelete('cascade');

            // Foreign key ke tb_petugass
            $table->unsignedBigInteger('datatb_petugas');
            $table->foreign('datatb_petugas')
                ->references('id')->on('tb_petugass')
                ->onDelete('cascade');

            // Foreign key ke tb_obats
            $table->unsignedBigInteger('datatb_obat');
            $table->foreign('datatb_obat')
                ->references('id')->on('tb_obats')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_transaksis');
    }
};
