@extends('layouts.app-koordinator')

@section('title', 'Edit Buku')

@section('content')
    <div class="container mt-4">
        <!-- Card untuk form edit buku -->
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <!-- Judul Form Edit -->
                <h5 class="mb-0">Edit Buku</h5>
            </div>
            <div class="card-body">
                <!-- Form untuk edit buku -->
                <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Input untuk Judul Buku -->
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Buku</label>
                        <input type="text" class="form-control" id="judul" name="judul" value="{{ $buku->judul }}"
                            required>
                    </div>

                    <!-- Input untuk Penulis -->
                    <div class="mb-3">
                        <label for="penulis" class="form-label">Penulis</label>
                        <input type="text" class="form-control" id="penulis" name="penulis"
                            value="{{ $buku->penulis }}" required>
                    </div>

                    <!-- Input untuk Penerbit -->
                    <div class="mb-3">
                        <label for="penerbit" class="form-label">Penerbit</label>
                        <input type="text" class="form-control" id="penerbit" name="penerbit"
                            value="{{ $buku->penerbit }}" required>
                    </div>

                    <!-- Input untuk Stok -->
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok" value="{{ $buku->stok }}"
                            min="0" required>
                    </div>

                    <!-- Input untuk Kategori -->
                    <div class="mb-3">
                        <label for="id_kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategori as $kat)
                                <option value="{{ $kat->id_kategori }}"
                                    {{ $buku->id_kategori == $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Input untuk Cover Buku -->
                    <div class="mb-3">
                        <label for="cover" class="form-label">Cover Buku</label>
                        <input type="file" class="form-control" id="cover" name="cover" accept="image/*">
                        @if ($buku->cover)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover Buku" width="150">
                            </div>
                        @endif

                    </div>

                    <!-- Input untuk Sinopsis -->
                    <div class="mb-3">
                        <label for="sinopsis" class="form-label">Sinopsis</label>
                        <textarea class="form-control" id="sinopsis" name="sinopsis" rows="4" required>{{ $buku->sinopsis }}</textarea>
                    </div>

                    <!-- Tombol Kembali dan Update Buku -->
                    <div class="d-flex justify-content-between">
                        <!-- Tombol Kembali -->
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Kembali
                        </a>
                        <!-- Tombol Update Buku -->
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1"></i> Update Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
