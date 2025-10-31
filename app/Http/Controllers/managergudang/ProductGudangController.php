<?php

namespace App\Http\Controllers\managergudang;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductGudangController extends Controller
{
    public function index()
    {
        // Ambil data dari tabel produk (punya admin)
        $products = Product::with(['category', 'supplier'])->get();

        // Tampilkan halaman khusus pengelola gudang
        return view('page.managergudang.product', compact('products'));
    }
}
