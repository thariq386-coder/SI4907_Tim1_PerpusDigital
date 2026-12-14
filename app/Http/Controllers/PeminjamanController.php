<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Denda;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Membuat query awal untuk peminjaman
            $query = Peminjaman::with('buku', 'member');

            // Filter Bulan
            if ($request->filled('bulan')) {
                $query->whereMonth('tgl_pinjam', $request->bulan);
            }

            // Filter Tahun
            if ($request->filled('tahun')) {
                $query->whereYear('tgl_pinjam', $request->tahun);
            }

            // Filter Status
            if ($request->filled('status')) {
                if ($request->status == 'belum_checkout') {
                    $query->whereNull('tgl_kembali');
                } elseif ($request->status == 'sudah_checkout') {
                    $query->whereNotNull('tgl_kembali');
                }
            }

            $peminjaman = $query->get();

            // Mengembalikan view dengan data peminjaman
            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator') {
                return view('koordinator.peminjaman.index', compact('peminjaman'));
            } elseif ($hakAkses->role == 'admin') {
                return view('admin.peminjaman.index', compact('peminjaman'));
            }
        } catch (\Exception $e) {
            // Menangani error dan memberikan pesan error kepada pengguna
            return redirect()->route('peminjaman.index')->with('error', 'Terjadi kesalahan saat memproses data: ' . $e->getMessage());
        }
    }



    public function create()
    {
        $buku = Buku::all();
        $member = Member::all();
        $hakAkses = auth()->user();

        if ($hakAkses->role == 'koordinator') {
            return view('koordinator.peminjaman.create', compact('buku', 'member'));
        } elseif ($hakAkses->role == 'admin') {
            return view('admin.peminjaman.create', compact('buku', 'member'));
        }

        abort(403, 'Akses tidak diizinkan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => 'required|exists:buku,id_buku',
            'id_member' => 'required|exists:member,id_member',
            'tgl_pinjam' => 'required|date',
            // 'tgl_kembali' => 'required|date',
        ]);

        try {
            // Ambil data buku berdasarkan ID
            $buku = Buku::findOrFail($request->id_buku);

            // Cek apakah stok buku masih tersedia
            if ($buku->stok <= 0) {
                return back()->withErrors(['stok' => 'Stok buku habis, tidak bisa dipinjam.'])->withInput();
            }

            // Simpan data peminjaman
            Peminjaman::create($request->only(['id_buku', 'id_member', 'tgl_pinjam', 'tgl_kembali']));

            // Kurangi stok buku sebanyak 1
            $buku->decrement('stok');

            // Cek role dan arahkan ke route yang sesuai
            $hakAkses = auth()->user();
            if ($hakAkses->role == 'koordinator') {
                return redirect()->route('peminjaman.create')->with('success', 'Peminjaman berhasil ditambahkan');
            } elseif ($hakAkses->role == 'admin') {
                return redirect()->route('peminjaman.create')->with('success', 'Peminjaman berhasil ditambahkan');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()])->withInput();
        }
    }


    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $buku = Buku::all();
        $member = Member::all();
        $hakAkses = auth()->user();

        if ($hakAkses->role == 'koordinator') {
            return view('koordinator.peminjaman.edit', compact('peminjaman', 'buku', 'member'));
        } elseif ($hakAkses->role == 'admin') {
            return view('admin.peminjaman.edit', compact('peminjaman', 'buku', 'member'));
        }

        abort(403, 'Akses tidak diizinkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_buku' => 'required|exists:buku,id_buku',
            'id_member' => 'required|exists:member,id_member',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'nullable|date', // sekarang boleh kosong
        ]);

        try {
            $peminjaman = Peminjaman::findOrFail($id);
            $peminjaman->update($request->only(['id_buku', 'id_member', 'tgl_pinjam', 'tgl_kembali']));

            $hakAkses = auth()->user();
            if (in_array($hakAkses->role, ['koordinator', 'admin'])) {
                return redirect()->route('peminjaman.index')->with('success', 'Data berhasil diperbarui');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal memperbarui data: ' . $e->getMessage()])->withInput();
        }
    }


    public function destroy($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            // Jika buku belum dikembalikan, tambahkan stok kembali
            if (is_null($peminjaman->tgl_kembali)) {
                $buku = Buku::findOrFail($peminjaman->id_buku);
                $buku->increment('stok'); // tambah stok 1
            }

            // Hapus data peminjaman
            $peminjaman->delete();

            return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus data: ' . $e->getMessage()]);
        }
    }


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




    public function exportPdf(Request $request)
    {
        try {
            $query = Peminjaman::with(['buku', 'member']);

            // Filter jika ada bulan/tahun/status
            if ($request->filled('bulan')) {
                $query->whereMonth('tgl_pinjam', $request->bulan);
            }

            // Filter Tahun
            if ($request->filled('tahun')) {
                $query->whereYear('tgl_pinjam', $request->tahun);
            }

            // Filter Status
            if ($request->filled('status')) {
                if ($request->status == 'belum_checkout') {
                    $query->whereNull('tgl_kembali');
                } elseif ($request->status == 'sudah_checkout') {
                    $query->whereNotNull('tgl_kembali');
                }
            }

            $peminjaman = $query->get();

            $pdf = Pdf::loadView('koordinator.peminjaman.pdf', compact('peminjaman'));
            return $pdf->download('laporan_peminjaman.pdf');
        } catch (\Exception $e) {
            return redirect()->route('peminjaman.index')->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }
}
