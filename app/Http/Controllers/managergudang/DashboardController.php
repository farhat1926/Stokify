<?php

namespace App\Http\Controllers\managergudang;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Barang masuk hari ini
        $barangMasuk = Transaction::whereDate('transaction_date', $today)
            ->where('type', 'masuk')
            ->sum('quantity');

        // Barang keluar hari ini
        $barangKeluar = Transaction::whereDate('transaction_date', $today)
            ->where('type', 'keluar')
            ->sum('quantity');

        // Stok menipis (stok < 5)
        $stokMenipis = Product::where('stock', '<', 5)->get();

        return view('page.managergudang.index', compact('barangMasuk', 'barangKeluar', 'stokMenipis'));
    }
}
