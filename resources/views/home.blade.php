@extends('layouts.app')

@section('title', 'Home - BAUST Canteen')

@section('content')
<section class="hero" style="display:block; text-align:center; padding:36px 20px; background:#f8fafc; color:#1e293b; border:1px solid #e2e8f0; border-radius:12px; margin-bottom:28px;">
    <h1>BAUST Canteen, Saidpur</h1>
    <p style="color:#475569; max-width:560px; margin:10px auto 20px;">
        Bangladesh Army University of Science and Technology (BAUST) — Saidpur Campus.
        Order fresh meals online and pick them up between classes.
    </p>
    <a href="{{ route('menu') }}" class="btn" style="background:var(--orange); color:#ffffff !important; border-color:var(--orange);">View Menu</a>
</section>

<h2 style="margin-bottom:16px;">Popular Today</h2>
<div class="grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:20px;">
    @forelse($foods as $food)
        <div class="card" style="border:1px solid #e2e8f0; border-radius:10px; padding:16px; background:#fff;">
            <img src="{{ $food->image_url }}" alt="{{ $food->food_name }}" style="width:100%; height:160px; object-fit:contain; margin-bottom:12px;">
            <h3 style="margin:0 0 6px;">{{ $food->food_name }}</h3>
            <p style="color:#64748b; font-size:0.9rem; margin:0 0 12px;">{{ $food->description }}</p>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <strong style="font-size:1.1rem;">৳{{ number_format($food->price, 2) }}</strong>
                @auth
                    @if(auth()->user()->role === 'user')
                        <form action="{{ route('user.cart.add', $food) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm">Add to Cart</button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm">Login to Order</a>
                @endauth
            </div>
        </div>
    @empty
        <p>No food items available right now.</p>
    @endforelse
</div>
@endsection
