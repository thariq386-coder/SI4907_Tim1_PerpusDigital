<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $kategori = [
            ['nama_kategori' => 'Fiksi'],
            ['nama_kategori' => 'Non-Fiksi'],
            ['nama_kategori' => 'Komik'],
            ['nama_kategori' => 'Teknologi'],
            ['nama_kategori' => 'Pendidikan']
        ];

        DB::table('kategori')->insert($kategori);
    }
}
