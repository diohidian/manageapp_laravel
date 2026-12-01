@section('content')
    <h1>Selamat Datang di Halaman Produk</h1>
    <a href="/produk/tambah" type="button" class="btn-outline theme-inverse">Tambah Produk</a>
    <h3>nama: {{$toko['nama_toko']}}</h3>
    <p>Alamat: {{$toko['alamat']}}</p>
    <p>Tipe: {{$toko['tipe']}}</p>