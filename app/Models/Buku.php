<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku'; // Nama tabel
    protected $primaryKey = 'id_buku'; // Primary key tabel
    public $timestamps = false; // Nonaktifkan timestamps (jika tidak ada created_at & updated_at)

    protected $fillable = [ //Array
        'judul',
        'penulis',
        'penerbit',
        'stok',
        'cover',
        'id_kategori',
        'sinopsis'
    ];

    // Relasi ke tabel kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_buku', 'id _buku');
    }
    
}
