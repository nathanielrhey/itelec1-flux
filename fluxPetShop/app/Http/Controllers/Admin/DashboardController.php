<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = now()->startOfDay();
        $month = now()->startOfMonth();

        $salesToday = (float) Order::where('created_at', '>=', $today)->sum('total_price');
        $salesMonth = (float) Order::where('created_at', '>=', $month)->sum('total_price');
        $lowStock = Product::query()
            ->with('category')
            ->whereColumn('stock', '<=', 'reorder_level')
            ->orderBy('stock')
            ->get();

        $bestSelling = Product::query()
            ->withSum('orderItems', 'quantity')
            ->orderByDesc('order_items_sum_quantity')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'salesToday' => $salesToday,
            'salesMonth' => $salesMonth,
            'orderCount' => Order::count(),
            'customerCount' => Customer::count(),
            'categoryCount' => Category::count(),
            'lowStock' => $lowStock,
            'bestSelling' => $bestSelling,
        ]);
    }
}
