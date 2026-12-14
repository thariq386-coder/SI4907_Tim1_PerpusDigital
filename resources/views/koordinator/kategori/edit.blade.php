@extends('layouts.app-koordinator')

@section('title', 'Edit Kategori')

@section('content')
    <div class="container mt-4">
        <!-- Card untuk form edit kategori -->
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <!-- Judul Form Edit -->
                <h5 class="mb-0">Edit Kategori</h5>
            </div>
            <div class="card-body">
                <!-- Form untuk edit kategori -->
                <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Input untuk Nama Kategori -->
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control"
                            value="{{ $kategori->nama_kategori }}" required>
                        @error('nama_kategori')
                            <!-- Menampilkan pesan error jika ada -->
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol Batal dan Simpan -->
                    <div class="d-flex justify-content-between">
                        <!-- Tombol Batal yang mengarah ke index kategori -->
                        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Batal
                        </a>
                        <!-- Tombol Simpan perubahan -->
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1"></i> Update Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
