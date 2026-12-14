@extends('layouts.app-member')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white text-center fw-bold fs-4">
                    Dashboard Member
                </div>

                <div class="card-body text-center">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                        
                    <h5 class="mb-3">Selamat datang <span class="fw-bold">{{(Auth::user()->name)}}</span> di Perpustakaan Digital!</h5>
                    <p class="text-muted">Silakan akses fitur perpustakaan melalui menu yang tersedia di atas.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
