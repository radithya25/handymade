<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $paidStatuses = ['paid', 'processing', 'shipped', 'completed'];

        return view('admin.dashboard', [
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'toProcess' => Order::where('status', 'paid')->count(),
            'totalProducts' => Product::count(),
            'revenue' => (int) Order::whereIn('status', $paidStatuses)->sum('grand_total'),
            'lowStock' => Product::where('stock', '<=', 5)->orderBy('stock')->limit(5)->get(),
            'latestOrders' => Order::with('user')->latest()->limit(5)->get(),
        ]);
    }
}