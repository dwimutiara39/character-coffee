<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    public function index()
    {
        return response()->json([
            'orders' => Order::with(['table', 'cashier', 'items.product', 'items.modifiers'])
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'table_id' => 'nullable|exists:tables,id',
            'customer_name' => 'required|string|max:255',
            'order_type' => 'required|in:dine_in,takeaway',
            'discount_amount' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string|max:500',
            'items.*.modifier_ids' => 'nullable|array',
            'items.*.modifier_ids.*' => 'exists:modifiers,id',
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi',
            'items.required' => 'Minimal harus ada 1 item pesanan',
        ]);

        $validate['cashier_id'] = auth()->id();

        $order = $this->orderService->createOrder($validate);

        return response()->json([
            'message' => 'Pesanan berhasil dibuat',
            'data' => $order,
        ], 201);
    }

    public function show(Order $order)
    {
        return response()->json([
            'order' => $order->load(['table', 'cashier', 'items.product', 'items.modifiers']),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validate = $request->validate([
            'status' => 'required|in:pending,preparing,ready,completed,cancelled',
        ]);

        $order->update(['status' => $validate['status']]);

        return response()->json([
            'message' => 'Status pesanan berhasil diperbarui',
            'data' => $order,
        ]);
    }
}
