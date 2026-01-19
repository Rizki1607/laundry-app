@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard Overview</h1>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card card-modern h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-primary-light me-3">
                                <i class="fas fa-calendar-day fa-lg text-primary"></i>
                            </div>
                            <div>
                                <div class="text-label text-primary text-uppercase mb-1">pesanan hari ini</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $pesananHariIni ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card card-modern h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-info-light me-3">
                                <i class="fas fa-users fa-lg text-info"></i>
                            </div>
                            <div>
                                <div class="text-label text-info text-uppercase mb-1">Total prlanggan</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $jumlahPelanggan ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card card-modern h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-success-light me-3">
                                <i class="fas fa-dollar-sign fa-lg text-success"></i>
                            </div>
                            <div>
                                <div class="text-label text-success text-uppercase mb-1">Revenue (This Month)</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($pendapatanBulanIni ?? 0, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card card-modern h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-warning-light me-3">
                                <i class="fas fa-tasks fa-lg text-warning"></i>
                            </div>
                            <div>
                                <div class="text-label text-warning text-uppercase mb-1">Pending Orders</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $pesananPerluDiproses ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Latest 5 Transactions</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksiTerbaru ?? [] as $transaksi)
                            <tr>
                                <td><a href="{{ route('admin.transaksi.show', $transaksi->id) }}">{{ $transaksi->kode_transaksi }}</a></td>
                                <td>{{ $transaksi->pelanggan->name }}</td>
                                <td>{{ $transaksi->tgl_masuk->format('d M Y') }}</td>
                                <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    @switch($transaksi->status)
                                        @case('Baru')
                                            <span class="badge badge-status badge-primary">New</span>
                                            @break
                                        @case('Diproses')
                                            <span class="badge badge-status badge-info">In Process</span>
                                            @break
                                        @case('Selesai')
                                            <span class="badge badge-status badge-success">Completed</span>
                                            @break
                                        @default
                                            <span class="badge badge-status badge-secondary">{{ $transaksi->status }}</span>
                                    @endswitch
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No recent transactions.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* New CSS Styles for Dashboard */
    .card-modern {
        border-radius: 8px;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .card-modern .card-body {
        padding: 1.5rem;
    }

    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #e6f7ff;
    }

    .bg-primary-light { background-color: #e6f7ff; }
    .bg-info-light { background-color: #e6eefc; }
    .bg-success-light { background-color: #e6fff1; }
    .bg-warning-light { background-color: #fff9e6; }

    .text-primary { color: #007bff !important; }
    .text-info { color: #17a2b8 !important; }
    .text-success { color: #28a745 !important; }
    .text-warning { color: #ffc107 !important; }

    .text-label {
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    .table th, .table td {
        white-space: nowrap;
        vertical-align: middle;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }

    .badge-status {
        padding: 0.5em 0.8em;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: capitalize;
    }
</style>
@endsection