@extends('layouts.pelanggan')

@section('title', 'Detail Transaksi')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detail Transaksi: {{ $transaksi->kode_transaksi }}</h1>
    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ringkasan Pesanan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="font-weight-bold">Status</h6>
                        @if($transaksi->status == 'Baru')
                            <span class="badge badge-primary">{{ $transaksi->status }}</span>
                        @elseif($transaksi->status == 'Diproses')
                            <span class="badge badge-info">{{ $transaksi->status }}</span>
                        @elseif($transaksi->status == 'Selesai')
                            <span class="badge badge-success">{{ $transaksi->status }}</span>
                        @else
                            <span class="badge badge-secondary">{{ $transaksi->status }}</span>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="font-weight-bold">Tanggal Masuk</h6>
                        <p class="text-muted">{{ $transaksi->tgl_masuk->format('d M Y') }}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <h6 class="font-weight-bold">Total Kuantitas</h6>
                        <p class="text-muted">{{ number_format($transaksi->kuantitas_total, 2) }} {{ $transaksi->jenis_paket == 'Kiloan' ? 'Kg' : 'Pcs' }}</p>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-12">
                        <h6 class="font-weight-bold">Detail Item</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($transaksi->details as $detail)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $detail->paket->nama_paket }}</span>
                                <span class="text-muted">{{ number_format($detail->kuantitas, 2) }} {{ $detail->paket->jenis == 'Kiloan' ? 'Kg' : 'Pcs' }}</span>
                                <span class="font-weight-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-12 text-right">
                        <p class="h6">Subtotal: Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}</p>
                        <p class="h6 text-danger">Diskon: - Rp {{ number_format($transaksi->jumlah_diskon, 0, ',', '.') }}</p>
                        <h4 class="font-weight-bold text-primary mt-3">Total Bayar: Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</h4>
                    </div>
                </div>

                @if($transaksi->catatan_pelanggan)
                <hr class="my-4">
                <h6 class="font-weight-bold">Catatan Pelanggan:</h6>
                <p class="text-muted">{{ $transaksi->catatan_pelanggan }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection