<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('buku', function (Blueprint $table) {
            $table->id('id_buku');
            $table->unsignedBigInteger('id_kategori')->nullable();
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit');
            $table->integer('stok');
            $table->string('cover')->nullable();
            $table->text('sinopsis')->nullable();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('buku');
    }
};
