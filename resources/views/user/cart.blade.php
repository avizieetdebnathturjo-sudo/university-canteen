@extends('layouts.app')

@section('title', 'My Cart - BAUST Canteen')

@section('content')
<h1>Your Cart</h1>

@if(empty($items))
    <p>Your cart is empty. <a href="{{ route('menu') }}">Browse the menu</a> to add items.</p>
@else
    <table style="width:100%; border-collapse:collapse; background:#fff; border:1px solid #e2e8f0; margin-bottom:20px;">
        <thead>
            <tr style="background:#f8fafc; text-align:left;">
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Food</th>
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Price</th>
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Quantity</th>
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Subtotal</th>
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $item['food']->food_name }}</td>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">৳{{ number_format($item['food']->price, 2) }}</td>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">
                        <form action="{{ route('user.cart.update', $item['food']) }}" method="POST" style="display:flex; gap:6px; align-items:center;">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="20" style="width:60px; padding:4px; border:1px solid #cbd5e1; border-radius:4px;">
                            <button type="submit" class="btn btn-sm btn-outline">Update</button>
                        </form>
                    </td>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">৳{{ number_format($item['subtotal'], 2) }}</td>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">
                        <form action="{{ route('user.cart.remove', $item['food']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h3>Total: ৳{{ number_format($total, 2) }}</h3>
        <a href="{{ route('user.checkout') }}" class="btn">Proceed to Checkout</a>
    </div>
@endif
@endsection
