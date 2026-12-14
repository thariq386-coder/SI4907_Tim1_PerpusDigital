@extends('layouts.app-koordinator')

@section('title', 'Edit Member')

@section('content')
<div class="container mt-4">
    <!-- Card untuk form edit member -->
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <!-- Judul Form Edit -->
            <h5 class="mb-0">Edit Member</h5>
        </div>
        <div class="card-body">
            <!-- Form untuk edit member -->
            <form action="{{ route('member.update', $member->id_member) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Input untuk Nama -->
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="{{ $member->nama }}" required>
                    @error('nama')
                        <!-- Menampilkan pesan error jika ada -->
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Input untuk Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control" id="email" name="email" value="{{ $member->user->email }}" required>
                    @error('email')
                        <!-- Menampilkan pesan error jika ada -->
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Input untuk Alamat -->
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $member->alamat }}">
                    @error('alamat')
                        <!-- Menampilkan pesan error jika ada -->
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Input untuk No Telepon -->
                <div class="mb-3">
                    <label for="no_tlp" class="form-label">No Telepon</label>
                    <input type="number" class="form-control" id="no_tlp" name="no_tlp" value="{{ $member->no_tlp }}">
                    @error('no_tlp')
                        <!-- Menampilkan pesan error jika ada -->
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Batal dan Simpan -->
                <div class="d-flex justify-content-between">
                    <!-- Tombol Batal yang mengarah ke index member -->
                    <a href="{{ route('member.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Batal
                    </a>

                    <!-- Tombol Simpan perubahan -->
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-pencil-square me-1"></i> Update Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
