<?php

namespace App\Http\Controllers\managergudang;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use Illuminate\Http\Request;

class TransactionGudangController extends Controller
{
    protected $adminController;

    public function __construct()
    {
        // Gunakan controller admin sebagai “core logic”
        $this->adminController = new AdminTransactionController();
    }

    public function index()
    {
        // Ambil data dari admin controller
        $data = $this->adminController->index()->getData();

        // Tampilkan dengan layout gudang
        return view('page.managergudang.transaction', $data);
    }

    public function store(Request $request)
    {
        // Gunakan logika dari admin controller
        return $this->adminController->store($request);
    }

    public function updateStatus(Request $request, $id)
    {
        return $this->adminController->updateStatus($request, $id);
    }

    public function opname(Request $request)
    {
        return $this->adminController->opname($request);
    }

    public function updateMinStock(Request $request, $id)
    {
        return $this->adminController->updateMinStock($request, $id);
    }
}
