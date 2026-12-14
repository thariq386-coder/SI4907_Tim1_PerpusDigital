<?php

namespace App\Http\Controllers;

use App\Models\FasilitasArea;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FasilitasAreaController extends Controller
{
    public function index(Request $request)
    {
        $data = FasilitasArea::query()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('kode', 'like', "%$v%")->orWhere('nama_area', 'like', "%$v%")))
            ->when($request->filled('nomor_lantai'), fn ($q) => $q->where('nomor_lantai', $request->nomor_lantai))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->boolean('stopkontak'), fn ($q) => $q->where('stopkontak', true))
            ->when($request->boolean('wifi'), fn ($q) => $q->where('wifi', true))
            ->orderBy('nomor_lantai')->orderBy('kode')
            ->paginate(15)->withQueryString();

        if (auth()->user()->role === 'admin') {
            return view('admin.fasilitas-area.index', [
                'data' => $data,
                'ringkasan' => FasilitasArea::ringkasanArea(),
            ]);
        }

        return view('member.fasilitas-area.index', [
            'data' => $data,
            'ringkasan' => FasilitasArea::ringkasanArea(),
        ]);
    }

    public function create()
    {
        return view('admin.fasilitas-area.create', [
            'daftarArea' => FasilitasArea::distinct()->orderBy('nama_area')->pluck('nama_area'),
        ]);
    }

    public function store(Request $request)
    {
        FasilitasArea::create($this->validated($request));
        return redirect()->route('admin.fasilitas-area.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(FasilitasArea $fasilitasArea)
    {
        return view('admin.fasilitas-area.edit', [
            'item'       => $fasilitasArea,
            'daftarArea' => FasilitasArea::distinct()->orderBy('nama_area')->pluck('nama_area'),
        ]);
    }

    public function update(Request $request, FasilitasArea $fasilitasArea)
    {
        $fasilitasArea->update($this->validated($request, $fasilitasArea));

        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'data' => $fasilitasArea
        ], 200);
    }

    public function destroy(FasilitasArea $fasilitasArea)
    {
        $fasilitasArea->delete();
        return redirect()->route('admin.fasilitas-area.index')->with('success', 'Data berhasil dihapus.');
    }

    private function validated(Request $request, ?FasilitasArea $item = null): array
    {
        $data = $request->validate([
            'kode'         => ['required', 'string', 'max:30', Rule::unique('fasilitas_area', 'kode')->ignore($item?->id)],
            'jenis'        => ['required', Rule::in(array_keys(FasilitasArea::JENIS))],
            'nama_area'    => 'required|string|max:100',
            'nomor_lantai' => 'required|integer|min:0|max:100',
            'status'       => ['required', Rule::in(array_keys(FasilitasArea::STATUS))],
        ]);

        $data['stopkontak'] = $request->boolean('stopkontak');
        $data['wifi']       = $request->boolean('wifi');

        return $data;
    }

    public function pinjam(FasilitasArea $fasilitas_area)
    {
        if ($fasilitas_area->status !== 'tersedia') {
            return back()->with('error', 'Fasilitas tidak tersedia.');
        }

        $fasilitas_area->update([
            'status' => 'terpakai'
        ]);

        return back()->with('success', 'Fasilitas berhasil dipinjam.');
    }

    public function selesai(FasilitasArea $fasilitas_area)
    {
        if ($fasilitas_area->status !== 'terpakai') {
            return back()->with('error', 'Fasilitas sedang tidak dipakai.');
        }

        $fasilitas_area->update([
            'status' => 'tersedia'
        ]);

        return back()->with('success', 'Fasilitas berhasil dikembalikan.');
    }
}