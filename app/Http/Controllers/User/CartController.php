<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $items = [];
        $total = 0;

        if (!empty($cart)) {
            $foods = Food::whereIn('id', array_keys($cart))->get()->keyBy('id');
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
        }

        return view('user.cart', compact('items', 'total'));
    }

    public function add(Request $request, Food $food)
    {
        if ($food->availability !== 'Available') {
            return back()->with('error', 'This item is currently unavailable.');
        }

        $qty = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);
        $cart[$food->id] = ($cart[$food->id] ?? 0) + $qty;
        session(['cart' => $cart]);

        return back()->with('success', "{$food->food_name} added to cart.");
    }

    public function update(Request $request, Food $food)
    {
        $qty = (int) $request->input('quantity', 1);
        $cart = session('cart', []);

        if ($qty <= 0) {
            unset($cart[$food->id]);
        } else {
            $cart[$food->id] = $qty;
        }

        session(['cart' => $cart]);

        return redirect()->route('user.cart')->with('success', 'Cart updated.');
    }

    public function remove(Food $food)
    {
        $cart = session('cart', []);
        unset($cart[$food->id]);
        session(['cart' => $cart]);

        return redirect()->route('user.cart')->with('success', 'Item removed from cart.');
    }
}
