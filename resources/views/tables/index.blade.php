<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Daftar Meja & QR Code</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nomor Meja</th>
                        <th>QR Code</th>
                        <th>Token & Link</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tables as $table)
                        <tr>
                            <td class="fw-semibold">{{ $table->table_number }}</td>
                            <td>
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ urlencode(route('qr.menu', $table->qr_code_token)) }}"
                                     alt="QR {{ $table->table_number }}" class="rounded border p-1 bg-white">
                            </td>
                            <td>
                                <div><code>{{ $table->qr_code_token }}</code></div>
                                <a href="{{ route('qr.menu', $table->qr_code_token) }}" target="_blank" class="small text-primary">
                                    Buka Menu QR <i class='bx bx-link-external'></i>
                                </a>
                            </td>
                            <td>
                                @if ($table->status === 'available')
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-warning text-dark">Terisi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Belum ada data meja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app>
