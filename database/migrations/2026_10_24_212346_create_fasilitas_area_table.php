<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fasilitas_area', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->enum('jenis', ['meja_baca', 'bilik_baca'])->default('meja_baca');
            $t->string('nama_area');
            $t->unsignedTinyInteger('nomor_lantai');
            $t->boolean('stopkontak')->default(false);
            $t->boolean('wifi')->default(false);
            $t->enum('status', ['tersedia', 'terpakai', 'perawatan'])->default('tersedia');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas_area');
    }
};