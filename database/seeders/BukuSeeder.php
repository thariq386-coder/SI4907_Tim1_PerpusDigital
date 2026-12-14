<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder {
    public function run() {
        DB::table('buku')->insert([
            [
                'id_kategori' => 1,
                'judul' => 'Belajar Laravel untuk Pemula',
                'penulis' => 'John Doe',
                'penerbit' => 'Tech Press',
                'stok' => 10,
                'cover' => 'laravel.jpg',
                'sinopsis' => 'Buku ini membahas dasar-dasar Laravel.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_kategori' => 2,
                'judul' => 'Mengenal Database MySQL',
                'penulis' => 'Jane Smith',
                'penerbit' => 'Database Inc.',
                'stok' => 5,
                'cover' => 'mysql.jpg',
                'sinopsis' => 'Buku ini menjelaskan konsep database MySQL.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
