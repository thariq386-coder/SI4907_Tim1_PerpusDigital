@extends('layouts.app-koordinator')

@section('title', 'Tambah Member')

@section('content')
    <div class="container mt-4">
        <!-- Notifikasi Success -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <!-- Card untuk form tambah member -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <!-- Judul Form -->
                <h5 class="mb-0">Tambah Member</h5>
            </div>
            <div class="card-body">
                <!-- Form untuk tambah member -->
                <form action="{{ route('koordinator.member.store') }}" method="POST">
                    @csrf

                    <!-- Input untuk Nama -->
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <!-- Input untuk Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <!-- Input untuk Alamat -->
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" required>
                    </div>

                    <!-- Input untuk No Telepon -->
                    <div class="mb-3">
                        <label for="no_tlp" class="form-label">No Telepon</label>
                        <input type="text" name="no_tlp" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <!-- Tombol Batal yang mengarah ke index member -->
                        <a href="{{ route('koordinator.member.index') }}" class="btn btn-secondary">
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
