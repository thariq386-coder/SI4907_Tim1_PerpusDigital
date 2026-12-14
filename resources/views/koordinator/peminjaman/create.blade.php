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

        <!-- Form tambah peminjaman -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Form Peminjaman Buku</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('peminjaman.store') }}">
                    @csrf

                    <!-- Buku -->
                    <div class="mb-3">
                        <label for="id_buku" class="form-label">Buku</label>
                        <select id="id_buku" class="form-select" name="id_buku" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach ($buku as $b)
                                <option value="{{ $b->id_buku }}" {{ $b->stok == 0 ? 'disabled' : '' }}>
                                    {{ $b->judul }} (Stok:
                                    {{ $b->stok }}){{ $b->stok == 0 ? ' - Stok Habis' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Member -->
                    <div class="mb-3">
                        <label for="id_member" class="form-label">Member</label>
                        <select id="id_member" class="form-select" name="id_member" required>
                            <option value="">-- Pilih Member --</option>
                            @foreach ($member as $item)
                                <option value="{{ $item->id_member }}">{{ $item->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal Pinjam -->
                    <div class="mb-3">
                        <label for="tgl_pinjam" class="form-label">Tanggal Pinjam</label>
                        <input id="tgl_pinjam" type="date" class="form-control" name="tgl_pinjam" required>
                    </div>

                    <!-- Tanggal Kembali -->
                    <div class="mb-3">
                        <label for="tgl_kembali" class="form-label">Tanggal Kembali</label>
                        <div>-</div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <!-- Tombol Batal yang mengarah ke index member -->
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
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
