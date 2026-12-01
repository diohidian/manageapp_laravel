@extends('layouts.app')

@section('content')

    <div class="page-heading">
        <div>
        </div>
        <a href="/kategori/create" class="button">+ Tambah Kategori</a>
    </div>

    <section class="panel" aria-labelledby="products-heading" style="margin-top: 20px;">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">Inventaris</p>
                <h2 id="products-heading">Semua Kategori</h2>
            </div>
            <span class="muted">{{ $data->count() }} kategori</span>
        </div>

        @if ($data->isEmpty())
            <div class="empty-state">
                <strong>Belum ada kategori</strong>
                Tambahkan kategori pertama untuk mulai mengelola inventaris.
            </div>
        @else
            <div class="table-wrap">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Nama Kategori</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $produk)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="product-name">{{ $produk->nama_kategori }}</td>
                                <td class="product-description">{{ $produk->deskripsi }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="/kategori/{{ $produk->id_kategori }}" class="button button-secondary button-small">Edit</a>
                                        <a href="/kategori/{{ $produk->id_kategori }}" class="button button-secondary button-small">Detail</a>
                                        <form method="POST" action="/kategori/{{ $produk->id_kategori }}" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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