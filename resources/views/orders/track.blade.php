<x-guest>
    <x-slot:title>{{ $title }}</x-slot:title>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h5 class="mb-0 fw-bold">Status Pesanan {{ $order->order_number }}</h5>
                </div>
                <div class="card-body text-center p-4">
                    <p class="text-muted mb-1">Pelanggan: <strong>{{ $order->customer_name }}</strong></p>
                    <h3 class="fw-bold my-3 text-uppercase">{{ $order->status }}</h3>
                    <hr>
                    <ul class="list-unstyled text-start mb-0">
                        @foreach ($order->items as $item)
                            <li class="py-1">
                                <strong>{{ $item->quantity }}x {{ $item->product?->name }}</strong>
                                @if ($item->modifiers->isNotEmpty())
                                    <span class="text-muted small">({{ $item->modifiers->pluck('modifier_name_snapshot')->join(', ') }})</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
</x-guest>
