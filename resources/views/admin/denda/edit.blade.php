@extends('layouts.app-koordinator')

@section('content')
    <div class="container mt-4">
        <!-- Form edit denda -->
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Form Update Denda</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('denda.update', $denda->id_denda) }}">
                    @csrf
                    @method('PUT')

                    <!-- Jenis Denda -->
                    <div class="mb-3">
                        <label for="jenis_denda" class="form-label">Jenis Denda</label>
                        <select id="jenis_denda" class="form-select" name="jenis_denda" required>
                            <option value="">-- Pilih Jenis Denda --</option>
                            <option value="Buku Rusak" {{ $denda->jenis_denda == 'Buku Rusak' ? 'selected' : '' }}>Buku
                                Rusak</option>
                            <option value="Buku Hilang" {{ $denda->jenis_denda == 'Buku Hilang' ? 'selected' : '' }}>Buku
                                Hilang</option>
                        </select>
                    </div>

                    <!-- Besar Denda -->
                    <div class="mb-3">
                        <label for="besar_denda" class="form-label">Besar Denda (Rp)</label>
                        <input type="number" class="form-control" id="besar_denda" name="besar_denda"
                             required min="0">
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('denda.index') }}" class="btn btn-secondary">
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
