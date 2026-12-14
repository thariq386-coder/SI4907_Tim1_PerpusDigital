@extends('layouts.app-member')

@section('content')
    <div class="container mt-4">
        {{-- Notifikasi Success --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">Daftar Denda</h2>
                <small class="text-muted d-block mb-1">
                    Keterlambatan buku akan menjadi denda secara otomatis jika pengembalian buku lebih dari 3 hari
                 </small>
                 <small class="text-muted d-block mb-1">
                    Denda dikenakan Rp. 1000/hari
                 </small>
            </div>
        </div>

        @if ($denda->count() > 0)
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Nama Peminjam</th>
                                <th>Buku</th>
                                <th>Jenis Denda</th>
                                <th>Besar Denda</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($denda as $key => $item)
                                <tr>
                                    <td class="text-center">{{ $key + 1 }}</td>
                                    <td>{{ $item->peminjaman->member->nama ?? '-' }}</td>
                                    <td>{{ $item->peminjaman->buku->judul }}</td>
                                    <td>
                                        {{ $item->jenis_denda }}
                                        @if ($item->jenis_denda === 'Terlambat' && $item->selisih_hari)
                                            ({{ $item->selisih_hari }} hari)
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($item->besar_denda, 0, ',', '.') }}</td>
                                    <td>{{ $item->peminjaman->tgl_pinjam }}</td>
                                    <td>{{ $item->peminjaman->tgl_kembali }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="alert alert-info text-center">
                Tidak ada data denda yang tersedia.
            </div>
        @endif
    </div>
@endsection
