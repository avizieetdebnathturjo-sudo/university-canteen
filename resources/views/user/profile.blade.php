@extends('layouts.app')

@section('title', 'Profile - BAUST Canteen')

@section('content')
<div style="max-width:480px; margin:20px auto; padding:24px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
    <h2 style="margin-top:0;">My Profile</h2>
    <form action="{{ route('user.profile.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div style="margin-bottom:14px;">
            <label for="name" style="display:block; margin-bottom:4px;">Full Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block; margin-bottom:4px;">Email</label>
            <input type="email" value="{{ $user->email }}" disabled style="width:100%; padding:8px; border:1px solid #e2e8f0; border-radius:6px; background:#f8fafc;">
        </div>
        <div style="margin-bottom:14px;">
            <label for="password" style="display:block; margin-bottom:4px;">New Password (leave blank to keep current)</label>
            <input type="password" id="password" name="password" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <div style="margin-bottom:18px;">
            <label for="password_confirmation" style="display:block; margin-bottom:4px;">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <button type="submit" class="btn">Update Profile</button>
    </form>
</div>
@endsection
