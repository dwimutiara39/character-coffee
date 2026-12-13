<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Daftar Pesanan & POS</h5>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createOrderModal">
            <i class='bx bx-plus me-1'></i> Buat Pesanan
        </button>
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

<!-- Modal Buat Pesanan -->
<div class="modal fade" id="createOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('orders.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Buat Pesanan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Pelanggan</label>
                        <input type="text" name="customer_name" class="form-control" value="{{ auth()->user()->name }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tipe Pesanan</label>
                        <select name="order_type" class="form-select" required>
                            <option value="dine_in">Makan di Tempat</option>
                            <option value="takeaway">Bawa Pulang</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Pilih Meja</label>
                        <select name="table_id" class="form-select">
                            <option value="">-- Tanpa Meja --</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}">{{ $table->table_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Pilih Menu</label>
                        <select name="product_id" class="form-select" required>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }} — Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jumlah</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Kustomisasi (Modifiers)</label>
                        <div class="row g-2">
                            @foreach ($modifierGroups as $group)
                                <div class="col-md-3">
                                    <div class="border rounded p-2 h-100">
                                        <div class="fw-bold small mb-1">{{ $group->name }}</div>
                                        @foreach ($group->modifiers as $mod)
                                            <div class="form-check small">
                                                <input class="form-check-input" type="checkbox" name="modifier_ids[]" value="{{ $mod->id }}" id="mod{{ $mod->id }}">
                                                <label class="form-check-label" for="mod{{ $mod->id }}">
                                                    {{ $mod->name }}
                                                    @if ($mod->additional_price > 0)
                                                        (+Rp {{ number_format($mod->additional_price, 0, ',', '.') }})
                                                    @endif
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan</label>
                        <input type="text" name="notes" class="form-control" placeholder="Contoh: Es sedikit saja">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
            </div>
        </form>
    </div>
</div>
</x-app>
