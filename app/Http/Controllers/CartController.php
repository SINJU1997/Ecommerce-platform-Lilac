<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addToCart(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login to continue.');
        }

        $product = Product::findOrFail($id);

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->first();

        if ($cart) {
            $cart->quantity += 1;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $id,
                'quantity' => 1,
                'price' => $product->price,
            ]);
        }

        return back()->with('success', 'Product added to cart!');
    }

    public function updateCart(Request $request)
{
    $quantities = $request->input('quantities', []);

    foreach ($quantities as $cartId => $quantity) {
        $cartItem = Cart::with('product')->find($cartId);

        if ($cartItem && $cartItem->user_id == Auth::id()) {
            $quantity = min($quantity, $cartItem->product->stock_quantity);

            $cartItem->update(['quantity' => $quantity]);
        }
    }

    return redirect()->back()->with('success', 'Cart updated successfully!');
}
}
