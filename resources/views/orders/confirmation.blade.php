@extends('layout.layout')

@section('title', 'Konfirmasi Order')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-success text-white text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h2 class="h4 mb-0">Order Berhasil Dibuat!</h2>
                </div>
                <div class="card-body p-4">

                    <!-- Alert Session -->
                    @if (session('success'))
                        <div class="alert alert-success text-center fw-bold">{{ session('success') }}</div>
                    @endif
                    
                    <p class="text-center lead">
                        Order Anda **#{{ $order->id }}** telah berhasil dicatat. 
                        Kami akan segera memproses dan melakukan verifikasi pembayaran.
                    </p>

                    <h4 class="mt-4 mb-3 border-bottom pb-2">Detail Order Anda</h4>
                    <table class="table table-sm table-borderless">
                        <tbody>
                            <tr>
                                <th style="width: 35%;">Status Order:</th>
                                <td><span class="badge bg-warning text-dark">{{ ucfirst($order->status) }}</span></td>
                            </tr>
                            <tr>
                                <th>Nama Paket:</th>
                                <td>{{ $order->reservasiItem->name ?? 'Paket Tidak Ditemukan' }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Mulai:</th>
                                <td>{{ \Carbon\Carbon::parse($order->start_date)->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Selesai:</th>
                                <td>{{ \Carbon\Carbon::parse($order->end_date)->format('d F Y') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <h4 class="mt-5 mb-3 border-bottom pb-2">Detail Pembayaran & Kontak</h4>
                    <table class="table table-sm table-borderless">
                        <tbody>
                            <tr>
                                <th style="width: 35%;">Nama Pemesan:</th>
                                <td>{{ $order->name }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $order->email }}</td>
                            </tr>
                            <tr>
                                <th>WhatsApp:</th>
                                <td><a href="https://wa.me/{{ $order->whatsapp }}" target="_blank">{{ $order->whatsapp }}</a></td>
                            </tr>
                            <tr>
                                <th>Metode Bayar:</th>
                                <td>QRIS ({{ $order->payment_account ?? 'Pandanan App' }})</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <h5 class="mt-4 mb-3">Bukti Transfer Anda:</h5>
                    @if ($order->payment_proof)
                        <div class="text-center border p-3">
                            <!-- Link ke Bukti Pembayaran -->
                            <a href="{{ Storage::url($order->payment_proof) }}" target="_blank" class="btn btn-outline-success">
                                <i class="fas fa-file-image me-2"></i> Lihat Bukti Transfer
                            </a>
                            <p class="text-muted small mt-2">Pastikan bukti yang diunggah adalah file yang benar.</p>
                        </div>
                    @else
                        <div class="alert alert-warning text-center">Bukti transfer belum ditemukan.</div>
                    @endif

                </div>
                <div class="card-footer text-center">
                    <a href="{{ url('/') }}" class="btn btn-secondary">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection