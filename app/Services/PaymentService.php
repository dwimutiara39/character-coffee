<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function processCashPayment(Order $order, float $amountPaid): Payment
    {
        return DB::transaction(function () use ($order, $amountPaid) {
            $payment = Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => 'cash',
                    'amount_paid' => $amountPaid,
                    'payment_status' => 'paid',
                    'reference_number' => 'CASH-' . strtoupper(Str::random(8)),
                    'paid_at' => now(),
                ]
            );

            if ($order->status === 'pending') {
                $order->update(['status' => 'preparing']);
            }

            return $payment;
        });
    }

    public function handleQrisWebhook(string $referenceNumber, string $status): ?Payment
    {
        $payment = Payment::where('reference_number', $referenceNumber)->first();
        if (! $payment) {
            return null;
        }

        $payment->update([
            'payment_status' => $status,
            'paid_at' => $status === 'paid' ? now() : null,
        ]);

        if ($status === 'paid' && $payment->order && $payment->order->status === 'pending') {
            $payment->order->update(['status' => 'preparing']);
        }

        return $payment;
    }
}
