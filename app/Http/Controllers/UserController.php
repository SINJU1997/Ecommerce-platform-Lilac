<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(4)->get();

        $cartItems = session()->get('cart', []);

        $cartCount = count($cartItems);

        return view('welcome', compact('products', 'cartItems', 'cartCount'));
    }

    public function all(Request $request)
    {
        $query = Product::query();

        // 🔹 Price filter (slider max price)
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // 🔹 Availability filter
        if ($request->availability === 'in_stock') {
            $query->where('stock_quantity', '>', 0);
        }

        if ($request->availability === 'out_of_stock') {
            $query->where('stock_quantity', '=', 0);
        }

        $products = $query->latest()
            ->paginate(8)
            ->appends(request()->query());
        // keep filters on pagination

        return view('all-products', compact('products'));
    }


    public function create()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        return redirect()->back()->with('success', 'Registration successful!');
    }
}
