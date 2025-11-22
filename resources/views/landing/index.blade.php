@extends('layout.layout')

@section('content')
{{-- hero --}}
<section 
  class="position-relative d-flex align-items-center justify-content-center text-white"
  style="background-image: url('{{ asset('/assets/img/pandanan-baru/heroimagesvg.svg') }}'); 
         background-size: cover; 
         background-position: center; 
         background-repeat: no-repeat; 
         min-height: 90vh;">
  
  <div class="position-absolute top-0 start-0 w-100 h-100" 
  style="background-color: rgba(52, 118, 238, 0.2); "></div>


  <div class="container position-relative z-10">
    <div class="row align-items-center">
      <div class="col-md-8 col-lg-6">
        <h1 class="display-4 fw-bold mb-4 text-white">Pandanan Marine Technopark</h1>

        <div class="border-start border-4 ps-3 mb-4" style="border-color: #2B7BF3 !important;">
            <p class="fs-5 mb-0">
              Helping everyone start their SCUBA experiences and participate 
              in the coral reef and seagrass restoration. <br>
              <span class="fw-semibold">Dive, Discover, and Conserve Together</span>
            </p>
          </div>

        <a href="#get-started" class="btn btn-primary btn-lg shadow-sm px-4 py-2" style="background-color: #2B7BF3 !important;
            border-color: #2B7BF3 !important;">
            Getting Started
        </a>
      </div>
    </div>
  </div>
</section>

<!-- About Start -->

<section class="container-fluid py-5 bg-white">
    <div class="container py-5">
      <div class="row align-items-center g-5">
        
        <div class="col-xl-6">
          <div class="about-item">
            <h1 class="fw-bold mb-3" style="font-size: 2.5rem;">
                Welcome To <br> Pandanan Marine Technopark
            </h1>
            <p class="text-muted fs-5 mb-0" style="line-height: 1.8;">
              A community-based coral reef rehabilitation initiative that enables individuals 
              to experience their first SCUBA dive while actively contributing to marine 
              conservation and fostering sustainable prosperity.
            </p>
          </div>
        </div>
  
        <div class="col-xl-6 d-flex justify-content-center">
          <div class="image-wrapper position-relative">
            <img 
              src="{{ asset('assets/img/pandanan-baru/welcome-image.svg') }}" 
              alt="Diver Coral"
              class="img-fluid custom-img-shadow"
              style="
                border-top: 5px solid #2B7BF3;
                border-right: 5px solid #2B7BF3;
                border-top-left-radius: 40px;
                border-bottom-right-radius: 40px;
                object-fit: cover;
                max-width: 100%;
                height: auto;
              "
            >
          </div>
        </div>
  
      </div>
    </div>
  </section>
  
<!-- About End -->

{{-- button --}}
<section class="container py-5">
    <div class="row g-4 justify-content-center">
  
      <div class="col-6 col-lg-4 text-center">
        <a href="#" class="custom-btn d-block fw-semibold text-decoration-none">Home</a>
      </div>
  
      <div class="col-6 col-lg-4 text-center">
        <a href="#" class="custom-btn d-block fw-semibold text-decoration-none">Practice Scuba</a>
      </div>
  
      <div class="col-6 col-lg-4 text-center">
        <a href="#" class="custom-btn d-block fw-semibold text-decoration-none">Adopt Coral</a>
      </div>
  
      <div class="col-6 col-lg-4 text-center">
        <a href="#" class="custom-btn d-block fw-semibold text-decoration-none">Research</a>
      </div>
  
      <div class="col-6 col-lg-4 text-center">
        <a href="#" class="custom-btn d-block fw-semibold text-decoration-none">Hiking</a>
      </div>
  
      <div class="col-6 col-lg-4 text-center">
          <a href="{{ route('contact.show') }}" class="custom-btn d-block fw-semibold text-decoration-none">Contact Us</a>
      </div>
  
    </div>
  </section>
  
  
{{-- button end --}}

{{-- latest blog --}}
<section class="container py-5">
    <div class="text-center mx-auto pb-5" style="max-width: 800px;">
        <h1 class="display-3 mb-3">Latest News</h1>
        <h4 class="">Stay updated with our latest activities, research, and conservation stories</h4>
    </div>
  
    <div class="row g-4 justify-content-center">
      @foreach($blog as $b)
        <div class="col-lg-6 col-xl-4">
          <div class="shadow custom-blog-card shadow-sm rounded-4 overflow-hidden bg-white position-relative">
            <div class="blog-img position-relative">
              <img src="{{ asset('assets/img/pandanan-baru/carddinamis.svg') }}" 
                   class="img-fluid w-100" alt="{{ $b->title }}">
            </div>
  
            <div class="blog-logo-wrapper align-items-center">
              <img src="{{ asset('/assets/img/pandanan-baru/roundedlogo.svg') }}" 
                   alt="logo" class="blog-logo">
            </div>
  
            <div class="p-4 text-center">
              <h5 class="fw-bold mb-3">{{ $b->title }}</h5>
              <p class="text-muted mb-3">{{ Str::limit($b->content, 100) }}</p>
              <p class="fw-semibold text-secondary mb-0">
                {{ $b->published_at ? \Carbon\Carbon::parse($b->published_at)->format('Y-m-d') : 'Not Published' }}
              </p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </section>
  
{{-- latest blog end --}}

