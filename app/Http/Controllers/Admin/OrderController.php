<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;
use Session;

class OrderController extends Controller
{
    public function index()
    {
        Session::put('active_tab', 'orders');
        Session::put('active_child_tab', 'orders');
        $moduleId = 9;
        $storeId  = currentStoreId();

        $salesQuery = $storeId
            ? Sale::where('store_id', $storeId)
            : Sale::query();

        $sales = $salesQuery->with('cashier')->withCount('items')->latest()->get();

        return view('admin.orders.index', compact('sales', 'moduleId'));
    }
}
