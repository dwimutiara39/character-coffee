<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Stok Bahan Baku (Ingredients)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Bahan Baku</th>
                                <th>Stok Saat Ini</th>
                                <th>Minimum Alert</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ingredients as $ing)
                                <tr>
                                    <td class="fw-semibold">{{ $ing->name }}</td>
                                    <td>{{ number_format($ing->current_stock, 0, ',', '.') }} {{ $ing->unit }}</td>
                                    <td class="text-muted">{{ number_format($ing->min_stock_alert, 0, ',', '.') }} {{ $ing->unit }}</td>
                                    <td>
                                        @if ($ing->isLowStock())
                                            <span class="badge bg-danger">Stok Menipis</span>
                                        @else
                                            <span class="badge bg-success">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data bahan baku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Pemetaan Resep Produk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Bahan</th>
                                <th>Takaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recipes as $recipe)
                                <tr>
                                    <td class="fw-semibold small">{{ $recipe->product?->name }}</td>
                                    <td class="small">{{ $recipe->ingredient?->name }}</td>
                                    <td class="small">{{ number_format($recipe->quantity_required, 0) }} {{ $recipe->ingredient?->unit }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada resep.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app>
