@extends('layout.adminlayout')

@section('title', "Edit Order #{$order->id}")

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-4">Detail Order #{{ $order->id }}</h3>
    
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h4 class="border-bottom pb-2 mb-4">Informasi Order & Pemesan</h4>
                
                <table class="table table-sm table-striped">
                    <tbody>
                        <tr><th>Nama Paket:</th><td>{{ $order->reservasiItem->name ?? 'Paket Tidak Ditemukan' }}</td></tr>
                        <tr><th>Harga Paket:</th><td>Rp{{ number_format($order->reservasiItem->price ?? 0, 0, ',', '.') }}</td></tr>
                        <tr><th>Pemesan:</th><td>{{ $order->name }}</td></tr>
                        <tr><th>Email:</th><td>{{ $order->email }}</td></tr>
                        <tr><th>WhatsApp:</th><td><a href="https://wa.me/{{ $order->whatsapp }}" target="_blank">{{ $order->whatsapp }}</a></td></tr>
                        <tr><th>Tgl Mulai:</th><td>{{ \Carbon\Carbon::parse($order->start_date)->format('d F Y') }}</td></tr>
                        <tr><th>Tgl Selesai:</th><td>{{ \Carbon\Carbon::parse($order->end_date)->format('d F Y') }}</td></tr>
                        <tr><th>Order Dibuat:</th><td>{{ $order->created_at->format('d M Y H:i') }}</td></tr>
                    </tbody>
                </table>

                <h5 class="mt-4 border-bottom pb-2">Update Status Pembayaran</h5>
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="input-group mb-3">
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending (Menunggu Verifikasi)</option>
                            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed (Diterima)</option>
                            <option value="failed" {{ $order->status == 'failed' ? 'selected' : '' }}>Failed (Gagal/Ditolak)</option>
                        </select>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-success">Update Status</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-4 h-100">
                <h4 class="border-bottom pb-2">Bukti Transfer (QRIS)</h4>
                
                <p><strong>Metode Bayar:</strong> {{ $order->payment_account ?? 'QRIS_Pandanan_App' }}</p>
                
                @if ($order->payment_proof)
                    <p class="text-muted">Bukti transfer diunggah oleh pelanggan. Verifikasi dengan transfer yang masuk.</p>
                    
                    <a href="{{ Storage::url($order->payment_proof) }}" target="_blank" class="btn btn-primary mb-3">
                        <i class="fas fa-search-plus"></i> Lihat Bukti Transfer
                    </a>

                    <div class="text-center">
                        <img src="{{ Storage::url($order->payment_proof) }}" alt="Bukti Pembayaran" class="img-fluid rounded border" style="max-height: 400px; object-fit: contain;">
                    </div>
                @else
                    <div class="alert alert-warning">Bukti transfer belum diunggah oleh pelanggan.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection