@extends('layouts.app')

@section('title', 'My Orders - BAUST Canteen')

@section('content')
<h1>My Orders</h1>
@if($orders->isEmpty())
    <p>You have no orders yet. <a href="{{ route('menu') }}">Order something delicious!</a></p>
@else
    @foreach($orders as $order)
        <div style="border:1px solid #e2e8f0; border-radius:10px; padding:16px; background:#fff; margin-bottom:16px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <div>
                    <strong>Order #{{ $order->id }}</strong>
                    <span style="color:#64748b; font-size:0.9rem; margin-left:8px;">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <span class="badge" style="padding:4px 10px; border-radius:12px; background:#e0f2fe; color:#0369a1; font-size:0.85rem;">
                    {{ $order->order_status }}
                </span>
            </div>
            <p style="margin:0 0 10px; font-size:0.9rem; color:#475569;">
                Type: <strong>{{ $order->order_type }}</strong>
                @if($order->order_type === 'Pre-order' && $order->pickup_date)
                    | Pickup: {{ $order->pickup_date }} at {{ $order->pickup_time }}
                @endif
            </p>
            <ul style="margin:0 0 10px; padding-left:18px;">
                @foreach($order->items as $item)
                    <li>{{ $item->food->food_name ?? 'Item' }} × {{ $item->quantity }} — ৳{{ number_format($item->price * $item->quantity, 2) }}</li>
                @endforeach
            </ul>
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <strong>Total: ৳{{ number_format($order->total_amount, 2) }}</strong>
                @if($order->order_status === 'Ready for Pickup')
                    <form action="{{ route('user.orders.receive', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-green">Order Received</button>
                    </form>
                @endif
            </div>
        </div>
    @endforeach
@endif
@endsection
