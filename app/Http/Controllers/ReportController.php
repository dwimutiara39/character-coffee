<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promo;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $monthlyRevenue = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $totalOrders = Order::where('status', '!=', 'cancelled')->count();

        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $promos = Promo::latest()->get();

        return view('reports.index', [
            'title' => 'Promo & Laporan Analitik',
            'todayRevenue' => $todayRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'totalOrders' => $totalOrders,
            'topProducts' => $topProducts,
            'promos' => $promos,
        ]);
    }

    public function exportCsv()
    {
        $orders = Order::with('table')->latest()->get();
        $filename = 'laporan-penjualan-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No. Pesanan', 'Pelanggan', 'Tipe', 'Status', 'Subtotal', 'Pajak', 'Total', 'Tanggal']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->customer_name,
                    $order->order_type,
                    $order->status,
                    $order->subtotal,
                    $order->tax_amount,
                    $order->total_amount,
                    $order->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
