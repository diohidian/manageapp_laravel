@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Inventaris toko</p>
        <h1>Tambah Produk</h1>
        <p class="page-description">Isi informasi produk yang ingin ditambahkan.</p>
    </div>
</div>

<section class="panel form-panel" aria-labelledby="form-heading">
    <div class="panel-heading">
        <div>
            <h2 id="form-heading">Informasi Produk</h2>
            <p class="muted" style="margin: 4px 0 0;">Lengkapi semua kolom di bawah ini.</p>
        </div>
    </div>
    <form method="POST" action="/tambah" class="form-body" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="nama_produk" class="form-label">Nama produk</label>
            <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Contoh: Tas kanvas" required>
            @error('nama_produk')
            <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="harga" class="form-label">Harga (Rp)</label>
            <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga') }}" placeholder="Contoh: 75000" min="0" required>
            @error('harga')
            <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok') }}" placeholder="Contoh: 100" min="0" required>
            @error('stok')
            <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi" class="form-label">Kategori</label>
            <select class="form-control form-select" name="kategori" id="kategori" required>
                <!-- <option value="" placeholder="Pilih kategori">Pilih kategori=</option> -->
                @foreach ($data as $item)
                <option value="{{$item->id_kategori}}">{{$item->nama_kategori}}</option>
                @endforeach
            </select>

            @error('kategori')
            <p class="form-error">{{ $message }}</p>
            @enderror
        </div>


        <div class="form-group">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" placeholder="Tuliskan deskripsi singkat produk" required>{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
            <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="gambar" class="form-label">Gambar produk</label>
            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/png,image/jpeg,image/gif,image/webp,image/bmp">
            <p class="muted" style="margin: 4px 0 0;">Format: PNG, JPG/JPEG, GIF, WEBP, atau BMP. Maksimal 2 MB.</p>
            @error('gambar')
            <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="button">Simpan Produk</button>
            <a href="/" class="button button-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection