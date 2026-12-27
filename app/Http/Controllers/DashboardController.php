<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $validOrders = Order::query()->whereNotIn('status', ['cancelled', 'refunded']);

        $stats = [
            'total_revenue'   => (float) (clone $validOrders)->sum('total_amount'),
            'monthly_revenue' => (float) (clone $validOrders)
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount'),
            'total_orders'    => Order::count(),
            'pending_orders'  => Order::where('status', 'pending')->count(),
            'total_users'     => User::count(),
            'total_products'  => Product::count(),
            'low_stock'       => ProductVariant::where('stock', '<=', 5)->count(),
            'total_reviews'   => Review::where('is_approved', true)->count(),
            'avg_rating'      => round((float) (Review::where('is_approved', true)->avg('rating') ?? 0), 1),
        ];

        // Doanh thu 7 ngày gần nhất
        $dailyRows = Order::query()
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw("DATE(created_at) as date_key, SUM(total_amount) as revenue, COUNT(*) as orders_count")
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('date_key');

        $dailyChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $dailyChart[] = [
                'label'   => $date->format('d/m'),
                'revenue' => (float) ($dailyRows[$key]->revenue ?? 0),
                'orders'  => (int) ($dailyRows[$key]->orders_count ?? 0),
            ];
        }

        // Top 5 sản phẩm bán chạy từ đơn hàng thật
        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->selectRaw('products.id, products.name, SUM(order_items.quantity) as total_sold, SUM(order_items.total_price) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $recentOrders = Order::query()
            ->withCount('items')
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'dailyChart',
            'topProducts',
            'recentOrders'
        ));
    }
}
