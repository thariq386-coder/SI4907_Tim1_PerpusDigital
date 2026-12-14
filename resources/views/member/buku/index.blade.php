@extends('layouts.app-member')

@section('content')

    <div class="container mt-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Daftar Buku</h2>
        </div>

        @if ($buku->count() > 0)
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Cover</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($buku as $key => $item)
                                <tr>
                                    <td class="text-center">{{ $key + 1 }}</td>
                                    <td>{{ $item->judul }}</td>
                                    <td>{{ $item->penulis }}</td>
                                    <td class="text-center">{{ $item->stok }}</td>
                                    <td class="text-center">
                                        @if ($item->cover)
                                            <img src="{{ asset('storage/' . $item->cover) }}" alt="Cover Buku"
                                                width="50">
                                        @endif
                                    </td>

                                    <td class="text-center">{{ $item->kategori->nama_kategori ?? 'Belum ada kategori' }}
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#modalDetail{{ $item->id_buku }}">
                                            Detail
                                        </button>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="alert alert-info text-center">
                Tidak ada buku yang tersedia.
            </div>
        @endif
    </div>

    <!-- Modal Detail Buku -->
    @foreach ($buku as $item)
        <div class="modal fade" id="modalDetail{{ $item->id_buku }}" tabindex="-1"
            aria-labelledby="modalDetailLabel{{ $item->id_buku }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="modalDetailLabel{{ $item->id_buku }}">Detail Buku</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Judul</th>
                                <td>{{ $item->judul }}</td>
                            </tr>
                            <tr>
                                <th>Penulis</th>
                                <td>{{ $item->penulis }}</td>
                            </tr>
                            <tr>
                                <th>Penerbit</th>
                                <td>{{ $item->penerbit }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>{{ $item->kategori->nama_kategori ?? 'Belum ada kategori' }}</td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>{{ $item->stok }}</td>
                            </tr>
                            <tr>
                                <th>Sinopsis</th>
                                <td>{{ $item->sinopsis ?? 'Tidak tersedia' }}</td>
                            </tr>
                            <tr>
                                <th>Cover</th>
                                <td>
                                    @if ($item->cover)
                                        <img src="{{ asset('storage/' . $item->cover) }}" width="120"
                                            class="img-thumbnail">
                                    @else
                                        Tidak ada cover
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@endsection