@extends('layouts.app-koordinator')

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
            <a href="{{ route('denda.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Denda
            </a>
        </div>

        @if ($denda->count() > 0)
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Nama Peminjam</th>
                                <th>Judul Buku</th>
                                <th>Jenis Denda</th>
                                <th>Besar Denda</th>
                                <th class="text-center" style="width: 160px;">Aksi</th>
                                <th class="text-center">Status</th>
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
                                        {{-- @if ($item->jenis_denda === 'Terlambat' && $item->selisih_hari)
                                            ({{ $item->selisih_hari }} hari)
                                        @endif --}}
                                    </td>
                                    <td>Rp {{ number_format($item->besar_denda, 0, ',', '.') }}
                                        
                                        @if ($item->jenis_denda === 'Terlambat' && $item->selisih_hari)
                                            ({{ $item->selisih_hari }} hari)
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('denda.edit', $item->id_denda) }}"
                                            class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('denda.destroy', $item->id_denda) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        @if ($item->jenis_denda === 'Terlambat (Lunas)')
                                            <span class="badge bg-success">Sudah Lunas</span>
                                        @elseif ($item->jenis_denda === 'Buku Rusak (Lunas)')
                                            <span class="badge bg-success">Sudah Lunas</span>
                                        @elseif ($item->jenis_denda === 'Buku Hilang (Lunas)')
                                            <span class="badge bg-success">Sudah Lunas</span>
                                        @else
                                            <form action="{{ route('denda.bayar', $item->id_denda) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="bi bi-cash"></i> Bayar
                                                </button>
                                            </form>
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
                Tidak ada data denda yang tersedia.
            </div>
        @endif
    </div>
@endsection
