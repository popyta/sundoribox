<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // Show Cart Page
    public function index()
    {
        $cart = session()->get('cart', []); // Always return array
        return view('cart.index', compact('cart'));
    }

    // Add Product to Cart
    public function add(Request $request, $id)
    {
        $quantity = $request->quantity ?? 1;
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])){
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'name'     => $product->name,
                'price'    => $product->price,
                'image'    => $product->image,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'count'   => array_sum(array_column($cart,'quantity')),
        ]);
    }

    // Update Cart Quantity
    public function update(Request $request)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$request->id])){
            $cart[$request->id]['quantity'] = max(1, $request->quantity); // Minimum 1
            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'count'   => array_sum(array_column($cart,'quantity')),
        ]);
    }

    // Remove Product from Cart
    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$request->id])){
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'count'   => $cart ? array_sum(array_column($cart,'quantity')) : 0,
        ]);
    }
}