@extends('layouts.app')

@section('title', 'Menu - BAUST Canteen')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
    <h1 style="margin:0;">Canteen Menu</h1>
    <form action="{{ route('menu') }}" method="GET" style="display:flex; gap:8px;">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search food..." class="form-control" style="padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px;">
        <button type="submit" class="btn btn-sm">Search</button>
        @if($search !== '')
            <a href="{{ route('menu') }}" class="btn btn-sm btn-outline">Clear</a>
        @endif
    </form>
</div>

<div class="grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:20px;">
    @forelse($foods as $food)
        <div class="card" style="border:1px solid #e2e8f0; border-radius:10px; padding:16px; background:#fff; opacity:{{ $food->availability === 'Unavailable' ? '0.65' : '1' }};">
            <img src="{{ $food->image_url }}" alt="{{ $food->food_name }}" style="width:100%; height:160px; object-fit:contain; margin-bottom:12px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                <h3 style="margin:0;">{{ $food->food_name }}</h3>
                <span class="badge" style="font-size:0.75rem; padding:2px 8px; border-radius:12px; background:{{ $food->availability === 'Available' ? '#dcfce7' : '#fee2e2' }}; color:{{ $food->availability === 'Available' ? '#166534' : '#991b1b' }};">
                    {{ $food->availability }}
                </span>
            </div>
            <p style="color:#64748b; font-size:0.9rem; margin:0 0 12px;">{{ $food->description }}</p>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <strong style="font-size:1.1rem;">৳{{ number_format($food->price, 2) }}</strong>
                @if($food->availability === 'Available')
                    @auth
                        @if(auth()->user()->role === 'user')
                            <form action="{{ route('user.cart.add', $food) }}" method="POST" style="display:flex; gap:6px; align-items:center;">
                                @csrf
                                <input type="number" name="quantity" value="1" min="1" max="20" style="width:52px; padding:4px; border:1px solid #cbd5e1; border-radius:4px;">
                                <button type="submit" class="btn btn-sm">Add</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm">Login to Order</a>
                    @endauth
                @else
                    <span style="color:#991b1b; font-size:0.85rem;">Out of stock</span>
                @endif
            </div>
        </div>
    @empty
        <p>No food items matched your search.</p>
    @endforelse
</div>
@endsection
