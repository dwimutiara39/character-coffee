<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Riwayat Pembayaran</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Metode</th>
                        <th>Referensi</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Waktu Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->order?->order_number ?? '-' }}</td>
                            <td><span class="badge bg-light text-dark border text-uppercase">{{ $payment->payment_method }}</span></td>
                            <td><code>{{ $payment->reference_number ?? '-' }}</code></td>
                            <td class="fw-bold">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>
                            <td>
                                @if ($payment->payment_status === 'paid')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif ($payment->payment_status === 'unpaid')
                                    <span class="badge bg-warning text-dark">Belum Bayar</span>
                                @else
                                    <span class="badge bg-danger">{{ ucfirst($payment->payment_status) }}</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app>
