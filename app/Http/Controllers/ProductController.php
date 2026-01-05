<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Kita buat variabel global di dalam class agar data bisa dipakai di index dan detail
    private $produk = [
        1 => ['nama' => 'Kaos & Polo Custom', 'harga' => 'Rp 50.000', 'deskripsi' => 'Cotton Combed 24s/30s, Sablon & Bordir, Min 24 pcs', 'gambar' => 'images/kaos.jpg', 'tema' => '#d1ecf1', 'aksen' => '#0c5460'],
        2 => ['nama' => 'Jaket & Hoodie', 'harga' => 'Rp 150.000', 'deskripsi' => 'Bahan Fleece/Baby Terry, Zipper/Pullover, Semua ukuran', 'gambar' => 'images/jakethoodie.jpg', 'tema' => '#343a40', 'aksen' => '#ffffff'],
        3 => ['nama' => 'Totebag', 'harga' => 'Rp 45.000', 'deskripsi' => 'Bahan Drill premium, Desain kantor/pabrik, Bordir logo', 'gambar' => 'images/totebag.jpg', 'tema' => '#fff3cd', 'aksen' => '#856404'],
        4 => ['nama' => 'Slayer', 'harga' => 'Rp 15.000', 'deskripsi' => 'Slayer satuan, hasil rapi dan kuat untuk komunitas', 'gambar' => 'images/slayer.jpg', 'tema' => '#3e1e68', 'aksen' => '#ffffff'],
        5 => ['nama' => 'Diskon Komunitas', 'harga' => 'Rp 45.000', 'deskripsi' => 'Diskon khusus pesanan di atas 100 pcs (Kaos/Jaket)', 'gambar' => 'images/kaos.jpg', 'tema' => '#f8f9fa', 'aksen' => '#333333'],
        6 => ['nama' => 'Promo Kaos Event', 'harga' => 'Rp 35.000', 'deskripsi' => 'Paket hemat kaos panitia & komunitas, gratis desain.', 'gambar' => 'images/kaos.jpg', 'tema' => '#28a745', 'aksen' => '#ffffff'],
    ];

    public function index()
    {
        return view('produk.index', ['produk' => $this->produk]);
    }

   
    public function detail($id)
    {
        
        if (!isset($this->produk[$id])) {
            abort(404);
        }

        $item = $this->produk[$id];
        return view('produk.detail', compact('item'));
    }
}