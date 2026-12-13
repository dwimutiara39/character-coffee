<?php

namespace App\Http\Controllers;

use App\Events\OrderStatusUpdated;
use App\Models\Order;
use Illuminate\Http\Request;

class BaristaController extends Controller
{
    public function index()
    {
        $orders = Order::with(['table', 'items.product', 'items.modifiers'])
            ->whereIn('status', ['pending', 'preparing'])
            ->orderBy('created_at')
            ->get();

        return view('barista.index', [
            'title' => 'Barista Display (KDS)',
            'orders' => $orders,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validate = $request->validate([
            'status' => 'required|in:preparing,ready,completed',
        ]);

        $order->update(['status' => $validate['status']]);

        event(new OrderStatusUpdated($order->fresh()));

        return back()->withSuccess('Status pesanan ' . $order->order_number . ' diperbarui menjadi ' . ucfirst($validate['status']));
    }

    public function track(string $orderNumber)
    {
        $order = Order::with(['table', 'items.product', 'items.modifiers'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('orders.track', [
            'title' => 'Lacak Pesanan ' . $order->order_number,
            'order' => $order,
        ]);
    }
}
