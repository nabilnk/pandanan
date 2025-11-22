@extends('layout.layout')

@section('hero')
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Paket Adopsi dan Jasa Wisata</h4>
    </div>
</div>
@endsection

@section('content')

<section class="container my-5">
    <h2 class="text-center mb-4">Pilihan Paket  dan Jasa Wisata</h2>
    
    @php
        // Data Paket
        $fullPackages = [
            ['id' => 1, 'name' => 'Paket 1: Karang Tunggal', 'desc' => '1 terumbu karang saja', 'price' => '30000', 'image' => 'detail-karang-tunggal.jpg', 'brosur' => 'paket-1.png'],
            ['id' => 2, 'name' => 'Paket 2: Media Block MACS', 'desc' => '1 media block MACS', 'price' => '325000', 'image' => 'detail-block-macs.jpg', 'brosur' => 'paket-2.png'],
            ['id' => 3, 'name' => 'Paket 3: Media & Karang Lengkap', 'desc' => '1 media dan 12 karang', 'price' => '350000', 'image' => 'detail-paket-lengkap.jpg', 'brosur' => 'paket-3.png'],
        ];
    @endphp

    @foreach($fullPackages as $package)
    <div class="row justify-content-center mb-5 pb-5 border-bottom">
        
        <!-- Detail Paket -->
        <div class="col-md-6 col-lg-5 mb-4">
            <div class="card p-4 shadow-sm h-100 border-0 rounded-3">
                <h3 class="text-primary package-name">{{ $package['name'] }}</h3>
                <p class="lead mt-3">{{ $package['desc'] }}</p>
                
                <h4 class="fw-bold text-success mt-auto">Harga: Rp{{ number_format($package['price'], 0, ',', '.') }}</h4>
                
                <a href="{{ route('order.create', ['package_id' => $package['id']]) }}" class="btn btn-lg btn-primary mt-3">Pesan Sekarang</a>
            </div>
        </div>
        
        <!-- Brosur Spesifik  -->
        <div class="col-md-6 col-lg-5 mb-4 text-center">
            <h4 class="mb-3">Brosur Paket {{ $package['id'] }}</h4>
            

            <img src="{{ asset('images/brosur/brosur_placeholder.png') }}" 
                 class="img-fluid rounded shadow" 
                 alt="Brosur {{ $package['name'] }}">

        </div>
        
    </div>
    @endforeach

</section>
@endsection