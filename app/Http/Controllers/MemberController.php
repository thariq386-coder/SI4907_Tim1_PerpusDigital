<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\User;

class MemberController extends Controller
{
    // 🧾 Menampilkan semua data member
    public function index()
    {
        $member = Member::all();
        $hakAkses = auth()->user();

        if ($hakAkses->role == 'koordinator') {
            return view('koordinator.member.index', compact('member'));
        } elseif ($hakAkses->role == 'admin') {
            return view('admin.member.index', compact('member'));
        }

        abort(403, 'Akses tidak diizinkan');
    }

    // 📝 Menampilkan form tambah member
    public function create()
    {
        $hakAkses = auth()->user();

        if ($hakAkses->role == 'koordinator') {
            return view('koordinator.member.create');
        } elseif ($hakAkses->role == 'admin') {
            return view('admin.member.create');
        }

        abort(403, 'Akses tidak diizinkan');
    }

    // 💾 Menyimpan data member baru
    public function store(Request $request)
    {
        // Validasi data yang dikirim dari form
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'user_id' => 'required|exists:users,id',
        ]);

        try {
            Member::create($request->all());

            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator') {
                return redirect()->route('member.create')->with('success', 'Member berhasil ditambahkan');
            } elseif ($hakAkses->role == 'admin') {
                return redirect()->route('member.create')->with('success', 'Member berhasil ditambahkan');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menambahkan member'])->withInput();
        }
    }

    // ✏️ Menampilkan form edit member
    public function edit($id)
    {
        try {
            $user = Member::where('user_id', $id)->first();

            $member = Member::findOrFail($id);
            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator') {
                return view('koordinator.member.edit', compact('member'));
            } elseif ($hakAkses->role == 'admin') {
                return view('admin.member.edit', compact('member'));
            } elseif ($hakAkses->role == 'member') {
                return view('member.profil.edit', compact('user'));
            }

            // $member = Member::where('user_id', $id)->first();
            // return view('member.profil.edit', compact('member'));
            
            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data member tidak ditemukan.');
        }
    }
    
    public function profil($id)
    {

            $member = Member::where('user_id', $id)->first();
            return view('member.profil.edit', compact('member'));
    }

    // 🔄 Memperbarui data member
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_tlp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        try {
            // Ambil data member berdasarkan id
            $member = Member::findOrFail($id);

            // Ambil data user yang terkait
            $user = User::where('id', $member->user_id)->first();

            // Update email di tabel users
            if ($user) {
                $user->update([
                    'email' => $request->email,
                ]);
            }

            // Update data di tabel members (termasuk email)
            $member->update([
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'no_tlp' => $request->no_tlp,
                'email' => $request->email,
            ]);

            // Pengecekan hak akses menggunakan if-else biasa
            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator') {
                return redirect()->route('member.index')->with('success', 'Data berhasil diperbarui');
            } elseif ($hakAkses->role == 'admin') {
                return redirect()->route('member.index')->with('success', 'Data berhasil diperbarui');
            } elseif ($hakAkses->role == 'member') {
                return redirect()->back()->with('success', 'Profil berhasil diperbarui');
            }

            // Kalau bukan koordinator/admin
            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal memperbarui data'])->withInput();
        }
    }

    // 🗑️ Menghapus data member
    public function destroy($id)
    {
        try {
            $member = Member::findOrFail($id);
            $member->delete();

            $hakAkses = auth()->user();

            if ($hakAkses->role == 'koordinator') {
                return redirect()->route('member.index')->with('success', 'Member berhasil dihapus');
            } elseif ($hakAkses->role == 'admin') {
                return redirect()->route('member.index')->with('success', 'Member berhasil dihapus');
            }

            abort(403, 'Akses tidak diizinkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus member.');
        }
    }
}
