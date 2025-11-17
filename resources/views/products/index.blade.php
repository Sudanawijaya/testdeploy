@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="container mt-4">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(request('keyword'))
    <div class="mb-2 text-muted">
        Menampilkan {{ $products->total() }} hasil untuk "<strong>{{ request('keyword') }}</strong>"
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Daftar Produk</h2>
        <a href="{{ route('products.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">

                <form action="{{ route('products.index') }}" method="GET" class="d-flex mb-3" style="gap: 10px;">
                    <select name="sort" class="form-select w-auto">
                        <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Urutkan A-Z</option>
                        <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Urutkan Z-A</option>
                    </select>

                    <button type="submit" class="btn btn-primary">Cari & Urutkan</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-warning">Daftar Kategori</a>
                </form>


                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Stok</th>
                            <th class="text-center" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $index => $product)
                        <tr>
                            <td>{{ $products->firstItem() + $index }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td> 
                            <td class="text-end">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="text-end">{{ $product->stock }}</td>
                            <td class="text-center">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye">DETAIL</i>
                                </a>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit">EDIT</i>
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                        <i class="fas fa-trash">HAPUS</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                Belum ada data produk.
                            </td>
                        </tr>
                    @endforelse

                    </tbody>
                </table>
                <div class="text-muted small">
                {{ $products->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
