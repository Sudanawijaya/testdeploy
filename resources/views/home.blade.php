@extends('layouts.app')

@section('title', 'Beranda | Aplikasi Produk Laravel')

@section('content')
<div class="container d-flex flex-column justify-content-center align-items-center vh-100">

    {{-- Pesan sukses setelah register --}}
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show text-center w-75 mb-4" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Kartu utama --}}
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 600px; margin-bottom: 100px;">
        <div class="card-body p-5 text-center">
            <h1 class="fw-bold mb-3 text-primary">
                Selamat Datang di <span class="text-dark">Aplikasi Produk Laravel</span>
            </h1>

            <p class="text-muted mb-4">
                Kelola dan pantau produk Anda dengan mudah, efisien, dan aman.
            </p>

            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">
                    <i class="fa-solid fa-user-plus"></i> Register
                </a>
            </div>
        </div>
    </div>
    <div class="mt-4 text-muted small" style="">
        &copy; {{ date('Y') }} Aplikasi Produk Laravel | Dibuat  oleh Sudana
    </div>
</div>
@endsection
