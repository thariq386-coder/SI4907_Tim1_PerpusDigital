<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori'; // Nama tabel di database
    protected $primaryKey = 'id_kategori'; // Pastikan sesuai dengan primary key di database
    public $timestamps = false; // Nonaktifkan timestamps jika tidak ada created_at & updated_at

    protected $fillable = ['nama_kategori'];

    // Relasi ke Buku (satu kategori bisa memiliki banyak buku)
    public function buku()
    {
        return $this->hasMany(Buku::class, 'id_kategori', 'id_kategori');
    }
}
