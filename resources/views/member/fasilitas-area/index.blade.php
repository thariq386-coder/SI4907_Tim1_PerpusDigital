@extends('layouts.app-member')

@section('content')
<div class="container py-4">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Fasilitas &amp; Area</h2>
    </div>

    {{-- Ketersediaan per area --}}
    <div class="row g-3 mb-4">
        @forelse ($ringkasan as $r)
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Lantai {{ $r->nomor_lantai }}</div>
                        <h6 class="fw-bold mb-2">{{ $r->nama_area }}</h6>
                        <span class="badge {{ $r->tersedia > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $r->tersedia }} / {{ $r->total }} tersedia
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-muted">Belum ada data area.</div>
        @endforelse
    </div>

    {{-- Filter --}}
    <form method="GET" class="row g-2 mb-3 align-items-center">
        <div class="col-md-3">
            <input type="text" name="q" class="form-control" placeholder="Cari kode / area" value="{{ request('q') }}">
        </div>
        <div class="col-md-2">
            <input type="number" name="nomor_lantai" min="0" class="form-control" placeholder="Lantai" value="{{ request('nomor_lantai') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Models\FasilitasArea::STATUS as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') == $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="stopkontak" value="1" id="fs" @checked(request('stopkontak'))>
                <label class="form-check-label" for="fs">Stopkontak</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="wifi" value="1" id="fw" @checked(request('wifi'))>
                <label class="form-check-label" for="fw">WiFi</label>
            </div>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-outline-primary"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.fasilitas-area.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    {{-- Tabel --}}
    @php $warna = ['tersedia' => 'success', 'terpakai' => 'secondary', 'perawatan' => 'warning text-dark']; @endphp
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Jenis</th>
                        <th>Area</th>
                        <th>Lantai</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($data as $d)
                    <tr>
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $d->kode }}</td>
                        <td>{{ \App\Models\FasilitasArea::JENIS[$d->jenis] }}</td>
                        <td>{{ $d->nama_area }}</td>
                        <td>{{ $d->nomor_lantai }}</td>
                        <td>
                            @if ($d->stopkontak)<span class="badge bg-info text-dark"><i class="bi bi-plug"></i> Stopkontak</span>@endif
                            @if ($d->wifi)<span class="badge bg-info text-dark"><i class="bi bi-wifi"></i> WiFi</span>@endif
                            @if (! $d->stopkontak && ! $d->wifi)<span class="text-muted">-</span>@endif
                        </td>
                            <td>
                                <span class="badge bg-{{ $warna[$d->status] }}">
                                    {{ $d->status == 'terpakai' ? 'Dipakai' : \App\Models\FasilitasArea::STATUS[$d->status] }}
                                </span>
                            </td>                        
                            <td class="text-center text-nowrap">
                            <form action="{{ route('admin.fasilitas-area.selesai', $d) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Apakah fasilitas sudah selesai digunakan?')">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-check-circle"></i> Selesai
                                </button>
                            </form>

                            <form action="{{ route('admin.fasilitas-area.pinjam', $d) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Apakah kamu yakin ingin meminjam fasilitas ini?')">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-bookmark-plus"></i> Pinjam
                                </button>
                            </form>
                        </td>
                    </tr>   
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $data->links() }}</div>
</div>
@endsection