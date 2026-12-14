<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all(); // Ambil semua kategori
        $hakAkses = auth()->user(); // Ambil data user login

        // Tampilkan halaman berdasarkan role
        if ($hakAkses->role == 'koordinator') {
            return view('koordinator.kategori.index', compact('kategori'));
        } elseif ($hakAkses->role == 'admin') {
            return view('admin.kategori.index', compact('kategori'));
        }

        // Jika role tidak dikenali
        abort(403, 'Akses tidak diizinkan');
    }


    public function create()
    {
        $hakAkses = auth()->user(); // Ambil data user login

        if ($hakAkses->role == 'koordinator') {
            return view('koordinator.kategori.create');
        } elseif ($hakAkses->role == 'admin') {
            return view('admin.kategori.create');
        }

        abort(403, 'Akses tidak diizinkan');
    }


    public function store(Request $request)
    {
        // Validasi nama kategori unik dan tidak kosong
        $request->validate([
            'nama_kategori' => 'required|unique:kategori,nama_kategori',
        ]);

        try {
            // Simpan data
            Kategori::create($request->all());

            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator') {
                return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan');
            } elseif ($hakAkses->role == 'admin') {
                return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            // Tangani jika terjadi error
            return back()->withErrors(['error' => 'Gagal menambahkan kategori'])->withInput();
        }
    }


    public function edit($id)
    {
        try {
            $kategori = Kategori::findOrFail($id); // Ambil data kategori berdasarkan ID
            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator') {
                return view('koordinator.kategori.edit', compact('kategori'));
            } elseif ($hakAkses->role == 'admin') {
                return view('admin.kategori.edit', compact('kategori'));
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }
    }



    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id); // Ambil kategori berdasarkan ID

        $request->validate([
            'nama_kategori' => 'required|unique:kategori,nama_kategori,' . $kategori->id_kategori . ',id_kategori',
        ]);

        try {
            $kategori->update(['nama_kategori' => $request->nama_kategori]);

            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator' || $hakAkses->role == 'admin') {
                return redirect()->route('kategori.index')->with('success', 'Data berhasil diperbarui');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal memperbarui kategori'])->withInput();
        }
    }



    public function destroy($id)
    {
        try {
            $kategori = Kategori::findOrFail($id); // Cek apakah data ada
            $kategori->delete(); // Hapus data

            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator') {
                return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus');
            } elseif ($hakAkses->role == 'admin') {
                return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus kategori.');
        }
    }
}