<!-- Paket Jasa -->
<section class="container py-5">
    <h2 class="text-center mb-5">Pilihan Program Kami</h2>
    
    <div class="row justify-content-center">
        @php
            $softPackages = [
                ['title' => 'Paket 1', 'desc' => '1 terumbu karang', 'id' => 1, 'image' => 'paket-1.png'],
                ['title' => 'Paket 2', 'desc' => '1 media block MACS', 'id' => 2, 'image' => 'paket-2.png'],
                ['title' => 'Paket 3', 'desc' => '1 media dan 12 karang', 'id' => 3, 'image' => 'paket-3.png'],
            ];
        @endphp

        @foreach ($softPackages as $package)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card p-3 shadow-sm h-100 border-0 rounded-3 custom-package-card text-center"> 
                <img src="{{ asset('images/brosur/' . $package['image']) }}" class="img-fluid rounded-top mx-auto mb-3" 
                     alt="{{ $package['title'] }}" style="height: 180px; width: 100%; object-fit: cover;">
                     
                <h3 class="text-primary mt-2">{{ $package['title'] }}</h3>
                <p class="lead mt-2">{{ $package['desc'] }}</p>
                <a href="{{ route('package.detail', ['id' => $package['id']]) }}" class="btn btn-outline-primary mt-auto">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Tombol Semua Paket -->
    <div class="row">
        <div class="col-12 text-center mt-4">
            <a href="{{ route('landing.service') }}" class="btn btn-lg btn-success rounded-pill">Lihat Semua Pilihan Paket Lainnya</a>
        </div>
    </div>
    
    <hr class="my-5">

    <!-- BROSUR UTAMA -->
    <h3 class="text-center mb-4">Informasi Lengkap Program</h3>
    <div class="row justify-content-center">
        <div class="col-lg-4 text-center">
            <img src="{{ asset('images/brosur/brosur_placeholder.png') }}" class="img-fluid rounded shadow-lg border p-1" alt="Brosur Program Utama">
        </div>
    </div>
</section>
<!-- Paket Jasa -->

<!-- Mengapa Memilih Taman Laut Pandanan -->
<div class="container-fluid product py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="text-black mb-4 fw-bold">Mengapa Memilih Taman Laut Pandanan?</h2>
                <p>Jika Anda mencari petualangan laut yang tak terlupakan, Taman Laut Pandanan adalah tujuan utama Anda. Kami menawarkan pengalaman laut tradisional Indonesia yang dipadukan dengan fasilitas modern, memastikan keseruan dan kenyamanan bagi Anda.</p>
                <ul class="list-unstyled">
                    <li class="d-flex mb-3">
                        <i class="bi bi-check-circle-fill text-primary me-3"></i>
                        <span>Pengalaman eksplorasi bawah laut dan pulau yang disesuaikan</span>
                    </li>
                    <li class="d-flex mb-3">
                        <i class="bi bi-check-circle-fill text-primary me-3"></i>
                        <span>Pemandu yang ramah dan berpengetahuan</span>
                    </li>
                    <li class="d-flex mb-3">
                        <i class="bi bi-check-circle-fill text-primary me-3"></i>
                        <span>Peralatan menyelam dan snorkeling yang mutakhir</span>
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="{{asset ('/assets/img/pandanan/whychoose3.JPG')}}" class="img-fluid rounded" alt="Petualangan Laut 1">
                    </div>
                    <div class="col-6">
                        <img src="{{asset ('/assets/img/pandanan/whychoose2.JPG')}}" class="img-fluid rounded" alt="Petualangan Laut 2">
                    </div>
                    <div class="col-6">
                        <img src="{{asset ('/assets/img/pandanan/whychoose1.JPG')}}" class="img-fluid rounded" alt="Petualangan Laut 3">
                    </div>
                    <div class="col-6">
                        <img src="{{asset ('/assets/img/pandanan/whychoose4.JPG')}}" class="img-fluid rounded" alt="Petualangan Laut 4">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Akhir Mengapa Memilih Taman Laut Pandanan -->

{{-- @include('components.ourservice') --}}

{{-- youtube --}}
<div class="container">
    <h2>Video Terbaru dari channel <a href="https://www.youtube.com/@tamanlautpandanan">Taman Laut Pandanan</a> </h2>
    <div class="row">
        @foreach ($videos as $video)
        <div class="col-md-4 mb-4">
            <div class="video-container">
                <iframe width="100%" height="215" src="https://www.youtube.com/embed/{{ $video['id']['videoId'] }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <h4>{{ $video['snippet']['title'] }}</h4>
            <p>{{ $video['snippet']['description'] }}</p>
        </div>
        @endforeach
    </div>
</div>
{{-- youtube end --}}

<div class="container">
    <hr style="border: 2px solid black;">
</div>

<!-- FAQ Section -->
<div class="container my-5">
    <div class="row">
        <!-- Frequently Asked Questions Text -->
        <div class="col-lg-4 mb-4 mb-lg-0">
            <h2 class="fw-bold text-center">Frequently Asked Questions</h2>
        </div>

        <!-- Accordion -->
        <div class="col-lg-8">
            <div class="accordion" id="faqAccordion">
                @foreach ($faq as $item)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne{{ $item->accordionname }}">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $item->accordionname }}" aria-expanded="false" aria-controls="collapse{{ $item->accordionname }}">
                            {{ $item->question }}
                        </button>
                    </h2>
                    <div id="collapse{{ $item->accordionname }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $item->accordionname }}" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            {{$item->answer}}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
<!-- End FAQ Section -->
@include('components.gallery')

@endsection


@push('myscript')
    <script>
        $('.portfolio-menu ul li').click(function(){
         	$('.portfolio-menu ul li').removeClass('active');
         	$(this).addClass('active');
         	
         	var selector = $(this).attr('data-filter');
         	$('.portfolio-item').isotope({
         		filter:selector
         	});
         	return  false;
         });
         $(document).ready(function() {
         var popup_btn = $('.popup-btn');
         popup_btn.magnificPopup({
         type : 'image',
         gallery : {
         	enabled : true
         }
         });
         });
    </script>
@endpush
