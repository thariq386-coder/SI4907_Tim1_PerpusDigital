<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FasilitasAreaResource;
use App\Models\FasilitasArea;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FasilitasAreaController extends Controller
{
    public function index(Request $request)
    {
        $data = FasilitasArea::query()
            ->when($request->nomor_lantai, fn ($q, $v) => $q->where('nomor_lantai', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->boolean('stopkontak'), fn ($q) => $q->where('stopkontak', true))
            ->when($request->boolean('wifi'), fn ($q) => $q->where('wifi', true))
            ->orderBy('nomor_lantai')->orderBy('kode')
            ->paginate(15)->withQueryString();

        return FasilitasAreaResource::collection($data);
    }

    public function ketersediaan()
    {
        return response()->json(['data' => FasilitasArea::ringkasanArea()]);
    }

    public function store(Request $request)
    {
        $item = FasilitasArea::create($this->validated($request));
        return (new FasilitasAreaResource($item))->response()->setStatusCode(201);
    }

    public function show(FasilitasArea $fasilitasArea)
    {
        return new FasilitasAreaResource($fasilitasArea);
    }

    public function update(Request $request, FasilitasArea $fasilitasArea)
    {
        $fasilitasArea->update($this->validated($request, $fasilitasArea));
        return new FasilitasAreaResource($fasilitasArea);
    }

    public function destroy(FasilitasArea $fasilitasArea)
    {
        $fasilitasArea->delete();
        return response()->noContent();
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
}