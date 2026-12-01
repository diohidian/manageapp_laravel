@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Inventaris toko</p>
            <h1>Edit Kategori</h1>
            <p class="page-description">Perbarui informasi kategori lalu simpan perubahan.</p>
        </div>
    </div>

    <section class="panel form-panel" aria-labelledby="form-heading">
        <div class="panel-heading">
            <div>
                <h2 id="form-heading">Informasi Kategori</h2>
                <p class="muted" style="margin: 4px 0 0;">Perubahan akan diterapkan setelah disimpan.</p>
            </div>
        </div>
        <form method="POST" action="/kategori/{{ $data->id_kategori }}" class="form-body">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="nama_kategori" class="form-label">Nama kategori</label>
                <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $data->nama_kategori) }}" required>
                @error('nama_kategori')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $data->deskripsi_kategori) }}</textarea>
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
