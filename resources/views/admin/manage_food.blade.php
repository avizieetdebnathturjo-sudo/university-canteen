@extends('layouts.admin')

@section('title', 'Manage Food - BAUST Canteen')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1 style="margin:0;">Manage Food Items</h1>
    <a href="{{ route('admin.foods.create') }}" class="btn">+ Add Food</a>
</div>

<table style="width:100%; border-collapse:collapse; background:#fff; border:1px solid #e2e8f0;">
    <thead>
        <tr style="background:#f8fafc; text-align:left;">
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Image</th>
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Name</th>
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Price</th>
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Availability</th>
            <th style="padding:12px; border-bottom:1px solid #e2e8f0;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($foods as $food)
            <tr>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0;">
                    <img src="{{ $food->image_url }}" alt="{{ $food->food_name }}" style="width:48px; height:48px; object-fit:contain;">
                </td>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $food->food_name }}</td>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0;">৳{{ number_format($food->price, 2) }}</td>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0;">{{ $food->availability }}</td>
                <td style="padding:12px; border-bottom:1px solid #e2e8f0; display:flex; gap:8px;">
                    <a href="{{ route('admin.foods.edit', $food) }}" class="btn btn-sm btn-outline">Edit</a>
                    <form action="{{ route('admin.foods.destroy', $food) }}" method="POST" onsubmit="return confirm('Delete this food item?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
