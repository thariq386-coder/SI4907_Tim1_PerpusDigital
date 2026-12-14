@extends('layouts.app-koordinator')

@section('content')
    <div class="container mt-4">
        <!-- Notifikasi Success -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Notifikasi Error -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Denda</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('denda.store') }}" method="POST">
                    @csrf

                    {{-- ID Peminjaman --}}
                    <div class="mb-3">
                        <label for="id_pinjam" class="form-label">Peminjaman</label>
                        <select id="id_pinjam" class="form-select" name="id_pinjam" required>
                            <option value="">-- Pilih Peminjaman --</option>
                            @foreach ($peminjaman as $item)
                                @if ($item->tgl_kembali !== null)
                                    <option value="{{ $item->id_pinjam }}">{{ $item->member->nama ?? 'Tanpa Nama' }} |
                                        {{ $item->buku->judul }} | Tgl Pinjam: {{ $item->tgl_pinjam }} | Tgl Kembali: {{$item->tgl_kembali}}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    {{-- Jenis Denda --}}
                    <div class="mb-3">
                        <label for="jenis_denda" class="form-label">Jenis Denda</label>
                        <select class="form-select" id="jenis_denda" name="jenis_denda" required>
                            <option value="">-- Pilih Jenis Denda --</option>
                            <option value="Buku Rusak">Buku Rusak</option>
                            <option value="Buku Hilang">Buku Hilang</option>
                        </select>
                    </div>


                    {{-- Besar Denda --}}
                    <div class="mb-3">
                        <label for="besar_denda" class="form-label">Besar Denda (Rp)</label>
                        <small class="text-muted d-block mb-1">
                            Denda berlaku untuk setiap buku hilang atau rusak.
                        </small>
                        <input type="number" class="form-control" id="besar_denda" name="besar_denda">
                    </div>


                    <div class="d-flex justify-content-between">
                        <!-- Tombol Batal -->
                        <a href="{{ route('denda.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Kembali
                        </a>

                        <!-- Tombol Simpan -->
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
