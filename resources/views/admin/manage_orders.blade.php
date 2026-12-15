@extends('layouts.admin')

@section('title', 'Manage Orders - BAUST Canteen')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <h1 style="margin:0;">Manage Orders</h1>
    <form action="{{ route('admin.orders.index') }}" method="GET" style="display:flex; gap:8px;">
        <select name="status" style="padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
            <option value="">All Statuses</option>
            @foreach($statuses as $st)
                <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm">Filter</button>
    </form>
</div>

@forelse($orders as $order)
    <div style="border:1px solid #e2e8f0; border-radius:10px; padding:16px; background:#fff; margin-bottom:16px;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:10px;">
            <div>
                <strong>Order #{{ $order->id }}</strong> — {{ $order->user->name ?? 'Unknown' }} ({{ $order->user->email ?? '' }})
                <div style="color:#64748b; font-size:0.85rem;">
                    {{ $order->created_at->format('M d, Y h:i A') }} | {{ $order->order_type }}
                    @if($order->order_type === 'Pre-order' && $order->pickup_date)
                        | Pickup: {{ $order->pickup_date }} at {{ $order->pickup_time }}
                    @endif
                </div>
            </div>
            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                <span style="padding:4px 10px; border-radius:12px; background:#f1f5f9; color:#334155; font-size:0.85rem; font-weight:600;">
                    {{ $order->order_status }}
                </span>
                @if($order->order_status === 'Pending')
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="order_status" value="Confirmed">
                        <button type="submit" class="btn btn-sm btn-green">Confirm</button>
                    </form>
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="order_status" value="Cancelled">
                        <button type="submit" class="btn btn-sm btn-red">Cancel</button>
                    </form>
                @elseif($order->order_status === 'Confirmed')
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="order_status" value="Ready for Pickup">
                        <button type="submit" class="btn btn-sm">Ready for Pickup</button>
                    </form>
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="order_status" value="Cancelled">
                        <button type="submit" class="btn btn-sm btn-red">Cancel</button>
                    </form>
                @elseif($order->order_status === 'Ready for Pickup')
                    <span style="color:#64748b; font-size:0.85rem;">Waiting for student to receive</span>
                @endif
            </div>
        </div>
        <ul style="margin:0 0 8px; padding-left:18px;">
            @foreach($order->items as $item)
                <li>{{ $item->food->food_name ?? 'Item' }} × {{ $item->quantity }} — ৳{{ number_format($item->price * $item->quantity, 2) }}</li>
            @endforeach
        </ul>
        <strong>Total: ৳{{ number_format($order->total_amount, 2) }}</strong>
    </div>
@empty
    <p>No orders found.</p>
@endforelse
@endsection
