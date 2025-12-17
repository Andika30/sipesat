@extends('layouts.main')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">📋 Manajemen Laporan Sampah</h4>
        </div>

        <!-- Filter & Search -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Pencarian</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="Cari deskripsi / alamat">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            @foreach (['pending', 'proses', 'selesai', 'tolak'] as $st)
                                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                                    {{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Per Halaman</label>
                        <select name="limit" class="form-select" onchange="this.form.submit()">
                            @foreach ([10, 25, 50, 100] as $l)
                                <option value="{{ $l }}" {{ request('limit', 10) == $l ? 'selected' : '' }}>
                                    {{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100">🔍 Terapkan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $i => $row)
                            <tr>
                                <td>{{ $laporan->firstItem() + $i }}</td>
                                <td>{{ $row->tgl_laporan }}</td>
                                <td>{{ Str::limit($row->deskripsi, 40) }}</td>
                                <td>{{ Str::limit($row->alamat, 40) }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $row->status == 'pending'
                                            ? 'warning'
                                            : ($row->status == 'proses'
                                                ? 'info'
                                                : ($row->status == 'selesai'
                                                    ? 'success'
                                                    : 'danger')) }}">{{ ucfirst($row->status) }}</span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $row->laporan_id }}">Detail</button>
                                </td>
                            </tr>

                            <!-- Modal Detail -->
                            <div class="modal fade" id="detailModal{{ $row->laporan_id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Laporan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Deskripsi:</strong><br>{{ $row->deskripsi }}</p>
                                            <p><strong>Alamat:</strong><br>{{ $row->alamat }}</p>
                                            <div id="map{{ $row->laporan_id }}" style="height:300px" class="rounded"></div>
                                        </div>
                                        <div class="modal-footer">
                                            @if ($row->status === 'pending')
                                                <a href="{{ route('laporan.updateStatus', [$row->laporan_id, 'proses']) }}"
                                                    class="btn btn-sm btn-outline-info">
                                                    Proses
                                                </a>

                                                <a href="{{ route('laporan.updateStatus', [$row->laporan_id, 'tolak']) }}"
                                                    class="btn btn-sm btn-outline-danger">
                                                    Tolak
                                                </a>
                                            @elseif ($row->status === 'proses')
                                                <a href="{{ route('laporan.updateStatus', [$row->laporan_id, 'selesai']) }}"
                                                    class="btn btn-sm btn-outline-success">
                                                    Selesai
                                                </a>
                                            @else
                                                <span class="text-muted small fst-italic">
                                                    Status final — tidak ada aksi
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $laporan->withQueryString()->links() }}
            </div>
        </div>
    </div>

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>
        .leaflet-popup-custom {
            width: 200px;
            max-width: 200px;
            overflow: hidden;
        }

        .leaflet-popup-custom .popup-img {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
        }
    </style>

    <script>
        @foreach ($laporan as $row)
            document.getElementById('detailModal{{ $row->laporan_id }}')
                .addEventListener('shown.bs.modal', function() {

                    let map = L.map('map{{ $row->laporan_id }}').setView(
                        [{{ $row->latitude }}, {{ $row->longitude }}], 15
                    );

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(map);

                    let popupContent = `
                        <div class="leaflet-popup-custom text-center">
                            <img src="{{ asset('storage/' . $row->foto) }}"
                                class="popup-img mb-2">
                            <p class="small mb-0 text-muted">
                                {{ Str::limit($row->deskripsi, 80) }}
                            </p>
                        </div>
                    `;

                    L.marker([{{ $row->latitude }}, {{ $row->longitude }}])
                        .addTo(map)
                        .bindPopup(popupContent);
                });
        @endforeach
    </script>
@endsection
