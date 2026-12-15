<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::latest()->get();

        return view('admin.manage_food', compact('foods'));
    }

    public function create()
    {
        return view('admin.add_food');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'food_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'availability' => ['required', 'in:Available,Unavailable'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $filename);
            $data['image'] = $filename;
        }

        Food::create($data);

        return redirect()->route('admin.foods.index')->with('success', 'Food item added successfully.');
    }

    public function edit(Food $food)
    {
        return view('admin.edit_food', compact('food'));
    }

    public function update(Request $request, Food $food)
    {
        $data = $request->validate([
            'food_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'availability' => ['required', 'in:Available,Unavailable'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $filename);
            $data['image'] = $filename;
        }

        $food->update($data);

        return redirect()->route('admin.foods.index')->with('success', 'Food item updated successfully.');
    }

    public function destroy(Food $food)
    {
        if ($food->orderItems()->exists()) {
            return back()->with('error', 'Cannot delete food item because it is used in existing orders.');
        }

        $food->delete();

        return redirect()->route('admin.foods.index')->with('success', 'Food item deleted.');
    }
}
