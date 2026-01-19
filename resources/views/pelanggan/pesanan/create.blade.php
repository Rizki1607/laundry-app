@extends('layouts.pelanggan')

@section('title', 'Buat Pesanan Baru')

@push('styles')
{{-- Menambahkan sedikit CSS kustom untuk tampilan yang lebih baik --}}
<style>
    .summary-card {
        position: -webkit-sticky;
        position: sticky;
        top: 20px;
    }
    .price-details .detail-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 1rem;
    }
    .price-details .total {
        border-top: 1px solid #e3e6f0;
        padding-top: 15px;
        margin-top: 15px;
    }
    .price-details .total span,
    .price-details .total .font-weight-bold {
        font-size: 1.25rem;
    }
</style>
@endpush

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Buat Pesanan Laundry Baru</h1>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi Kesalahan!</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
<form method="POST" action="{{ route('pelanggan.pesanan.store') }}">
    @csrf
    <div class="row">

        {{-- Kolom Kiri: Formulir Input --}}
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-edit mr-2"></i>Detail Pesanan
                    </h6>
                </div>
                <div class="card-body">
                    {{-- Pilih Paket --}}
                    <div class="form-group mb-3">
                        <label for="paket_id" class="form-label font-weight-bold">Pilih Paket Laundry</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-box-open"></i></span>
                            </div>
                            <select id="paket_id" name="paket_id" class="form-control @error('paket_id') is-invalid @enderror" required>
                                <option value="">-- Silakan Pilih Paket --</option>
                                @foreach ($pakets as $paket)
                                    <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}" data-jenis="{{ $paket->jenis }}">
                                        {{ $paket->nama_paket }} - (Rp {{ number_format($paket->harga) }}/{{ $paket->jenis == 'Kiloan' ? 'Kg' : 'Pcs' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Kuantitas --}}
                    <div class="form-group mb-3">
                        <label for="kuantitas" class="form-label font-weight-bold">Kuantitas</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-weight-hanging"></i></span>
                            </div>
                            <input id="kuantitas" type="number" step="0.1" class="form-control @error('kuantitas') is-invalid @enderror" name="kuantitas" value="{{ old('kuantitas') }}" required placeholder="Contoh: 5.5">
                        </div>
                        <small id="unit" class="form-text text-muted ml-1">Masukkan jumlah (Kg atau Pcs)</small>
                    </div>

                    {{-- Kode Diskon --}}
                    <div class="form-group mb-3">
                        <label for="kode_diskon" class="form-label font-weight-bold">Kode Diskon <span class="text-muted">(Opsional)</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-ticket-alt"></i></span>
                            </div>
                            <input id="kode_diskon" type="text" class="form-control" name="kode_diskon" value="{{ old('kode_diskon') }}" placeholder="Masukkan kode diskon jika ada">
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="form-group mb-4">
                        <label for="catatan" class="form-label font-weight-bold">Catatan <span class="text-muted">(Opsional)</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                            </div>
                            <textarea id="catatan" name="catatan" class="form-control" rows="3" placeholder="Contoh: Jangan pakai pelembut untuk baju bayi">{{ old('catatan') }}</textarea>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Ringkasan Harga & Tombol Aksi --}}
        <div class="col-lg-5">
            <div class="card shadow mb-4 summary-card">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-receipt mr-2"></i>Ringkasan Pesanan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="price-details">
                        <div class="detail-item">
                            <span>Subtotal</span>
                            <span id="subtotal">Rp 0</span>
                        </div>
                        <div class="detail-item">
                            <span>Diskon</span>
                            <span id="diskon">Rp 0</span>
                        </div>
                        <div class="detail-item total">
                            <span class="font-weight-bold">Total Bayar</span>
                            <span class="font-weight-bold text-primary" id="total_bayar">Rp 0</span>
                        </div>
                    </div>
                    <small class="form-text text-muted text-center mt-3">
                        * Total akhir akan dihitung oleh admin setelah verifikasi, termasuk biaya diskon.
                    </small>
                </div>
                <div class="card-footer bg-white">
                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-check-circle mr-2"></i>Konfirmasi Pesanan
                    </button>
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary btn-block mt-2">
                        Batal
                    </a>
                </div>
            </div>
        </div>

    </div>
</form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paketSelect = document.getElementById('paket_id');
    const kuantitasInput = document.getElementById('kuantitas');
    const subtotalEl = document.getElementById('subtotal');
    const totalBayarEl = document.getElementById('total_bayar');
    const unitEl = document.getElementById('unit');

    function hitungEstimasi() {
        const selectedOption = paketSelect.options[paketSelect.selectedIndex];
        if (!selectedOption || !selectedOption.getAttribute('data-harga')) {
            subtotalEl.textContent = 'Rp 0';
            totalBayarEl.textContent = 'Rp 0';
            unitEl.textContent = 'Masukkan jumlah (Kg atau Pcs)';
            return;
        }
        const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
        const kuantitas = parseFloat(kuantitasInput.value) || 0;
        const jenis = selectedOption.getAttribute('data-jenis');

        if(jenis) {
            unitEl.textContent = `Masukkan jumlah dalam satuan ${jenis}.`;
        } else {
            unitEl.textContent = 'Masukkan jumlah (Kg atau Pcs)';
        }

        const subtotal = harga * kuantitas;

        // Format ke dalam Rupiah
        const formatRupiah = (angka) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(angka);
        };
        
        subtotalEl.textContent = formatRupiah(subtotal);
        // Note: Diskon akan dihitung di server, jadi di frontend kita tampilkan subtotal saja sebagai total estimasi
        totalBayarEl.textContent = formatRupiah(subtotal);
    }

    paketSelect.addEventListener('change', hitungEstimasi);
    kuantitasInput.addEventListener('input', hitungEstimasi);
});
</script>
@endpush