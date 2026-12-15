@extends('layouts.app')

@section('title', 'Checkout - BAUST Canteen')

@section('content')
<h1>Checkout</h1>
<div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; align-items:start;">
    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
        <h3 style="margin-top:0;">Order Summary</h3>
        <ul style="list-style:none; padding:0; margin:0 0 16px;">
            @foreach($items as $item)
                <li style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f1f5f9;">
                    <span>{{ $item['food']->food_name }} × {{ $item['quantity'] }}</span>
                    <strong>৳{{ number_format($item['subtotal'], 2) }}</strong>
                </li>
            @endforeach
        </ul>
        <div style="display:flex; justify-content:space-between; font-size:1.1rem;">
            <strong>Total</strong>
            <strong>৳{{ number_format($total, 2) }}</strong>
        </div>
    </div>

    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
        <h3 style="margin-top:0;">Order Type</h3>
        <form action="{{ route('user.checkout.store') }}" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="display:block; margin-bottom:6px;">
                    <input type="radio" name="order_type" value="Normal" checked onchange="togglePreorder(false)"> Normal Order (Prepare Now)
                </label>
                <label style="display:block;">
                    <input type="radio" name="order_type" value="Pre-order" onchange="togglePreorder(true)"> Pre-order (Schedule Pickup)
                </label>
            </div>
            <div id="preorder-fields" style="display:none; margin-bottom:16px;">
                <div style="margin-bottom:10px;">
                    <label for="pickup_date" style="display:block; margin-bottom:4px;">Pickup Date</label>
                    <input type="date" id="pickup_date" name="pickup_date" min="{{ date('Y-m-d') }}" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
                </div>
                <div>
                    <label for="pickup_time" style="display:block; margin-bottom:4px;">Pickup Time</label>
                    <input type="time" id="pickup_time" name="pickup_time" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
                </div>
            </div>
            <button type="submit" class="btn" style="width:100%;">Place Order</button>
        </form>
    </div>
</div>

<script>
function togglePreorder(show) {
    document.getElementById('preorder-fields').style.display = show ? 'block' : 'none';
}
</script>
@endsection
