<?php

namespace App\Http\Controllers\managergudang;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierGudangController extends Controller
{
    protected $adminController;

    public function __construct()
    {
        // Gunakan controller admin sebagai core logic
        $this->adminController = new AdminSupplierController();
    }

    public function index()
    {
        // Ambil data dari controller admin
        $data = $this->adminController->index()->getData();

        // Gunakan view gudang
        return view('page.managergudang.supplier', $data);
    }

    public function create()
    {
        return view('page.managergudang.suppliers.create');
    }

    public function store(Request $request)
    {
        return $this->adminController->store($request);
    }

    public function edit(Supplier $supplier)
    {
        return view('page.managergudang.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        return $this->adminController->update($request, $supplier);
    }

    public function destroy(Supplier $supplier)
    {
        return $this->adminController->destroy($supplier);
    }
}
