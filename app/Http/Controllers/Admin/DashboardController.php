<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();

        $incomingCount = Transaction::where('type', 'masuk')
            ->where('transaction_date', '>=', Carbon::now()->subDays(30))
            ->count();

        $outgoingCount = Transaction::where('type', 'keluar')
            ->where('transaction_date', '>=', Carbon::now()->subDays(30))
            ->count();

        $productNames = Product::pluck('name');
        $productStocks = Product::pluck('stock');

        $latestUsers = User::latest()->take(5)->get();

        return view('page.products.reports.dashboard', compact(
            'totalProducts',
            'incomingCount',
            'outgoingCount',
            'totalUsers',
            'productNames',
            'productStocks',
            'latestUsers'
        ));
    }
}
