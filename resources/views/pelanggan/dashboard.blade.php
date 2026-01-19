@extends('layouts.pelanggan')

@section('title', 'Dasbor Pelanggan')

@push('styles')
<style>
    /* General Styling */
    body {
        background-color: #f8f9fc;
    }

    /* Card Styling */
    .card-custom {
        border: none;
        border-radius: 0.75rem; /* Rounded corners */
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.07);
        transition: all 0.3s ease-in-out;
    }
    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.75rem 2rem rgba(0, 0, 0, 0.1);
    }

    /* Welcome Card */
    .welcome-card {
        background: linear-gradient(to right, #4e73df, #36b9cc);
        color: white;
    }
    .welcome-card .btn-light-custom {
        background-color: rgba(255, 255, 255, 0.9);
        color: #4e73df;
        font-weight: bold;
    }
    .welcome-card .btn-light-custom:hover {
        background-color: white;
    }

    /* Metric Cards with Gradients */
    .metric-card {
        position: relative;
        overflow: hidden;
        color: white;
    }
    .metric-card .card-body {
        position: relative;
        z-index: 2;
    }
    .metric-card .card-icon-bg {
        position: absolute;
        right: -20px;
        top: 50%;
        transform: translateY(-50%) rotate(-15deg);
        font-size: 5rem;
        opacity: 0.2;
        z-index: 1;
        transition: all 0.3s ease;
    }
    .metric-card:hover .card-icon-bg {
        transform: translateY(-50%) rotate(0deg) scale(1.1);
        opacity: 0.3;
    }
    .metric-card .title {
        font-size: 1rem;
        font-weight: 300;
    }
    .metric-card .value {
        font-size: 2.25rem;
        font-weight: 700;
    }
    .bg-gradient-primary-custom { background: linear-gradient(45deg, #4e73df, #6f8dff); }
    .bg-gradient-info-custom { background: linear-gradient(45deg, #36b9cc, #5edceb); }
    .bg-gradient-warning-custom { background: linear-gradient(45deg, #f6c23e, #ffd56b); }
    .bg-gradient-success-custom { background: linear-gradient(45deg, #1cc88a, #45e3a8); }

    /* Table Styling */
    .table-custom thead th {
        background-color: #f8f9fc;
        color: #5a5c69;
        font-weight: 600;
        border-bottom: 2px solid #e3e6f0;
        border-top: none;
    }
    .table-custom tbody tr:hover {
        background-color: #f1f5ff; /* Softer hover color */
    }
    .table-custom .badge {
        font-size: 0.8em;
        padding: 0.5em 0.9em;
    }

    /* Empty State Styling */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-state .icon {
        font-size: 5rem;
        color: #e3e6f0;
        margin-bottom: 1rem;
    }
    .empty-state h4 {
        color: #5a5c69;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .empty-state p {
        color: #858796;
        font-size: 1rem;
    }
    
    /* Custom Pagination */
    .pagination .page-item .page-link {
        border-radius: 50rem !important; /* Fully rounded */
        margin: 0 3px;
        border: none;
        color: #4e73df;
    }
    .pagination .page-item.active .page-link {
        background-color: #4e73df;
        color: white;
        box-shadow: 0 4px 10px rgba(78, 115, 223, 0.3);
    }
    .pagination .page-item:not(.active) .page-link:hover {
        background-color: #e9ecef;
    }
</style>
@endpush

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard Pelanggan</h1>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show card-custom" role="alert">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row">
    {{-- Welcome Card --}}
    <div class="col-lg-12 mb-4">
        <div class="card card-custom welcome-card">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
                    <div>
                        <h4 class="m-0 font-weight-bold">Selamat Datang Kembali, {{ strtok(Auth::user()->name, " ") }}! 👋</h4>
                        <p class="mt-2 mb-md-0" style="opacity: 0.9;">Siap untuk membuat cucian Anda bersih kembali? Buat pesanan baru sekarang!</p>
                    </div>
                    <a href="{{ route('pelanggan.pesanan.create') }}" class="btn btn-light-custom rounded-pill px-4 py-2 shadow-sm mt-3 mt-md-0 flex-shrink-0">
                        <i class="fas fa-plus fa-sm mr-1"></i> Buat Pesanan Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Ringkasan Status Pesanan --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom h-100 metric-card bg-gradient-primary-custom">
            <div class="card-body">
                <div class="title">Pesanan Baru</div>
                <div class="value">{{ $transaksis->where('status', 'Baru')->count() }}</div>
                <i class="fas fa-box card-icon-bg"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom h-100 metric-card bg-gradient-info-custom">
            <div class="card-body">
                <div class="title">Sedang Diproses</div>
                <div class="value">{{ $transaksis->where('status', 'proses')->count() }}</div>
                <i class="fas fa-sync-alt card-icon-bg"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom h-100 metric-card bg-gradient-warning-custom text-dark">
            <div class="card-body">
                <div class="title">Diambil</div>
                <div class="value">{{ $transaksis->where('status', 'Diambil')->count() }}</div>
                <i class="fas fa-box-open card-icon-bg"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom h-100 metric-card bg-gradient-success-custom">
            <div class="card-body">
                <div class="title">Selesai</div>
                <div class="value">{{ $transaksis->where('status', 'Selesai')->count() }}</div>
                <i class="fas fa-check-circle card-icon-bg"></i>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom shadow mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Pesanan Terbaru</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-custom" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Tanggal Masuk</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $transaksi)
                        <tr>
                            <td class="align-middle font-weight-bold text-primary">{{ $transaksi->kode_transaksi }}</td>
                            <td class="align-middle">{{ $transaksi->tgl_masuk->format('d M Y') }}</td>
                            <td class="align-middle">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                            <td class="align-middle">
                                @php
                                    $badgeClass = '';
                                    switch ($transaksi->status) {
                                        case 'Baru': $badgeClass = 'badge-primary'; break;
                                        case 'Diproses': $badgeClass = 'badge-info'; break;
                                        case 'Siap Ambil': $badgeClass = 'badge-warning text-dark'; break;
                                        case 'Selesai': $badgeClass = 'badge-success'; break;
                                        default: $badgeClass = 'badge-secondary';
                                    }
                                @endphp
                                <span class="badge rounded-pill {{ $badgeClass }}">{{ $transaksi->status }}</span>
                            </td>
                            <td class="align-middle">
                                <a href="{{ route('pelanggan.pesanan.show', $transaksi->id) }}" class="btn btn-info btn-sm rounded-pill px-3">
                                    <i class="fas fa-eye fa-sm"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="icon"><i class="fas fa-file-alt"></i></div>
                                    <h4>Belum Ada Riwayat Pesanan</h4>
                                    <p>Sepertinya Anda belum pernah melakukan pesanan. Mari mulai yang pertama!</p>
                                    <a href="{{ route('pelanggan.pesanan.create') }}" class="btn btn-primary rounded-pill mt-2">
                                        <i class="fas fa-plus fa-sm mr-1"></i> Buat Pesanan Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($transaksis->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $transaksis->links() }}
        </div>
        @endif
    </div>
</div>

@endsection