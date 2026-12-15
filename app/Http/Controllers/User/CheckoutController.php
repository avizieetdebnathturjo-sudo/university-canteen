<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Your cart is empty.');
        }

        $foods = Food::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = [];
        $total = 0;

        foreach ($cart as $foodId => $qty) {
            if (isset($foods[$foodId])) {
                $food = $foods[$foodId];
                $subtotal = $food->price * $qty;
                $total += $subtotal;
                $items[] = [
                    'food' => $food,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return view('user.checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'order_type' => ['required', 'in:Normal,Pre-order'],
            'pickup_date' => ['nullable', 'required_if:order_type,Pre-order', 'date', 'after_or_equal:today'],
            'pickup_time' => ['nullable', 'required_if:order_type,Pre-order'],
        ]);

        $foods = Food::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $total = 0;

        foreach ($cart as $foodId => $qty) {
            if (!isset($foods[$foodId]) || $foods[$foodId]->availability !== 'Available') {
                return redirect()->route('user.cart')->with('error', 'One or more items in your cart are unavailable.');
            }
            $total += $foods[$foodId]->price * $qty;
        }

        DB::transaction(function () use ($data, $cart, $foods, $total) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => $total,
                'order_type' => $data['order_type'],
                'pickup_date' => $data['order_type'] === 'Pre-order' ? $data['pickup_date'] : null,
                'pickup_time' => $data['order_type'] === 'Pre-order' ? $data['pickup_time'] : null,
                'order_status' => 'Pending',
            ]);

            foreach ($cart as $foodId => $qty) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'food_id' => $foodId,
                    'quantity' => $qty,
                    'price' => $foods[$foodId]->price,
                ]);
            }
        });

        session()->forget('cart');

        return redirect()->route('user.orders')->with('success', 'Order placed successfully!');
    }
}
