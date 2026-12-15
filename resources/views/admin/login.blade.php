@extends('layouts.app')

@section('title', 'Admin Login - BAUST Canteen')

@section('content')
<div style="max-width:420px; margin:40px auto; padding:24px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
    <h2 style="margin-top:0;">Admin Login</h2>
    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf
        <div style="margin-bottom:14px;">
            <label for="email" style="display:block; margin-bottom:4px;">Admin Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <div style="margin-bottom:18px;">
            <label for="password" style="display:block; margin-bottom:4px;">Password</label>
            <input type="password" id="password" name="password" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <button type="submit" class="btn" style="width:100%;">Login as Admin</button>
    </form>
</div>
@endsection
