<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        return view('admin.orders.index', [
            'orders' => Order::query()
                ->with(['user', 'items'])
                ->when($status !== '', function ($query) use ($status): void {
                    $query->where('status', $status);
                })
                ->latest()
                ->get(),
            'editing' => $request->filled('order')
                ? Order::query()->with('items')->find($request->integer('order'))
                : null,
            'status' => $status,
            'pendingCount' => Order::query()->where('status', 'pending')->count(),
            'shippingCount' => Order::query()->where('status', 'shipping')->count(),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,shipping,completed,cancelled'],
            'note' => ['nullable', 'string'],
        ]);

        $order->update([
            'status' => $data['status'],
            'note' => $data['note'] ?? $order->note,
        ]);

        ActivityLogger::log($request->user(), 'update_order', 'order', $order->id, 'Cap nhat don '.$order->order_number.' sang '.$order->status);

        return to_route('admin.orders.index')->with('status', 'Da cap nhat trang thai don hang.');
    }
}
