@extends('layouts.app-koordinator')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="container mt-4">
        <!-- Notifikasi Success -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Card untuk form tambah kategori -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <!-- Judul Form -->
                <h5 class="mb-0">Tambah Kategori</h5>
            </div>
            <div class="card-body">
                <!-- Form untuk tambah kategori -->
                <form action="{{ route('koordinator.kategori.store') }}" method="POST">
                    @csrf

                    <!-- Input untuk Nama Kategori -->
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" required>
                        @error('nama_kategori')
                            <!-- Menampilkan pesan error jika ada -->
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
