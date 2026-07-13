@extends('layouts.app')
@section('title', 'Daftar Produk')
@section('content')

    <h3>Data Produk</h3>

<table class="table table-bordered table-striped">
    <a href="/products/create" class="btn btn-primary">Tambah Produk</a>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
                @forelse($products as $product)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $product->name }}</td>
            <td>Rp {{ number_format($product->harga) }}</td>
            <td>
                <a href="/products/edit/{{ $product->id }}" class="btn btn-warning">Edit</a>

                    <form action="/products/delete/{{ $product->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Yakin ingin menghapus produk ini?')">
                            Delete
                        </button>
                    </form>
                </td>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center">Kosong</td></tr>
        @endforelse
    </tbody></table>
    {{ $products->links() }}
@endsection