@extends('layouts.app')

@section('title', 'Dashboard - BAUST Canteen')

@section('content')
<h1>Welcome, {{ $user->name }}</h1>
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin:20px 0 32px;">
    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
        <div style="color:#64748b; font-size:0.9rem;">Total Orders</div>
        <div style="font-size:1.8rem; font-weight:700;">{{ $totalOrders }}</div>
    </div>
    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
        <div style="color:#64748b; font-size:0.9rem;">Active Orders</div>
        <div style="font-size:1.8rem; font-weight:700;">{{ $pendingOrders }}</div>
    </div>
    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff; display:flex; align-items:center;">
        <a href="{{ route('menu') }}" class="btn">Order Food Now</a>
    </div>
</div>

<h2>Recent Orders</h2>
@if($recentOrders->isEmpty())
    <p>You haven't placed any orders yet. <a href="{{ route('menu') }}">Browse the menu</a>.</p>
@else
    <table style="width:100%; border-collapse:collapse; background:#fff; border:1px solid #e2e8f0;">
        <thead>
            <tr style="background:#f8fafc; text-align:left;">
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Order #</th>
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Type</th>
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Total</th>
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Status</th>
                <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentOrders as $order)
                <tr>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">#{{ $order->id }}</td>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $order->order_type }}</td>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">৳{{ number_format($order->total_amount, 2) }}</td>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $order->order_status }}</td>
                    <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
