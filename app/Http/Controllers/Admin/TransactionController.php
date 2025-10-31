<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $transactions = Transaction::with(['product', 'user'])
            ->latest()
            ->get();
        return view('page.products.reports.Stock', compact('transactions', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:masuk,keluar',
            'quantity' => 'required|integer|min:1',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // 🔹 Status awal transaksi = pending
        $status = 'pending';

        Transaction::create([
            'product_id' => $validated['product_id'],
            'user_id' => auth()->check() ? auth()->id() : 1,
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'transaction_date' => $validated['transaction_date'],
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan dan menunggu konfirmasi.');
    }

    public function updateStatus(Request $request, $id)
    {
        $transaction = Transaction::with('product')->findOrFail($id);
        $newStatus = $request->input('status');

        // 🔹 Pastikan status valid (enum: pending, selesai, batal)
        if (!in_array($newStatus, ['pending', 'selesai', 'batal'])) {
            return back()->with('error', 'Status tidak valid.');
        }

        // 🔹 Jika status disetujui (selesai), update stok sesuai jenis transaksi
        if ($newStatus === 'selesai') {
            $product = $transaction->product;

            if ($transaction->type === 'masuk') {
                $product->stock += $transaction->quantity;
            } elseif ($transaction->type === 'keluar') {
                if ($product->stock < $transaction->quantity) {
                    return back()->with('error', 'Stok tidak mencukupi untuk menyelesaikan transaksi ini.');
                }
                $product->stock -= $transaction->quantity;
            }

            $product->save();
        }

        $transaction->status = $newStatus;
        $transaction->save();

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function opname(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'new_stock' => 'required|integer|min:0',
        ]);

        $product = Product::findOrFail($request->product_id);
        $oldStock = $product->stock;
        $product->stock = $request->new_stock;
        $product->save();

        Transaction::create([
            'product_id' => $product->id,
            'user_id' => auth()->check() ? auth()->id() : 1,
            'type' => $request->new_stock > $oldStock ? 'penyesuaian_masuk' : 'penyesuaian_keluar',
            'quantity' => abs($request->new_stock - $oldStock),
            'transaction_date' => now(),
            'status' => 'selesai',
            'notes' => 'Penyesuaian stok (stock opname)',
        ]);

        return back()->with('success', 'Stock opname berhasil diperbarui!');
    }

    public function updateMinStock(Request $request, $id)
    {
        $request->validate([
            'min_stock' => 'required|integer|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->min_stock = $request->min_stock;
        $product->save();

        return back()->with('success', 'Batas stok minimum diperbarui!');
    }
}
