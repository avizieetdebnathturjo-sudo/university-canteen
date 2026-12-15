<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BAUST Canteen')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="navbar">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand">BAUST Canteen</a>
        <nav class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('menu') }}">Menu</a>
            @auth
                @if(auth()->user()->role === 'user')
                    @php $cartCount = array_sum(session('cart', [])); @endphp
                    <a href="{{ route('user.cart') }}">Cart ({{ $cartCount }})</a>
                    <a href="{{ route('user.orders') }}">My Orders</a>
                    <a href="{{ route('user.dashboard') }}">Dashboard</a>
                    <a href="{{ route('user.profile') }}">Profile</a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
                @endif
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm">Register</a>
                <a href="{{ route('admin.login') }}">Admin</a>
            @endauth
        </nav>
    </div>
</header>

<main class="container" style="padding: 24px 0; min-height: 75vh;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <p>&copy; {{ date('Y') }} BAUST Canteen, Saidpur.</p>
    </div>
</footer>
</body>
</html>
