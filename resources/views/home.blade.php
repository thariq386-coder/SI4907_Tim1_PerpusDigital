@extends('layouts.app-koordinator')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white text-center fw-bold fs-4">
                        @if (Auth::user()->role === 'koordinator')
                            Dashboard Koordinator
                        @elseif (Auth::user()->role === 'admin')
                            Dashboard Admin
                        @endif
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success text-center" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif
                        <h5 class="text-center mb-3">Selamat datang di Sistem Perpustakaan Digital!</h5>
                        @if (Auth::user()->role === 'koordinator')
                            <p class="text-muted text-center mb-4">Sebagai koordinator, Anda dapat mengelola data member,
                                peminjaman, laporan, dan lebih banyak lagi dari menu di atas.</p>
                        @elseif (Auth::user()->role === 'admin')
                            <p class="text-muted text-center mb-4">Sebagai admin, Anda dapat mengelola data member,
                                peminjaman, laporan, dan lebih banyak lagi dari menu di atas.</p>
                        @endif

                        <div class="row text-center">
                            <div class="col-md-4 mb-3">
                                <a href="{{ route('buku.index') }}" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-journal me-2"></i> Kelola Buku
                                </a>
                            </div>
                            <div class="col-md-4 mb-3">
                                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-success w-100">
                                    <i class="bi bi-journal-text me-2"></i> Data Peminjaman
                                </a>
                            </div>
                            <div class="col-md-4 mb-3">
                                <a href="{{ route('member.index') }}" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-people-fill me-2"></i> Kelola Member
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
