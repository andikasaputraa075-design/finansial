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
        Schema::create('tb_obats', function (Blueprint $table) {
            $table->id();
            $table->string('kd_obat');
            $table->string('nama_obat');
            $table->string('jenis_obat');
            $table->string('bentuk_obat');
            $table->string('harga');
            $table->integer('kd_suplier');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_obats');
    }
};
