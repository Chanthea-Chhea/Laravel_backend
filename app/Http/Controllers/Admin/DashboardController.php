<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $orders = Order::all();
        
        // Order status distribution
        $statusStats = [
            'pending' => $orders->where('status', 'pending')->count(),
            'completed' => $orders->where('status', 'completed')->count(),
            'cancelled' => $orders->where('status', 'cancelled')->count(),
        ];
        
        // Weekly data (current week: Monday to Sunday)
        $weeklyOrders = [];
        $weeklySales = [];
        $startOfWeek = now()->startOfWeek(\Carbon\Carbon::MONDAY);
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $dateString = $date->format('Y-m-d');
            $label = $date->format('l'); // Monday, Tuesday, etc.
            $weeklyOrders[$label] = Order::whereDate('created_at', $dateString)->count();
            $weeklySales[$label] = Order::whereDate('created_at', $dateString)->sum('total');
        }
        
        // Monthly data (last 12 months by abbreviated month name)
        $monthlyOrders = [];
        $monthlySales = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $label = $date->format('M'); // Jan, Feb, Mar, etc.
            $monthlyOrders[$label] = Order::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            $monthlySales[$label] = Order::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');
        }
        
        // Yearly data (last 5 years)
        $yearlyOrders = [];
        $yearlySales = [];
        for ($i = 4; $i >= 0; $i--) {
            $year = now()->subYears($i)->year;
            $label = (string) $year;
            $yearlyOrders[$label] = Order::whereYear('created_at', $year)->count();
            $yearlySales[$label] = Order::whereYear('created_at', $year)->sum('total');
        }
        
        return view('admin.dashboard', [
            'categories' => Category::count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'users' => User::where('is_admin', false)->count(),
            'sales' => Order::sum('total'),
            'latestOrders' => Order::latest()->take(5)->get(),
            'statusStats' => $statusStats,
            'weeklyOrders' => $weeklyOrders,
            'weeklySales' => $weeklySales,
            'monthlyOrders' => $monthlyOrders,
            'monthlySales' => $monthlySales,
            'yearlyOrders' => $yearlyOrders,
            'yearlySales' => $yearlySales,
        ]);
    }
}
