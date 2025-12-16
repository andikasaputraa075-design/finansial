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
        Schema::create('tb_supliers', function (Blueprint $table) {
            $table->id();
            $table->string('kd_suplier');
            $table->string('nama_suplier');
            $table->string('no_telepon');
            $table->string('nama_obat');
            $table->integer('jumlah');
            $table->string('alamat_suplier');
            $table->unsignedBigInteger('datatb_obat');
            $table->foreign('datatb_obat')->references('id')->on('tb_obats')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_supliers');
    }
};
