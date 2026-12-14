<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_pinjam');
            $table->unsignedBigInteger('id_buku');
            $table->unsignedBigInteger('id_member');
            $table->date('tgl_pinjam');
            $table->date('tgl_kembali')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('id_buku')->references('id_buku')->on('buku')->onDelete('cascade');
            $table->foreign('id_member')->references('id_member')->on('member')->onDelete('cascade');
        });
    }

    public function down() {
        Schema::dropIfExists('peminjaman');
    }
};
