@extends('layouts.app')
@section('title', 'Edit Produk')
@section('content')
<h3>Edit Data Produk</h3>
<form  method="POST">
    @csrf 
    @method('PUT') <!-- Mengubah method jadi PUT -->
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}">
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ old('harga', $product->harga) }}">
    </div>
    <button class="btn btn-success">Simpan Perubahan</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection