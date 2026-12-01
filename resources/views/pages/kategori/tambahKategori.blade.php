@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Tambah Kategori</h1>
            <p class="page-description">Isi informasi kategori yang ingin ditambahkan.</p>
        </div>
    </div>

    <section class="panel form-panel" aria-labelledby="form-heading">
        <div class="panel-heading">
            <div>
                <h2 id="form-heading">Informasi Kategori</h2>
                <p class="muted" style="margin: 4px 0 0;">Lengkapi semua kolom di bawah ini.</p>
            </div>
        </div>
        <form method="POST" action="/kategori" class="form-body">
            @csrf
            <div class="form-group">
                <label for="nama_kategori" class="form-label">Nama kategori</label>
                <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" placeholder="Contoh: Tas kanvas" required>
                @error('nama_kategori')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" placeholder="Tuliskan deskripsi singkat kategori" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button">Simpan Kategori</button>
                <a href="/" class="button button-secondary">Batal</a>
            </div>
        </form>
    </section>
@endsection
