<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const LOW_STOCK_THRESHOLD = 5;

    public function index(): View
    {
        $today = now()->startOfDay();
        $month = now()->startOfMonth();

        $lowStock = Product::query()
            ->with('category')
            ->where('stock', '<=', self::LOW_STOCK_THRESHOLD)
            ->orderBy('stock')
            ->orderBy('name')
            ->get();

        $bestSelling = Product::query()
            ->whereHas('orders')
            ->withSum('orders', 'quantity')
            ->orderByDesc('orders_sum_quantity')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'salesToday' => (float) Order::query()->where('created_at', '>=', $today)->sum('total_price'),
            'salesMonth' => (float) Order::query()->where('created_at', '>=', $month)->sum('total_price'),
            'orderCount' => Order::count(),
            'productCount' => Product::count(),
            'lowStock' => $lowStock,
            'bestSelling' => $bestSelling,
            'lowStockThreshold' => self::LOW_STOCK_THRESHOLD,
        ]);
    }
}
