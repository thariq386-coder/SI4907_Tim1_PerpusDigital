<?php

namespace App\Http\Controllers;

// Import class yang dibutuhkan
use Illuminate\Http\Request; // Digunakan untuk menangani input request
use App\Models\Buku;         // Model Buku
use App\Models\Kategori;     // Model Kategori
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // Untuk menyimpan file cover

// CLASS CONTROLLER
class BukuController extends Controller
{
    // METHOD UNTUK MENAMPILKAN SEMUA DATA BUKU
    public function index()
    {
        $buku = Buku::all(); // Objek: Mengambil semua data buku dari database
        $hakAkses = auth()->user(); // Objek: Mengambil data user yang sedang login

        // Menampilkan view berdasarkan role user
        if ($hakAkses->role == 'koordinator') {
            return view('koordinator.buku.index', compact('buku'));
        } elseif ($hakAkses->role == 'admin') {
            return view('admin.buku.index', compact('buku'));
        } elseif ($hakAkses->role == 'member') {
            return view('member.buku.index', compact('buku'));
        }

        // Jika role tidak dikenali
        abort(403, 'Akses tidak diizinkan');
    }

    // METHOD UNTUK MENAMPILKAN FORM TAMBAH BUKU
    public function create()
    {
        $kategori = Kategori::all(); // Objek: Ambil semua data kategori
        $hakAkses = auth()->user(); // Objek: Data user yang login

        // Tampilkan form berdasarkan role
        if ($hakAkses->role == 'koordinator') {
            return view('koordinator.buku.create', compact('kategori'));
        } elseif ($hakAkses->role == 'admin') {
            return view('admin.buku.create', compact('kategori'));
        }

        abort(403, 'Akses tidak diizinkan');
    }

    // METHOD UNTUK MENYIMPAN DATA BUKU BARU KE DATABASE
    public function store(Request $request)
    {
        // VALIDASI INPUT
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sinopsis' => 'required|string',
        ]);

        try {
            $data = $request->all(); // Objek Request: Ambil semua input

            // Jika ada file cover yang diupload
            if ($request->hasFile('cover')) {
                // Simpan ke folder storage/app/public/cover
                $data['cover'] = $request->file('cover')->store('cover', 'public');
            }

            // Simpan data ke database
            Buku::create($data);

            $hakAkses = auth()->user(); // Cek siapa yang login

            // Redirect sesuai role
            if ($hakAkses->role == 'koordinator' || $hakAkses->role == 'admin') {
                return redirect()->route('buku.create')->with('success', 'Buku berhasil ditambahkan');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan buku.'])->withInput();
        }
    }

    // METHOD UNTUK MENAMPILKAN FORM EDIT
    public function edit($id)
    {
        try {
            $buku = Buku::findOrFail($id); // Cari buku berdasarkan ID (objek Buku)
            $kategori = Kategori::all();   // Ambil semua kategori
            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator') {
                return view('koordinator.buku.edit', compact('buku', 'kategori'));
            } elseif ($hakAkses->role == 'admin') {
                return view('admin.buku.edit', compact('buku', 'kategori'));
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data buku tidak ditemukan.');
        }
    }

    // METHOD UNTUK MENGUPDATE DATA BUKU
    public function update(Request $request, $id)
    {
        // VALIDASI INPUT
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sinopsis' => 'required|string',
        ]);

        try {
            $buku = Buku::findOrFail($id); // Ambil buku berdasarkan id
            $data = $request->except('cover'); // Ambil data kecuali cover

            // Jika ada file cover baru
            if ($request->hasFile('cover')) {
                // Hapus cover lama jika ada
                if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                    Storage::disk('public')->delete($buku->cover);
                }

                // Simpan cover baru
                $data['cover'] = $request->file('cover')->store('cover', 'public');
            }

            // Update data buku di database
            $buku->update($data);

            $hakAkses = auth()->user();

            // Redirect sesuai role
            if ($hakAkses->role == 'koordinator' || $hakAkses->role == 'admin') {
                return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal memperbarui buku.'])->withInput();
        }
    }

    // METHOD UNTUK MENGHAPUS DATA BUKU
    public function destroy($id)
    {
        try {
            $buku = Buku::findOrFail($id); // Ambil buku

            // Hapus file cover jika ada
            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }

            // Hapus buku dari database
            $buku->delete();

            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator' || $hakAkses->role == 'admin') {
                return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus buku.');
        }
    }
}

// Class: BukuController

// Method: index, create, store, edit, update, destroy

// Objek: $request, $buku, $kategori, $hakAkses, auth()->user(), Storage, Buku::findOrFail(), dll.

// Validasi: $request->validate([...]) di method store dan update