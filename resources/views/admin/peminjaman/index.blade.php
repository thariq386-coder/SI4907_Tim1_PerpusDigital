@extends('layouts.app-koordinator')

@section('title', 'Daftar Peminjaman')

@section('content')
    <div class="container mt-4">
        <!-- Notifikasi Success -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Judul dan tombol tambah peminjaman -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Daftar Peminjaman</h2>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Peminjaman
            </a>
        </div>

        <!-- Tabel peminjaman -->
        @if ($peminjaman->count() > 0)
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Buku</th>
                                <th>Member</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th class="text-center" style="width: 160px;">Aksi</th>
                                <th class="text-center" style="width: 160px;">Check Out</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjaman as $key => $item)
                                <tr>
                                    <td class="text-center">{{ $key + 1 }}</td>
                                    <td>{{ $item->buku->judul }}</td>
                                    <td>{{ $item->member->nama }}</td>
                                    <td>{{ $item->tgl_pinjam }}</td>
                                    <td>{{ $item->tgl_kembali ?? '-' }}</td>
                                    <td class="text-center">
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('peminjaman.edit', $item->id_pinjam) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <!-- Form Hapus -->
                                        {{-- <form action="{{ route('peminjaman.destroy', $item->id_pinjam) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form> --}}
                                    </td>
                                    <td class="text-center">
                                        @if ($item->tgl_kembali === null)
                                            <!-- Jika belum checkout -->
                                            <form action="{{ route('peminjaman.checkout', $item->id_pinjam) }}"
                                                method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm me-1">
                                                    <i class="bi bi-box-arrow-in-left"></i> Check-Out
                                                </button>
                                            </form>
                                        @else
                                            <!-- Jika sudah checkout -->
                                            <span class="badge bg-primary">Sudah Check-Out</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="alert alert-info text-center">
                Tidak ada peminjaman yang tersedia.
            </div>
        @endif
    </div>
@endsection
