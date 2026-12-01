<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProdukImageValidationTest extends TestCase
{
    public function test_non_image_upload_is_rejected(): void
    {
        $response = $this->post('/tambah', [
            'nama_produk' => 'Produk tes',
            'harga' => 10000,
            'deskripsi' => 'Deskripsi produk tes',
            'gambar' => UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain'),
        ]);

        $response->assertSessionHasErrors('gambar');
    }
}
