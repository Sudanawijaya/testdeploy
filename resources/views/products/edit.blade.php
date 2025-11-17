@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Produk</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
    <label for="name" class="form-label">Nama Produk:</label>
    <input 
        type="text" 
        class="form-control" 
        id="name" 
        name="name" 
        value="{{ old('name', $product->name) }}" 
        {{-- maxlength="50"  --}}
        required>
    @error('name')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="price" class="form-label">Harga:</label>
    <input 
        type="text" 
        class="form-control" 
        id="price" 
        name="price" 
        value="{{ old('price', $product->price) }}" 
        step="0.01" 
        required>
    @error('price')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="stock" class="form-label">Stok:</label>
    <input 
        type="number" 
        class="form-control" 
        id="stock" 
        name="stock" 
        value="{{ old('stock', $product->stock) }}" 
        required>
    @error('stock')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>


                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
