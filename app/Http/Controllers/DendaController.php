<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Denda;
use App\Models\Member;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DendaController extends Controller
{

    public function index()
    {
        $user = auth()->user();

        // Ambil semua data denda dan relasi peminjaman
        $denda = Denda::with(['peminjaman.member'])->get();

        foreach ($denda as $item) {
            $item->selisih_hari = null; // default value
            if (
                $item->jenis_denda === 'Terlambat' &&
                $item->peminjaman &&
                $item->peminjaman->tgl_pinjam &&
                $item->peminjaman->tgl_kembali
            ) {
                $tglPinjam = Carbon::parse($item->peminjaman->tgl_pinjam);
                $tglKembali = Carbon::parse($item->peminjaman->tgl_kembali);
                $totalHari = $tglKembali->diffInDays($tglPinjam);
                $item->selisih_hari = max(0, $totalHari - 3); // Denda dihitung dari hari ke-4
            }
        }
        
        

        // Kembalikan ke view sesuai role
        if ($user->role == 'koordinator') {
            return view('koordinator.denda.index', compact('denda'));
        } elseif ($user->role == 'admin') {
            return view('admin.denda.index', compact('denda'));
        } elseif ($user->role == 'member') {
            $member = Member::where('user_id', $user->id)->first();
            
            $denda = $denda->filter(function ($item) use ($member) {
                return $item->peminjaman && $item->peminjaman->id_member == $member->id_member;
            });
            
            return view('member.denda.index', compact('denda'));
        } 
    }




    public function create()
    {
        $peminjaman = Peminjaman::all();
        // $peminjaman = Peminjaman::whereNotIn('id_pinjam', Denda::pluck('id_pinjam'))
        // ->whereNotNull('tgl_kembali')
        // ->with(['member', 'buku']) // eager loading biar efisien
        // ->get();
        return view('koordinator.denda.create', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pinjam' => 'required|exists:peminjaman,id_pinjam',
            'jenis_denda' => 'required|string',
            'besar_denda' => 'required|numeric',
        ]);

        try {
            // Ambil data peminjaman yang terkait
            $peminjaman = Peminjaman::findOrFail($request->id_pinjam);

            // Jika jenis denda adalah "Buku Hilang", maka kurangi stok buku
            if ($request->jenis_denda === 'Buku Hilang') {
                $buku = Buku::findOrFail($peminjaman->id_buku);

                // Pastikan stok tidak negatif
                if ($buku->stok > 0) {
                    $buku->decrement('stok'); // kurangi stok 1
                }
            }

            // Simpan data denda
            Denda::create($request->all());

            return redirect()->route('denda.create')->with('success', 'Data denda berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menambahkan data: ' . $e->getMessage()]);
        }
    }


    public function edit($id)
    {
        $denda = Denda::findOrFail($id);
        $peminjaman = Peminjaman::all();
        $hakAkses = auth()->user(); // Ambil data user yang sedang login

        // Tampilkan view berdasarkan role user
        if ($hakAkses->role == 'koordinator') {
            return view('koordinator.denda.edit', compact('denda', 'peminjaman'));
        } elseif ($hakAkses->role == 'admin') {
            return view('admin.denda.edit', compact('denda', 'peminjaman'));
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_denda' => 'required|string',
            'besar_denda' => 'required|numeric',
        ]);

        $denda = Denda::findOrFail($id);
        $denda->update($request->all());

        return redirect()->route('denda.index')->with('success', 'Data denda berhasil diperbarui');
    }

    public function destroy($id)
    {
        try {
            $denda = Denda::findOrFail($id);
            $denda->delete();
            return redirect()->route('denda.index')->with('success', 'Data denda berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data denda');
        }
    }

    public function bayar($id)
    {
        try {

            $denda = Denda::findOrFail($id);

            $jenis_denda = $denda->jenis_denda;
            $status = $jenis_denda . ' (Lunas)';
            $denda->jenis_denda = $status;
            $denda->save();
            return back()->with('success', 'Denda sudah dibayar');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Membayar Denda');
        }
    }
}
