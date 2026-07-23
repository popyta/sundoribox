<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    // Checkout page
    public function checkout()
    {
        $cart = Session::get('cart', []);
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        return view('checkout', compact('cart', 'total'));
    }

    // Place Order
    public function placeOrder(Request $request)
    {
        $orderNumber = rand(100000, 999999);

        // Payment success session set
        Session::put('payment_success', true);
        Session::put('order_number', $orderNumber);

        // Clear cart
        Session::forget('cart');

        // Redirect back to checkout page
        return redirect()->route('checkout');
    }
}