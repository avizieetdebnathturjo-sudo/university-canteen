<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $recentOrders = $user->orders()->with('items.food')->latest()->take(5)->get();
        $totalOrders = $user->orders()->count();
        $pendingOrders = $user->orders()->whereIn('order_status', ['Pending', 'Confirmed', 'Preparing', 'Ready for Pickup'])->count();

        return view('user.dashboard', compact('user', 'recentOrders', 'totalOrders', 'pendingOrders'));
    }
}
