@extends('layout.layout')

@section('title', $package['title'])

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="mb-4 text-primary" style="font-family: 'Playfair Display', serif;">{{ $package['title'] }}</h1>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <img src="{{ asset('images/brosur/' . $package['image']) }}" class="img-fluid rounded shadow-lg" alt="{{ $package['title'] }}">
                </div>
                <div class="col-md-6 mb-4">
                    <h2 class="text-success fw-bold mt-0">Rp{{ number_format($package['price'], 0, ',', '.') }}</h2>
                    <p class="lead">{{ $package['description'] }}</p>
                    
                    <hr>
                    
                    <h4>Apa yang Anda Dapatkan?</h4>
                    <ul class="list-unstyled detail-list">
                        <li><i class="fas fa-check-circle text-success me-2"></i> Sertifikat Adopsi Digital</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Laporan Perkembangan Restorasi Berkala</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Bantuan penamaan karang (opsional)</li>
                        <li><i class="fas fa-asterisk text-warning me-2"></i> {{ $package['content'] }}</li> 
                    </ul>

                    <a href="{{ route('order.create', ['package_id' => $package['id']]) }}" class="btn btn-lg btn-primary mt-4">
                        Adopsi Paket Ini Sekarang
                    </a>
                </div>
            </div>
            

        </div>
    </div>
</div>
@endsection