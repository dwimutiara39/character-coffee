<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Katalog Menu & Kategori</h5>
            </div>
            <div class="card-body">
                @forelse ($categories as $category)
                    <h6 class="fw-bold text-primary mt-3 mb-2">{{ $category->name }}</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Deskripsi</th>
                                    <th>Harga Dasar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($category->products as $product)
                                    <tr>
                                        <td class="fw-semibold">{{ $product->name }}</td>
                                        <td class="text-muted small">{{ $product->description }}</td>
                                        <td>Rp {{ number_format($product->base_price, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($product->is_available)
                                                <span class="badge bg-success">Tersedia</span>
                                            @else
                                                <span class="badge bg-danger">Habis</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada produk di kategori ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @empty
                    <p class="text-muted text-center my-4">Belum ada data kategori & menu.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Grup Kustomisasi (Modifiers)</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($modifierGroups as $group)
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100">
                                <h6 class="fw-bold mb-2">{{ $group->name }}</h6>
                                <ul class="list-unstyled mb-0 small">
                                    @foreach ($group->modifiers as $mod)
                                        <li class="d-flex justify-content-between py-1 border-bottom">
                                            <span>{{ $mod->name }}</span>
                                            <span class="text-muted">
                                                {{ $mod->additional_price > 0 ? '+Rp ' . number_format($mod->additional_price, 0, ',', '.') : 'Gratis' }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
</x-app>
