public function checkout($id)
{
try {
$peminjaman = Peminjaman::findOrFail($id);

// Set tanggal kembali ke hari ini
$tglKembali = Carbon::now();
$peminjaman->tgl_kembali = $tglKembali;
$peminjaman->save();

// Tambahkan stok buku kembali setelah dikembalikan
$buku = Buku::findOrFail($peminjaman->id_buku);
$buku->increment('stok'); // tambah stok 1

// Hitung selisih hari
$tglPinjam = Carbon::parse($peminjaman->tgl_pinjam);
$selisihHari = $tglKembali->diffInDays($tglPinjam);

// Cek jika terlambat lebih dari 3 hari
if ($selisihHari > 3) {
$hariTerlambat = $selisihHari - 3; // hanya hitung hari setelah 3 hari
$besarDendaPerHari = 1000;
$totalDenda = $hariTerlambat * $besarDendaPerHari;

// Simpan ke tabel denda
Denda::create([
'id_pinjam' => $peminjaman->id_pinjam,
'jenis_denda' => 'Terlambat',
'besar_denda' => $totalDenda,
]);
}

return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dikembalikan');
} catch (\Exception $e) {
return back()->withErrors(['error' => 'Gagal checkout: ' . $e->getMessage()]);
}
}


//
<a href="" class="btn btn-success btn-sm me-1">
    <i class="bi bi-cash"></i> Bayar
</a>