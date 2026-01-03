<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with(['items.product', 'items.variant'])->where('user_id', Auth::id())->first();

        return view('cart', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'product_variant_id' => 'nullable|exists:product_variants,id',
        ]);

        $user = Auth::user();
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $request->product_id)
            ->where('product_variant_id', $request->product_variant_id)
            ->first();

        if ($existingItem) {
            $existingItem->increment('quantity', $request->quantity);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'product_variant_id' => $request->product_variant_id,
                'quantity' => $request->quantity,
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Product added to cart successfully!']);
        }

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        if ($request->wantsJson()) {
            // Calculate new totals
            $cart = $cartItem->cart;
            $cart->load('items.product', 'items.variant');

            $subtotal = $cart->items->sum(function ($item) {
                return ($item->variant ? $item->variant->price : $item->product->price) * $item->quantity;
            });
            $tax = $subtotal * 0.1;
            $total = $subtotal + $tax;

            // Calculate item price
            $itemPrice = $cartItem->variant ? $cartItem->variant->price : $cartItem->product->price;
            $itemTotal = $itemPrice * $cartItem->quantity;

            return response()->json([
                'message' => 'Cart updated successfully!',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'item_total' => $itemTotal,
                'quantity' => $cartItem->quantity
            ]);
        }

        return redirect()->back()->with('success', 'Cart updated successfully!');
    }

    public function destroy(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->back()->with('success', 'Item removed from cart!');
    }
}
