<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->with('items.food')->latest()->get();

        return view('user.my_orders', compact('orders'));
    }

    public function markReceived(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->order_status !== 'Ready for Pickup') {
            return back()->with('error', 'Only orders that are Ready for Pickup can be marked as received.');
        }

        $order->update(['order_status' => 'Completed']);

        return back()->with('success', "Order #{$order->id} marked as received and completed!");
    }
}
