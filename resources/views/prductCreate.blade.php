@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('content')
<h3>Tambah Produk Baru</h3>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control" value="{{ old('nama') }}">
        @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label>Harga Barang</label>
        <input type="number" name="harga" class="form-control" value="{{ old('harga') }}">
        @error('harga') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary">Simpan Data</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection