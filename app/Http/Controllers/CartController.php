<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->carts()
            ->with('product')
            ->get()
            ->filter(fn ($item) => $item->product); // abaikan produk yang sudah dihapus admin

        $totalPrice = $items->sum(fn ($item) => $item->product->price * $item->quantity);
        $totalWeight = $items->sum(fn ($item) => $item->product->weight_gram * $item->quantity);

        return view('cart.index', compact('items', 'totalPrice', 'totalWeight'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $product = Product::where('is_active', true)->findOrFail($data['product_id']);

        $cart = $request->user()->carts()->firstOrNew(['product_id' => $product->id]);
        $newQuantity = ($cart->exists ? $cart->quantity : 0) + $data['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors([
                'quantity' => 'Jumlah melebihi stok yang tersedia (' . $product->stock . ').',
            ]);
        }

        $cart->quantity = $newQuantity;
        $cart->save();

        return redirect()->route('cart.index')->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart)
    {
        abort_unless($cart->user_id === $request->user()->id, 403);
        abort_if(! $cart->product, 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        if ($data['quantity'] > $cart->product->stock) {
            return back()->withErrors([
                'quantity' => 'Jumlah melebihi stok yang tersedia (' . $cart->product->stock . ').',
            ]);
        }

        $cart->update(['quantity' => $data['quantity']]);

        return back()->with('status', 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, Cart $cart)
    {
        abort_unless($cart->user_id === $request->user()->id, 403);

        $cart->delete();

        return back()->with('status', 'Item dihapus dari keranjang.');
    }
}