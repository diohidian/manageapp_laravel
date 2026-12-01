@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Inventaris toko</p>
            <h1>Detail Produk</h1>
            <p class="page-description">Informasi lengkap produk yang dipilih.</p>
        </div>
        <div class="actions">
            <a href="/produk/{{ $produk->id_produk }}/edit" class="button">Edit Produk</a>
            <a href="/" class="button button-secondary">Kembali</a>
        </div>
    </div>

    <section class="panel" aria-labelledby="product-heading">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">Informasi produk</p>
                <h2 id="product-heading">{{ $produk->nama_produk }}</h2>
            </div>
        </div>
        @if ($produk->gambar)
            <div style="padding: 20px 24px 0;">
                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Gambar {{ $produk->nama_produk }}" style="display: block; max-width: 100%; max-height: 420px; object-fit: contain;">
            </div>
        @endif
        <div class="detail-content">
            <div>
                <span class="detail-label">Harga</span>
                <p class="detail-value detail-price">Rp {{ number_format((float) $produk->harga_produk, 0, ',', '.') }}</p>
            </div>
            <div>
                <span class="detail-label">Deskripsi</span>
                <p class="detail-value">{{ $produk->deskripsi_produk }}</p>
            </div>
        </div>
    </section>
@endsection
