<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', '');
        $query = Order::with(['user', 'items.food'])->latest();

        if ($status !== '' && in_array($status, Order::STATUSES, true)) {
            $query->where('order_status', $status);
        }

        $orders = $query->get();
        $statuses = ['Pending', 'Confirmed', 'Ready for Pickup', 'Completed', 'Cancelled'];

        return view('admin.manage_orders', compact('orders', 'statuses', 'status'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $allowedTransitions = [
            'Pending' => ['Confirmed', 'Cancelled'],
            'Confirmed' => ['Ready for Pickup', 'Cancelled'],
        ];

        $allowedNext = $allowedTransitions[$order->order_status] ?? [];

        $data = $request->validate([
            'order_status' => ['required', 'in:' . implode(',', $allowedNext)],
        ]);

        $order->update(['order_status' => $data['order_status']]);

        return back()->with('success', "Order #{$order->id} updated to {$data['order_status']}.");
    }
}
