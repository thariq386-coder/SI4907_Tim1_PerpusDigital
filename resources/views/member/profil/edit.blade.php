@extends('layouts.app-member')

@section('title', 'Edit Member')

@section('content')
    <div class="container mt-4">
        <!-- Notifikasi Success -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <!-- Card untuk form edit member -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <!-- Judul Form Edit -->
                <h5 class="mb-0">Profil</h5>
            </div>
            <div class="card-body">
                <!-- Form untuk edit member -->
                <form action="{{ route('member.update', $member->id_member) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Input untuk Nama -->
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ $member->nama }}"
                            required disabled>
                        
                    </div>

                    <!-- Input untuk Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" class="form-control" id="email" name="email"
                            value="{{ $member->user->email }}" required disabled>
                    </div>

                    <!-- Input untuk Alamat -->
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat"
                            value="{{ $member->alamat }}" disabled>
                    </div>

                    <!-- Input untuk No Telepon -->
                    <div class="mb-3">
                        <label for="no_tlp" class="form-label">No Telepon</label>
                        <input type="number" class="form-control" id="no_tlp" name="no_tlp"
                            value="{{ $member->no_tlp }}" disabled>
                    </div>

                    <!-- Tombol Batal dan Simpan -->
                    <div class="d-flex justify-content-between">
                        <!-- Tombol Batal yang mengarah ke index member -->
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Kembali
                        </a>                        

                        <!-- Tombol Simpan perubahan -->
                        {{-- <button type="submit" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1"></i> Update Member
                        </button> --}}
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
