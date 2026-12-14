@extends('layouts.app-koordinator')
@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-4">Edit Meja / Bilik Baca</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.fasilitas-area.update', $item) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Meja/Bilik</label>
                        <input type="text" name="kode" class="form-control" value="{{ old('kode', $item->kode) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select" required>
                            @foreach (\App\Models\FasilitasArea::JENIS as $k => $v)
                                <option value="{{ $k }}" @selected(old('jenis', $item->jenis) == $k)>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Area</label>
                        <input type="text" name="nama_area" list="daftar-area" class="form-control" value="{{ old('nama_area', $item->nama_area) }}" required>
                        <datalist id="daftar-area">
                            @foreach ($daftarArea as $a)<option value="{{ $a }}">@endforeach
                        </datalist>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Lantai</label>
                        <input type="number" name="nomor_lantai" min="0" class="form-control" value="{{ old('nomor_lantai', $item->nomor_lantai) }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label d-block">Fasilitas</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="stopkontak" value="1" id="stopkontak" @checked(old('stopkontak', $item->stopkontak))>
                            <label class="form-check-label" for="stopkontak">Stopkontak</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="wifi" value="1" id="wifi" @checked(old('wifi', $item->wifi))>
                            <label class="form-check-label" for="wifi">WiFi</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach (\App\Models\FasilitasArea::STATUS as $k => $v)
                                <option value="{{ $k }}" @selected(old('status', $item->status) == $k)>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Perbarui</button>
                    <a href="{{ route('admin.fasilitas-area.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection