<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = collect(session('cart', []));
        $subtotal = $cart->sum(fn (array $item): int => $item['quantity'] * $item['price']);

        return view('cart.index', [
            'items' => $cart,
            'subtotal' => $subtotal,
            'shippingFee' => $cart->isEmpty() ? 0 : 18000,
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        if (! $product->is_active || $product->stock === 0) {
            return back()->withErrors(['cart' => 'San pham hien khong san sang de mua.']);
        }

        $cart = session('cart', []);
        $currentQty = $cart[$product->id]['quantity'] ?? 0;
        $quantity = min($currentQty + max(1, $request->integer('quantity', 1)), $product->stock);

        $cart[$product->id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => (int) $product->price,
            'stock' => $product->stock,
            'image_url' => $product->image_url,
            'quantity' => $quantity,
        ];

        session(['cart' => $cart]);

        return to_route('cart.index')->with('status', 'Da them san pham vao gio hang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session('cart', []);

        if (! isset($cart[$product->id])) {
            return to_route('cart.index');
        }

        if ($product->stock === 0) {
            unset($cart[$product->id]);
            session(['cart' => $cart]);

            return to_route('cart.index')->withErrors(['cart' => 'San pham da het hang va duoc go khoi gio hang.']);
        }

        $cart[$product->id]['quantity'] = min($data['quantity'], $product->stock);
        session(['cart' => $cart]);

        return to_route('cart.index')->with('status', 'Da cap nhat so luong san pham.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return to_route('cart.index')->with('status', 'Da xoa san pham khoi gio hang.');
    }
}
