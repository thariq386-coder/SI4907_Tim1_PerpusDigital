@extends('layouts.app-koordinator')

@section('content')
    <div class="container mt-4">
        <!-- Form edit peminjaman -->
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Form Update Peminjaman Buku</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('peminjaman.update', $peminjaman->id_pinjam) }}">
                    @csrf
                    @method('PUT')

                    <!-- Buku -->
                    <div class="mb-3">
                        <label for="id_buku" class="form-label">Buku</label>
                        <select id="id_buku" class="form-select" name="id_buku" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach ($buku as $item)
                                <option value="{{ $item->id_buku }}"
                                    {{ $peminjaman->id_buku == $item->id_buku ? 'selected' : '' }}>
                                    {{ $item->judul }}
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
                                <option value="{{ $item->id_member }}"
                                    {{ $peminjaman->id_member == $item->id_member ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal Pinjam -->
                    <div class="mb-3">
                        <label for="tgl_pinjam" class="form-label">Tanggal Pinjam</label>
                        <input id="tgl_pinjam" type="date" class="form-control" name="tgl_pinjam" required
                            value="{{ $peminjaman->tgl_pinjam }}">
                    </div>

                    <!-- Tanggal Kembali -->
                    <div class="mb-3">
                        <label for="tgl_kembali" class="form-label">Tanggal Kembali</label>
                        <input id="tgl_kembali" name="tgl_kembali" type="date" class="form-control"
                            value="{{ $peminjaman->tgl_kembali }}">
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
