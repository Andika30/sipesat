```blade
@extends('layouts.main')

@section('content')
    <div class="row g-3">
        <!-- Total -->
        <div class="col-xl-4 col-md-4 col-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <span class="badge rounded-circle bg-primary p-3">
                            <i class="bi bi-collection fs-4 text-white"></i>
                        </span>
                    </div>
                    <div>
                        <h6 class="mb-1 text-muted">Total Laporan</h6>
                        <h4 class="fw-bold mb-0">{{ $total }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="col-xl-4 col-md-4 col-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <span class="badge rounded-circle bg-warning p-3">
                            <i class="bi bi-hourglass-split fs-4 text-white"></i>
                        </span>
                    </div>
                    <div>
                        <h6 class="mb-1 text-muted">Pending</h6>
                        <h4 class="fw-bold mb-0">{{ $pending }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proses -->
        <div class="col-xl-4 col-md-4 col-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <span class="badge rounded-circle bg-info p-3">
                            <i class="bi bi-arrow-repeat fs-4 text-white"></i>
                        </span>
                    </div>
                    <div>
                        <h6 class="mb-1 text-muted">Diproses</h6>
                        <h4 class="fw-bold mb-0">{{ $proses }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="col-xl-4 col-md-4 col-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <span class="badge rounded-circle bg-success p-3">
                            <i class="bi bi-check-circle fs-4 text-white"></i>
                        </span>
                    </div>
                    <div>
                        <h6 class="mb-1 text-muted">Selesai</h6>
                        <h4 class="fw-bold mb-0">{{ $selesai }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ditolak -->
        <div class="col-xl-4 col-md-4 col-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3">
                        <span class="badge rounded-circle bg-danger p-3">
                            <i class="bi bi-x-circle fs-4 text-white"></i>
                        </span>
                    </div>
                    <div>
                        <h6 class="mb-1 text-muted">Ditolak</h6>
                        <h4 class="fw-bold mb-0">{{ $tolak ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
