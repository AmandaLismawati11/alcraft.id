<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = Cart::with(['items.product', 'items.variant'])->where('user_id', $user->id)->first();

        // If cart is empty or doesn't exist, redirect to cart page
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout', compact('cart', 'user'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'delivery_method_selection' => 'required|in:shipping,cod',
            'whatsapp_number' => 'required|string|max:20',

            // Required only if shipping
            'address_detail' => 'exclude_if:delivery_method_selection,cod|required|string|max:255',
            'city' => 'exclude_if:delivery_method_selection,cod|required|string|max:100',
            'province' => 'exclude_if:delivery_method_selection,cod|required|string|max:100',
            'postal_code' => 'exclude_if:delivery_method_selection,cod|required|string|max:20',
            'shipping_phone' => 'exclude_if:delivery_method_selection,cod|nullable|string|max:20',

            'shipping' => 'nullable|in:on', // Checkbox/radio
            'payment_method' => 'nullable|string',
        ]);

        $user = Auth::user();
        $cart = Cart::with(['items.product', 'items.variant'])->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Calculate total
        $subtotal = $cart->items->sum(function ($item) {
            return ($item->variant ? $item->variant->price : $item->product->price) * $item->quantity;
        });
        $tax = $subtotal * 0.1;
        $total = $subtotal + $tax;

        // Create Order
        $order = \App\Models\Order::create([
            'user_id' => $user->id,
            'code' => 'ORD-' . strtoupper(uniqid()),
            'status' => 'pending', // default status
            'payment_status' => 'unpaid',
            'payment_method' => $request->payment_method ?? 'manual', // Default or from input
            'total_price' => $total,
            'shipping_price' => 0, // Simplified for now
            'shipping_address' => $request->address_detail . ', ' . $request->city . ', ' . $request->province . ' ' . $request->postal_code,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $request->shipping_phone ?? $request->whatsapp_number,
        ]);

        // Create Order Items
        foreach ($cart->items as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_variant_id' => $item->product_variant_id,
                'qty' => $item->quantity,
                'price' => $item->variant ? $item->variant->price : $item->product->price,
                'name' => $item->product->name,
                'variant_name' => $item->variant ? $item->variant->name : null,
            ]);
        }

        // clear cart
        $cart->items()->delete();
        $cart->delete();

        return redirect()->route('home')->with('success', 'Pesanan berhasil dibuat!');
    }
}
