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
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Judul dan tombol tambah peminjaman -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Daftar Peminjaman</h2>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Peminjaman
            </a>
        </div>

        <!-- Form Filter -->
        <div class="card mb-3">
            <div class="card-body">
                <form action="{{ route('peminjaman.index') }}" method="GET" class="row g-3 align-items-end">
                    <!-- Filter Bulan -->
                    <div class="col-md-3">
                        <label for="bulan" class="form-label">Bulan</label>
                        <select name="bulan" id="bulan" class="form-select">
                            <option value="">Semua</option>
                            @foreach (range(1, 12) as $b)
                                <option value="{{ $b }}" {{ request('bulan') == $b ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Tahun -->
                    <div class="col-md-3">
                        <label for="tahun" class="form-label">Tahun</label>
                        <select name="tahun" id="tahun" class="form-select">
                            <option value="">Semua</option>
                            @foreach (range(date('Y'), 2024) as $th)
                                <option value="{{ $th }}" {{ request('tahun') == $th ? 'selected' : '' }}>
                                    {{ $th }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Status -->
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="belum_checkout" {{ request('status') == 'Check-Out' ? 'selected' : '' }}>
                                Belum Checkout
                            </option>
                            <option value="sudah_checkout" {{ request('status') == 'Sudah Check-Out' ? 'selected' : '' }}>
                                Sudah CheckOut
                            </option>
                        </select>
                    </div>

                    <!-- Tombol Filter dan Reset -->
                    <div class="col-md-3 d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i> Reset
                        </a>
                        <a href="{{ route('peminjaman.export', request()->query()) }}" class="btn btn-success">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                        </a>
                        
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Peminjaman -->
        <div class="card">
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
                            <th class="text-center" style="width: 160px;">Check-Out</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($peminjaman->count() > 0)
                            @foreach ($peminjaman as $key => $item)
                                <tr>
                                    <td class="text-center">{{ $key + 1 }}</td>
                                    <td>{{ $item->buku->judul }}</td>
                                    <td>{{ $item->member->nama }}</td>
                                    <td>{{ $item->tgl_pinjam }}</td>
                                    <td>{{ $item->tgl_kembali ?? '-' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('peminjaman.edit', $item->id_pinjam) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('peminjaman.destroy', $item->id_pinjam) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        @if (is_null($item->tgl_kembali))
                                            <form action="{{ route('peminjaman.checkout', $item->id_pinjam) }}"
                                                method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="bi bi-box-arrow-in-left"></i> Check-Out
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-primary">Sudah Check-Out</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data peminjaman</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
