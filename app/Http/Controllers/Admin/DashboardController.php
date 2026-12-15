<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFoods = Food::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('order_status', 'Pending')->count();
        $totalStudents = User::where('role', 'user')->count();
        $totalRevenue = Order::where('order_status', 'Completed')->sum('total_amount');
        $recentOrders = Order::with(['user', 'items.food'])->latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'totalFoods',
            'totalOrders',
            'pendingOrders',
            'totalStudents',
            'totalRevenue',
            'recentOrders'
        ));
    }
}
