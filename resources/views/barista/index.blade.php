<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
<div class="row g-4">
    @forelse ($orders as $order)
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header d-flex justify-content-between align-items-center {{ $order->status === 'preparing' ? 'bg-warning text-dark' : 'bg-dark text-white' }}">
                    <div>
                        <strong>{{ $order->order_number }}</strong>
                        <div class="small">{{ $order->customer_name }}</div>
                    </div>
                    <span class="badge bg-light text-dark">
                        {{ $order->order_type === 'dine_in' ? ($order->table?->table_number ?? 'Makan di Tempat') : 'Bawa Pulang' }}
                    </span>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach ($order->items as $item)
                            <li class="list-group-item px-0">
                                <div class="fw-bold">{{ $item->quantity }}x {{ $item->product?->name }}</div>
                                @if ($item->modifiers->isNotEmpty())
                                    <div class="small text-primary fw-semibold">
                                        {{ $item->modifiers->pluck('modifier_name_snapshot')->join(' • ') }}
                                    </div>
                                @endif
                                @if ($item->notes)
                                    <div class="small text-danger fst-italic">Catatan: {{ $item->notes }}</div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="card-footer bg-white border-0 d-flex gap-2">
                    @if ($order->status === 'pending')
                        <form action="{{ route('barista.update_status', $order) }}" method="POST" class="w-100">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="preparing">
                            <button type="submit" class="btn btn-warning w-100 fw-bold">Mulai Racik</button>
                        </form>
                    @elseif ($order->status === 'preparing')
                        <form action="{{ route('barista.update_status', $order) }}" method="POST" class="w-100">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="ready">
                            <button type="submit" class="btn btn-success w-100 fw-bold">Siap Disajikan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5 text-muted">
                    <i class='bx bx-coffee fs-1 mb-2'></i>
                    <p class="mb-0">Belum ada antrean pesanan aktif untuk diracik.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>
</x-app>
