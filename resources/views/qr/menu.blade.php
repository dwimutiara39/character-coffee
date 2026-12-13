<x-guest>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container py-4">
        <div class="card shadow-sm border-0 mb-4" style="background-color: #0B4F3A; color: #fff;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold mb-1">Character Coffee</h4>
                    <p class="mb-0 small opacity-75">Pemesanan Mandiri — {{ $table->table_number }}</p>
                </div>
                <span class="badge bg-light text-dark fs-6">{{ $table->table_number }}</span>
            </div>
        </div>

        @foreach ($categories as $category)
            <h5 class="fw-bold mt-4 mb-3" style="color: #0B4F3A;">{{ $category->name }}</h5>
            <div class="row g-3">
                @foreach ($category->products as $product)
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                                        <p class="text-muted small mb-2">{{ $product->description }}</p>
                                    </div>
                                    <span class="fw-bold text-success">
                                        Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Pilihan Kustomisasi (Modifiers)</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($modifierGroups as $group)
                        <div class="col-md-3">
                            <strong class="d-block mb-1">{{ $group->name }}</strong>
                            <ul class="list-unstyled small text-muted mb-0">
                                @foreach ($group->modifiers as $mod)
                                    <li>
                                        • {{ $mod->name }}
                                        {{ $mod->additional_price > 0 ? '(+Rp ' . number_format($mod->additional_price, 0, ',', '.') . ')' : '' }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-guest>
