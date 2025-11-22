@extends('layout.adminlayout')

@section('title','Managing Order')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-4">Manajemen Order</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Paket</th>
                        <th>Nama Pelanggan</th>
                        <th>WA</th>
                        <th>Bukti Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->reservasiItem->name ?? 'Paket Hilang' }}</td> 
                        <td>{{ $order->name }}</td>
                        <td>{{ $order->whatsapp }}</td>
                        <td>
                            @if($order->payment_proof)
                                <a href="{{ Storage::url($order->payment_proof) }}" target="_blank" class="btn btn-sm btn-info">Lihat Bukti</a>
                            @else
                                <span class="text-muted">Belum Upload</span>
                            @endif
                        </td>
                        <td>
                            {{-- Warna badge berdasarkan status --}}
                            <span class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'confirmed' ? 'success' : 'danger') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-warning btn-sm">Edit Status</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada order yang ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection