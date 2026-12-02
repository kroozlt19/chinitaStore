<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $salesStatuses = ['paid', 'preparing', 'shipped', 'delivered'];

        $totalSales = Order::whereIn('status', $salesStatuses)->sum('total');
        $ordersCount = Order::count();
        $pendingCount = Order::where('status', 'pending')->count();
        $customersCount = User::whereDoesntHave('roles', fn ($query) => $query->where('name', 'admin'))->count();
        $productsCount = Product::count();

        $statusCounts = Order::select('status', DB::raw('count(*) as status_total'))
            ->groupBy('status')
            ->pluck('status_total', 'status');

        $recentOrders = Order::latest()->take(6)->get();

        $lowStock = Product::active()
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        $salesByDay = [];
        $start = now()->subDays(6)->startOfDay();

        $dailyTotals = Order::whereIn('status', $salesStatuses)
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, SUM(total) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $salesByDay[] = [
                'label' => $date->translatedFormat('D d'),
                'total' => (float) ($dailyTotals[$key] ?? 0),
            ];
        }

        $maxDaily = max(1, collect($salesByDay)->max('total'));

        return view('admin.dashboard', compact(
            'totalSales',
            'ordersCount',
            'pendingCount',
            'customersCount',
            'productsCount',
            'statusCounts',
            'recentOrders',
            'lowStock',
            'salesByDay',
            'maxDaily'
        ));
    }
}
