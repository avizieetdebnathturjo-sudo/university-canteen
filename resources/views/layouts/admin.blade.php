<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - BAUST Canteen')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="navbar" style="background:#1e293b;">
    <div class="container nav-inner">
        <a href="{{ route('admin.dashboard') }}" class="brand" style="color:#fff;">CU UVI Admin</a>
        <nav class="nav-links">
            <a href="{{ route('admin.dashboard') }}" style="color:#e2e8f0;">Dashboard</a>
            <a href="{{ route('admin.foods.index') }}" style="color:#e2e8f0;">Manage Food</a>
            <a href="{{ route('admin.foods.create') }}" style="color:#e2e8f0;">Add Food</a>
            <a href="{{ route('admin.orders.index') }}" style="color:#e2e8f0;">Manage Orders</a>
            <a href="{{ route('home') }}" style="color:#94a3b8;">View Site</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline" style="color:#fff; border-color:#475569;">Logout</button>
            </form>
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
        <p>&copy; {{ date('Y') }} BAUST Canteen Admin Panel</p>
    </div>
</footer>
</body>
</html>
