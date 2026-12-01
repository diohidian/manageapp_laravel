<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Kategori;
use RuntimeException;

class ProdukController
{
    //getProduk
    public function getProduk(Request $request)
    {
        $toko = [
            'nama_toko' => 'Toko Saya',
            'alamat' => 'Ciamis, Jawa Barat',
            'tipe' => 'Ruko'
        ];

        $search = $request->keyword;

        $data = Produk::when($search,function($query, $search) {
            return $query->where('nama_produk', 'like', "%{$search}%");
        })
        ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id_kategori')
        ->get();

        return view('pages.produk', [
            'data_toko' => $toko,
            'data' => $data
        ]);
    }

    public function getTambahProduk()
    {
        $data = Kategori::get();
        return view('pages.tambahProduk', compact('data'));
    }

    public function tambahProduk(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp,bmp|max:2048',
        ], [
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus PNG, JPG/JPEG, GIF, WEBP, atau BMP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('produk', 'public');

            if ($gambar === false) {
                throw new RuntimeException('Gambar produk gagal disimpan.');
            }
        }

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga_produk' => $request->harga,
            'deskripsi_produk' => $request->deskripsi,
            'kode_produk' => Str::random(5),
            'stok'=>$request->stok,
            'kategori_id' => $request->kategori,
            'gambar' => $gambar,
            ]);

        return redirect("/")->with('success', 'Produk berhasil ditambahkan');
    }

    public function getDetailProduk($id)
    {
        $data = Produk::findOrFail($id);
        $dataK = Kategori::get();

        // DB::table('produks')->where('id_produk', $id)->firstOrFail();

        return view('pages.detail', ['produk' => $data]);
    }


    /** Edit Function **/
    public function editProduk($id, Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required',
            'deskripsi' => 'required'
        ]);

        $produk = Produk::findOrFail($id);
        

        $produk->where('id_produk', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga_produk' => $request->harga,
            'deskripsi_produk' => $request->deskripsi
        ]);

        return redirect("/")->with('success', 'Produk berhasil diupdate');
    }

    public function getEditFunction($id)
    {
        $data = Produk::findOrFail($id);

        return view('edit.index', ['produk' => $data]);
    }

    /** Delete Function **/
    public function deleteProduk($id)
    {
        Produk::findOrFail($id)->delete();

        return redirect("/")->with("message", "Produk berhasil dihapus");
    }
}
