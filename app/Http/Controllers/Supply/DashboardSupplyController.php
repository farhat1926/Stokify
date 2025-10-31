<?php

namespace App\Http\Controllers\supply;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardSupplyController extends Controller
{
    public function index()
    {
        // Barang masuk yang belum diperiksa
        $barangMasuk = Transaction::where('type', 'masuk')
            ->where('status', 'pending')
            ->with('product')
            ->latest()
            ->take(5)
            ->get();

        // Barang keluar yang perlu disiapkan
        $barangKeluar = Transaction::where('type', 'keluar')
            ->where('status', 'menunggu_pengiriman')
            ->with('product')
            ->latest()
            ->take(5)
            ->get();

        return view('page.supply.dashboard', compact('barangMasuk', 'barangKeluar'));
    }
}
