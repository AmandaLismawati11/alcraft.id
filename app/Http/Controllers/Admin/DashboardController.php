<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Revenue
        $totalRevenue = Order::sum('total_price');

        // 2. New Orders (assuming 'pending' status)
        $newOrders = Order::where('status', 'pending')->count();

        // 3. Active Customers (assuming 'user' role)
        $activeCustomers = User::role('user')->count();

        // 4. Low Stock Items
        $lowStockItems = ProductVariant::where('stock', '<', 5)->count();

        // 5. Recent Orders
        $recentOrders = Order::with(['user', 'items.product', 'items.variant'])
            ->latest()
            ->take(5)
            ->get();

        // 6. Top Products (based on quantity sold)
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'products.name',
                'products.price',
                'products.image',
                DB::raw('SUM(order_items.qty) as total_sold')
            )
            ->groupBy('products.id', 'products.name', 'products.price', 'products.image')
            ->orderByDesc('total_sold')
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'newOrders',
            'activeCustomers',
            'lowStockItems',
            'recentOrders',
            'topProducts'
        ));
    }
}
