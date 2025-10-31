<?php

namespace App\Http\Controllers\Supply;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class StockSupplyController extends Controller
{
    public function index()
    {
        $barangMasuk = Transaction::where('type', 'masuk')
            ->whereIn('status', ['pending', 'dikirim'])
            ->with('product')
            ->get();

        $barangKeluar = Transaction::where('type', 'keluar')
            ->whereIn('status', ['menunggu_pengiriman', 'diproses'])
            ->with('product')
            ->get();

        return view('page.supply.stock', compact('barangMasuk', 'barangKeluar'));
    }

    public function konfirmasiMasuk($id)
    {
        $transaksi = Transaction::findOrFail($id);
        $transaksi->update(['status' => 'diterima']);

        return back()->with('success', 'Barang masuk berhasil dikonfirmasi.');
    }

    public function konfirmasiKeluar($id)
    {
        $transaksi = Transaction::findOrFail($id);
        $transaksi->update(['status' => 'dikirim']);

        return back()->with('success', 'Barang keluar berhasil dikonfirmasi.');
    }
}
