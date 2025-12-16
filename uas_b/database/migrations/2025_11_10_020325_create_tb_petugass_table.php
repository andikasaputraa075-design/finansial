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
       Schema::create('tb_petugass', function (Blueprint $table) {
    $table->id();
    $table->string('kd_petugas');
    $table->string('nama_petugas');
    $table->string('no_telepon');
    $table->string('jenis_kelamin');
    $table->string('alamat');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_petugas');
    }
};
