@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Detail Produk</h2>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h4 class="card-title mb-3">{{ $product->name }}</h4>
            
            <p class="card-text mb-2">
                <strong>Kategori:</strong> 
                <span class="text-success fw-bold">{{$product->category->name}}</span>
            </p>
            <p class="card-text mb-2">
                <strong>Harga:</strong> 
                <span class="text-success fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </p>
            
            <p class="card-text">
                <strong>Stok:</strong> 
                @if($product->stock > 0)
                    <span class="badge bg-success">{{ $product->stock }} pcs</span>
                @else
                    <span class="badge bg-danger">Habis</span>
                @endif
            </p>
        </div>
    </div>

    <a href="{{ route('products.index') }}" class="btn btn-success mt-4">Kembali ke Daftar Produk</a>
</div>
@endsection
