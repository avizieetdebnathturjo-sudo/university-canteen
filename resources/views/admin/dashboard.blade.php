@extends('layouts.admin')

@section('title', 'Admin Dashboard - BAUST Canteen')

@section('content')
<h1>Admin Dashboard</h1>
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:16px; margin:20px 0 32px;">
    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
        <div style="color:#64748b; font-size:0.9rem;">Total Foods</div>
        <div style="font-size:1.8rem; font-weight:700;">{{ $totalFoods }}</div>
    </div>
    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
        <div style="color:#64748b; font-size:0.9rem;">Total Orders</div>
        <div style="font-size:1.8rem; font-weight:700;">{{ $totalOrders }}</div>
    </div>
    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
        <div style="color:#64748b; font-size:0.9rem;">Pending Orders</div>
        <div style="font-size:1.8rem; font-weight:700; color:#d97706;">{{ $pendingOrders }}</div>
    </div>
    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
        <div style="color:#64748b; font-size:0.9rem;">Students</div>
        <div style="font-size:1.8rem; font-weight:700;">{{ $totalStudents }}</div>
    </div>
    <div style="padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
        <div style="color:#64748b; font-size:0.9rem;">Completed Revenue</div>
        <div style="font-size:1.8rem; font-weight:700; color:#16a34a;">৳{{ number_format($totalRevenue, 2) }}</div>
    </div>
</div>

<h2>Recent Orders</h2>
<table style="width:100%; border-collapse:collapse; background:#fff; border:1px solid #e2e8f0;">
    <thead>
        <tr style="background:#f8fafc; text-align:left;">
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Order #</th>
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Student</th>
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Type</th>
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Total</th>
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($recentOrders as $order)
            <tr>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0;">#{{ $order->id }}</td>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $order->user->name ?? 'N/A' }}</td>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $order->order_type }}</td>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0;">৳{{ number_format($order->total_amount, 2) }}</td>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $order->order_status }}</td>
            </tr>
        @empty
            <tr><td colspan="5" style="padding:12px;">No orders yet.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
