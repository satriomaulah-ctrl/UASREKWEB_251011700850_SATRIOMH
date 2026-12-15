@extends('layouts.admin')
@section('title', 'Detail Dessert')
@section('content')
<div class="panel">
    <div class="row g-4">
        <div class="col-md-4"><img src="{{ $dessert->gambar_url }}" class="img-fluid" alt="{{ $dessert->nama_dessert }}"></div>
        <div class="col-md-8">
            <h2 class="h3">{{ $dessert->nama_dessert }}</h2>
            <table class="table table-borderless mt-3">
                <tr><th style="width:160px">ID Dessert</th><td>D{{ str_pad($dessert->id_dessert, 3, '0', STR_PAD_LEFT) }}</td></tr>
                <tr><th>Komposisi</th><td>{{ $dessert->komposisi }}</td></tr>
                <tr><th>Harga</th><td class="price">{{ $dessert->harga_rupiah }}</td></tr>
                <tr><th>Kategori</th><td>{{ $dessert->kategori }}</td></tr>
            </table>
            <a href="{{ route('admin.dessert.edit', $dessert) }}" class="btn btn-green">Edit</a>
            <a href="{{ route('admin.dessert.index') }}" class="btn btn-line">Kembali</a>
        </div>
    </div>
</div>
@endsection
