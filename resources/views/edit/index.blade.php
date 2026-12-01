@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Inventaris toko</p>
            <h1>Edit Produk</h1>
            <p class="page-description">Perbarui informasi produk lalu simpan perubahan.</p>
        </div>
    </div>

    <section class="panel form-panel" aria-labelledby="form-heading">
        <div class="panel-heading">
            <div>
                <h2 id="form-heading">Informasi Produk</h2>
                <p class="muted" style="margin: 4px 0 0;">Perubahan akan diterapkan setelah disimpan.</p>
            </div>
        </div>
        <form method="POST" action="/produk/{{ $produk->id_produk }}/edit" class="form-body">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="nama_produk" class="form-label">Nama produk</label>
                <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                @error('nama_produk')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga', $produk->harga_produk) }}" min="0" required>
                @error('harga')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $produk->deskripsi_produk) }}</textarea>
                @error('deskripsi')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button">Simpan Perubahan</button>
                <a href="/" class="button button-secondary">Batal</a>
            </div>
        </form>
    </section>
@endsection
