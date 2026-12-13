<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Daftar Pesanan & POS</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tipe / Meja</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_number }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $order->order_type === 'dine_in' ? ($order->table?->table_number ?? 'Makan di Tempat') : 'Bawa Pulang' }}
                                </span>
                            </td>
                            <td class="small">
                                @foreach ($order->items as $item)
                                    <div>
                                        {{ $item->quantity }}x {{ $item->product?->name }}
                                        @if ($item->modifiers->isNotEmpty())
                                            <span class="text-muted">({{ $item->modifiers->pluck('modifier_name_snapshot')->join(', ') }})</span>
                                        @endif
                                    </div>
                                @endforeach
                            </td>
                            <td class="fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $badge = match($order->status) {
                                        'pending' => 'bg-secondary',
                                        'preparing' => 'bg-warning text-dark',
                                        'ready' => 'bg-info text-dark',
                                        'completed' => 'bg-success',
                                        default => 'bg-danger',
                                    };
                                    $statusLabel = match($order->status) {
                                        'pending' => 'Menunggu',
                                        'preparing' => 'Diracik',
                                        'ready' => 'Siap',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                        default => ucfirst($order->status),
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $statusLabel }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app>
