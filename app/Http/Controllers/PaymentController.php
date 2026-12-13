<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function index()
    {
        return view('payments.index', [
            'title' => 'Pembayaran',
            'payments' => Payment::with('order')->latest()->get(),
        ]);
    }

    public function payCash(Request $request, Order $order)
    {
        $validate = $request->validate([
            'amount_paid' => 'required|numeric|min:' . $order->total_amount,
        ], [
            'amount_paid.min' => 'Nominal bayar tidak boleh kurang dari total tagihan',
        ]);

        $payment = $this->paymentService->processCashPayment($order, (float) $validate['amount_paid']);

        return response()->json([
            'message' => 'Pembayaran tunai berhasil',
            'data' => $payment,
            'change' => max(0, (float) $validate['amount_paid'] - (float) $order->total_amount),
        ]);
    }

    public function qrisWebhook(Request $request)
    {
        $validate = $request->validate([
            'reference_number' => 'required|string',
            'payment_status' => 'required|in:paid,failed,refunded',
        ]);

        $payment = $this->paymentService->handleQrisWebhook(
            $validate['reference_number'],
            $validate['payment_status']
        );

        if (! $payment) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'Webhook diproses', 'data' => $payment]);
    }
}
