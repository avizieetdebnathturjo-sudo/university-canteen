<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $foods = Food::where('availability', 'Available')->latest()->take(6)->get();

        return view('home', compact('foods'));
    }

    public function menu(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = Food::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('food_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $foods = $query->orderBy('availability', 'asc')->orderBy('food_name', 'asc')->get();

        return view('menu', compact('foods', 'search'));
    }
}
