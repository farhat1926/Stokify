<?php

namespace App\Http\Controllers\managergudang;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use Carbon\Carbon;

class ReportGudangController extends Controller
{
    public function stock(Request $request)
    {
        $categories = Category::all();
        $query = Product::query()->with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date)->startOfDay();
            $end = Carbon::parse($request->end_date)->endOfDay();

            $query->whereHas('transactions', function ($q) use ($start, $end) {
                $q->whereBetween('transaction_date', [$start, $end]);
            });
        }

        $products = $query->get();

        return view('page.managergudang.laporan.stock', compact('products', 'categories'));
    }

    public function transactions(Request $request)
    {
        $query = Transaction::with(['product.category', 'user'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date)->startOfDay();
            $end = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('transaction_date', [$start, $end]);
        }

        $transactions = $query->get();

        return view('page.managergudang.laporan.transaksi', compact('transactions'));
    }
}
