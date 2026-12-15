@extends('layouts.admin')

@section('title', 'Edit Food - BAUST Canteen')

@section('content')
<div style="max-width:520px; margin:20px auto; padding:24px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
    <h2 style="margin-top:0;">Edit Food Item</h2>
    <form action="{{ route('admin.foods.update', $food) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div style="margin-bottom:14px;">
            <label for="food_name" style="display:block; margin-bottom:4px;">Food Name</label>
            <input type="text" id="food_name" name="food_name" value="{{ old('food_name', $food->food_name) }}" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <div style="margin-bottom:14px;">
            <label for="description" style="display:block; margin-bottom:4px;">Description</label>
            <textarea id="description" name="description" rows="3" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">{{ old('description', $food->description) }}</textarea>
        </div>
        <div style="margin-bottom:14px;">
            <label for="price" style="display:block; margin-bottom:4px;">Price (৳)</label>
            <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $food->price) }}" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <div style="margin-bottom:14px;">
            <label for="availability" style="display:block; margin-bottom:4px;">Availability</label>
            <select id="availability" name="availability" style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
                <option value="Available" {{ old('availability', $food->availability) === 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Unavailable" {{ old('availability', $food->availability) === 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
            </select>
        </div>
        <div style="margin-bottom:18px;">
            <label for="image" style="display:block; margin-bottom:4px;">Replace Image (optional)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn">Update Food</button>
        <a href="{{ route('admin.foods.index') }}" class="btn btn-outline">Cancel</a>
    </form>
</div>
@endsection
