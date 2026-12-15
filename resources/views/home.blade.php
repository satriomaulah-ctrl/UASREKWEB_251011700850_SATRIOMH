@extends('layouts.public')
@section('title', 'Menu Dessert')
@section('content')
<nav class="pub-nav py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('home') }}" class="serif fs-5">Dessert House</a>
        @auth
            <a href="{{ route('admin.dessert.index') }}">DASHBOARD</a>
        @else
            <a href="{{ route('login') }}">LOGIN ADMIN</a>
        @endauth
    </div>
</nav>

<header class="hero">
    <div class="container pb-5">
        <h1>Menu Dessert</h1>
        <p class="mt-3 mb-0 col-md-6">Kue dan dessert buatan sendiri setiap hari. Pilih kategori, lihat komposisinya, lalu pesan yang paling cocok untuk acaramu.</p>
    </div>
</header>

<main class="container py-5">
    <form method="GET" class="row g-3 align-items-center mb-4">
        <div class="col-lg-8 d-flex flex-wrap gap-2">
            <a href="{{ route('home') }}" class="chip {{ !$kategori ? 'active' : '' }}">Semua</a>
            @foreach($kategoriList as $k)
                <a href="{{ route('home', ['kategori' => $k, 'q' => $q]) }}" class="chip {{ $kategori === $k ? 'active' : '' }}">{{ $k }}</a>
            @endforeach
        </div>
        <div class="col-lg-4">
            @if($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
            <div class="input-group">
                <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama dessert">
                <button class="btn btn-green">Cari</button>
            </div>
        </div>
    </form>

    @if($desserts->isEmpty())
        <div class="panel text-center py-5">
            <h2 class="h4">Dessert tidak ditemukan</h2>
            <p class="text-muted mb-3">Coba kata kunci lain atau tampilkan semua kategori.</p>
            <a href="{{ route('home') }}" class="btn btn-line">Lihat semua menu</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($desserts as $d)
                <div class="col-6 col-md-4 col-lg-3">
                    <button type="button" class="dessert-card" data-bs-toggle="modal" data-bs-target="#detailModal"
                        data-nama="{{ $d->nama_dessert }}" data-komposisi="{{ $d->komposisi }}"
                        data-harga="{{ $d->harga_rupiah }}" data-kategori="{{ $d->kategori }}" data-gambar="{{ $d->gambar_url }}">
                        <div class="thumb"><img src="{{ $d->gambar_url }}" alt="{{ $d->nama_dessert }}" loading="lazy"></div>
                        <div class="d-flex justify-content-between gap-2 mt-3">
                            <span class="name">{{ $d->nama_dessert }}</span>
                            <span class="price text-nowrap">{{ $d->harga_rupiah }}</span>
                        </div>
                    </button>
                </div>
            @endforeach
        </div>
    @endif
</main>

<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-0">
            <div class="row g-0">
                <div class="col-md-6"><img id="m-img" class="w-100 h-100" style="object-fit:cover;min-height:260px" alt=""></div>
                <div class="col-md-6 p-4 d-flex flex-column">
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    <span id="m-kat" class="text-muted small"></span>
                    <h2 id="m-nama" class="h3 mt-1"></h2>
                    <p class="text-muted mt-2" id="m-komp"></p>
                    <div class="price fs-4 mt-auto" id="m-harga"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="pub-footer py-4">
    <div class="container d-flex justify-content-between flex-wrap gap-2">
        <span>&copy; {{ date('Y') }} Dessert House</span>
        <span>UAS Rekayasa Web &ndash; Universitas Pamulang</span>
    </div>
</footer>
@endsection
@push('scripts')
<script>
document.getElementById('detailModal').addEventListener('show.bs.modal', e => {
    const d = e.relatedTarget.dataset;
    const m_img = document.getElementById('m-img'); m_img.src = d.gambar; m_img.alt = d.nama;
    document.getElementById('m-nama').textContent = d.nama;
    document.getElementById('m-kat').textContent = d.kategori;
    document.getElementById('m-komp').textContent = d.komposisi;
    document.getElementById('m-harga').textContent = d.harga;
});
</script>
@endpush
