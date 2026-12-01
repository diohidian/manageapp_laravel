@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Ringkasan toko</p>
            <h1>Daftar Produk</h1>
            <p class="page-description">Kelola produk toko Anda dengan mudah.</p>
        </div>
        <a href="/produk/tambah" class="button">+ Tambah Produk</a>
    </div>

    @if (session('success'))
        <div class="alert" role="status">{{ session('success') }}</div>
    @endif
    @if (session('message'))
        <div class="alert" role="status">{{ session('message') }}</div>
    @endif

    <section class="panel" aria-labelledby="store-heading">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">Informasi</p>
                <h2 id="store-heading">Tentang Toko</h2>
            </div>
        </div>
        <div class="store-details">
            <div>
                <span>Nama toko</span>
                <strong>{{ $data_toko['nama_toko'] }}</strong>
            </div>
            <div>
                <span>Alamat</span>
                <strong>{{ $data_toko['alamat'] }}</strong>
            </div>
            <div>
                <span>Tipe toko</span>
                <strong>{{ $data_toko['tipe'] }}</strong>
            </div>
        </div>
    </section>

    <section class="panel" aria-labelledby="products-heading" style="margin-top: 20px;">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">Inventaris</p>
                <h2 id="products-heading">Semua Produk</h2>
            </div>
            <span class="muted">{{ $data->count() }} produk</span>
        </div>

        <div class="product-toolbar">
            <form method="GET" action="/" class="search-form" role="search">
                <label for="product-search" class="search-label">Cari produk</label>
                <div class="search-control">
                    <span class="search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>
                    </span>
                    <input id="product-search" type="search" class="search-input"
                        value="{{ request('keyword') }}" name="keyword"
                        placeholder="Cari nama atau deskripsi produk..."
                        autocomplete="off">
                    <button class="search-button" type="submit">Cari</button>
                </div>
            </form>

            @if (request('keyword') !== null && request('keyword') !== '')
                <a href="/" class="search-reset" aria-label="Hapus pencarian">Reset</a>
            @endif
        </div>

        @if ($data->isEmpty())
            <div class="empty-state">
                @if (request('keyword'))
                    <strong>Produk tidak ditemukan</strong>
                    Tidak ada produk yang cocok dengan pencarian "{{ request('keyword') }}".
                @else
                    <strong>Belum ada produk</strong>
                    Tambahkan produk pertama untuk mulai mengelola inventaris.
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Nama produk</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $produk)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="product-name">{{ $produk->nama_produk }}</td>
                                <td class="price">Rp {{ number_format((float) $produk->harga_produk, 0, ',', '.') }}</td>
                                <td class="product-description">{{ $produk->deskripsi_produk }}</td>
                                <td class="product-description">{{ $produk->stok }}</td>
                                <td class="product-description">{{ $produk->nama_kategori }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="/produk/{{ $produk->id_produk }}/edit" class="button button-secondary button-small">Edit</a>
                                        <a href="/produk/{{ $produk->id_produk }}" class="button button-secondary button-small">Detail</a>
                                        <form method="POST" action="/produk/{{ $produk->id_produk }}/delete" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @method('DELETE')
                                            @csrf
                                            <button type="submit" class="button button-danger button-small">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
