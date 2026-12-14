<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasilitasArea extends Model
{
    protected $table = 'fasilitas_area';

    protected $fillable = ['kode', 'jenis', 'nama_area', 'nomor_lantai', 'stopkontak', 'wifi', 'status'];

    protected $casts = [
        'stopkontak'   => 'boolean',
        'wifi'         => 'boolean',
        'nomor_lantai' => 'integer',
    ];

    public const JENIS  = ['meja_baca' => 'Meja Baca', 'bilik_baca' => 'Bilik Baca'];
    public const STATUS = ['tersedia' => 'Tersedia', 'terpakai' => 'Terpakai', 'perawatan' => 'Perawatan'];

    /** Ringkasan ketersediaan per area: total dan jumlah yang tersedia. */
    public static function ringkasanArea()
    {
        return static::selectRaw("nama_area, nomor_lantai, COUNT(*) as total, SUM(CASE WHEN status = 'tersedia' THEN 1 ELSE 0 END) as tersedia")
            ->groupBy('nama_area', 'nomor_lantai')
            ->orderBy('nomor_lantai')
            ->get();
    }
}