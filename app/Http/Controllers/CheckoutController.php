<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    /**
     * Show checkout page with cart items
     */
    public function index()
    {
        $cart = session('cart', []);
        return view('checkout', compact('cart'));
    }

    /**
     * Place the order
     */
    public function placeOrder(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        // Calculate total price
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        // Create order
        $order = Order::create([
            'user_id' => auth()->id() ?? null, // null if guest
            'total' => $total,
            'status' => 'pending',
        ]);

        // Save each cart item
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'] ?? null,
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
            ]);
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }
}