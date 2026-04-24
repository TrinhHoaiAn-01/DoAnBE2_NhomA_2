<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $cart = collect(session('cart', []));

        if ($cart->isEmpty() && ! session()->has('last_order_id')) {
            return to_route('cart.index')->withErrors(['cart' => 'Giỏ hàng đang trống, chưa thể đặt hàng.']);
        }

        return view('checkout.show', [
            'items' => $cart,
            'subtotal' => $cart->sum(fn (array $item): int => $item['quantity'] * $item['price']),
            'shippingFee' => $cart->isEmpty() ? 0 : 18000,
            'lastOrder' => session('last_order_id')
                ? Order::query()->with('items')->find(session('last_order_id'))
                : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = collect(session('cart', []));

        if ($cart->isEmpty()) {
            return to_route('cart.index')->withErrors(['cart' => 'Giỏ hàng đang trống, chưa thể đặt hàng.']);
        }

        $sessionCart = session('cart', []);

        foreach ($cart as $item) {
            $product = Product::query()->find($item['product_id']);

            if (! $product || $product->stock === 0) {
                unset($sessionCart[$item['product_id']]);
                session(['cart' => $sessionCart]);

                return to_route('cart.index')->withErrors([
                    'cart' => 'Có sản phẩm đã hết hàng. Giỏ hàng đã được cập nhật lại.',
                ]);
            }

            if ($product->stock < $item['quantity']) {
                $sessionCart[$item['product_id']]['quantity'] = $product->stock;
                session(['cart' => $sessionCart]);

                return to_route('cart.index')->withErrors([
                    'cart' => 'Tồn kho vừa thay đổi. Vui lòng kiểm tra lại giỏ hàng trước khi đặt.',
                ]);
            }
        }

        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string'],
            'payment_method' => ['required', 'in:cod,bank'],
        ]);

        $subtotal = $cart->sum(fn (array $item): int => $item['quantity'] * $item['price']);
        $shippingFee = 18000;

        $order = DB::transaction(function () use ($request, $data, $cart, $subtotal, $shippingFee): Order {
            $order = Order::query()->create([
                'user_id' => $request->user()->id,
                'order_number' => 'NM'.now()->format('ymdHis').strtoupper(Str::random(2)),
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'note' => $data['note'] ?? null,
                'payment_method' => $data['payment_method'],
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
            ]);

            foreach ($cart as $item) {
                $product = Product::query()->findOrFail($item['product_id']);

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'line_total' => $item['quantity'] * $item['price'],
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        session()->forget('cart');
        session(['last_order_id' => $order->id]);

        return to_route('checkout.show')->with('status', 'Đã tạo đơn hàng thành công.');
    }
}
