<?php

namespace Database\Seeders;

use App\Models\FasilitasArea;
use Illuminate\Database\Seeder;

class FasilitasAreaSeeder extends Seeder
{
    public function run(): void
    {
        $area = [1 => 'Area Baca Umum', 2 => 'Area Baca Tenang', 3 => 'Area Diskusi'];

        foreach ($area as $lantai => $nama) {
            for ($i = 1; $i <= 10; $i++) {
                FasilitasArea::create([
                    'kode'         => sprintf('L%d-%02d', $lantai, $i),
                    'jenis'        => $i % 3 === 0 ? 'bilik_baca' : 'meja_baca',
                    'nama_area'    => $nama,
                    'nomor_lantai' => $lantai,
                    'stopkontak'   => $i % 2 === 0,
                    'wifi'         => true,
                    'status'       => $i % 5 === 0 ? 'perawatan' : ($i % 4 === 0 ? 'terpakai' : 'tersedia'),
                ]);
            }
        }
    }
}