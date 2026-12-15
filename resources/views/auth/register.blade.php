@extends('layouts.app')

@section('title', 'Student Register - BAUST Canteen')

@section('content')
<div style="max-width:420px; margin:40px auto; padding:24px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
    <h2 style="margin-top:0;">Create Student Account</h2>
    <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div style="margin-bottom:14px;">
            <label for="name" style="display:block; margin-bottom:4px;">Full Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <div style="margin-bottom:14px;">
            <label for="email" style="display:block; margin-bottom:4px;">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <div style="margin-bottom:14px;">
            <label for="password" style="display:block; margin-bottom:4px;">Password</label>
            <input type="password" id="password" name="password" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <div style="margin-bottom:18px;">
            <label for="password_confirmation" style="display:block; margin-bottom:4px;">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <button type="submit" class="btn" style="width:100%;">Register</button>
    </form>
    <p style="margin-top:16px; text-align:center; font-size:0.9rem;">
        Already have an account? <a href="{{ route('login') }}">Login here</a>
    </p>
</div>
@endsection
