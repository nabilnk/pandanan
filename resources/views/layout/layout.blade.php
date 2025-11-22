<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Pandanan</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        
        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- libraries Stylesheet (Hanya yang diperlukan) -->
        <link href="{{ asset ('/landing/lib/animate/animate.min.css') }}" rel="stylesheet">
        <link href="{{ asset ('/landing/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.css" />

        <!-- Customized Bootstrap 5 Stylesheet -->
        <link href="{{asset ('/landing/css/bootstrap.min.css')}}" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="{{asset ('/landing/css/style.css')}}" rel="stylesheet">
    </head>
    <style>
        .custom-btn { background-color: #2B7BF3; color: #fff; padding: 15px 0; border-radius: 4px; border-left: 0 solid #2B7BF3; transition: all 0.3s ease; }
        .custom-btn:hover { background-color: #fff; color: #000; border-left: 6px solid #2B7BF3; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1); }
        .custom-blog-card { border-radius: 15px; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; }
        .custom-blog-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15); }
        .blog-logo-wrapper { position: absolute; top: 45%; left: 50%; transform: translate(-50%, -50%); width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; }
        .blog-logo { width: 80px; height: 80px; }
        .blog-img img { border-top-left-radius: 15px; border-top-right-radius: 15px; height: 220px; object-fit: cover; }
        .content-padding{ padding-top: 100px; }
    </style>
<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <!-- Navbar & Hero Start -->
    <div class="container-fluid p-0"> 
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="{{url('/')}}" class="navbar-brand p-0">
                <h1 class="text-primary"><img src="{{asset ('/assets/img/pandanan-baru/logobaru.svg')}}" class="pr-3 rounded" alt="" style="height: 40px;"></h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                @include('components.navbar')
            </div>
        </nav>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Modal Brosur (Bootstrap 5) -->
    <div class="modal fade" id="brosurModal" tabindex="-1" aria-labelledby="brosurModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="brosurModalLabel">Detail Brosur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <!-- Pastikan max-height agar tidak terlalu besar -->
                    <img id="brosurContent" src="" alt="Brosur" class="img-fluid w-100" style="max-height: 85vh; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

    <div class="content content-padding">
        @include('sweetalert::alert')
        @yield('content')
    </div>
    
    @include('components.footer')

    <!-- JavaScriptlibraries (Susunan Penting!) -->
    <!-- 1. JQUERY (Wajib Pertama) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <!-- 2. BOOTSTRAP 5 JS (Wajib) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- 3. Skrip Lainnya -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.js"></script>
    <script src="{{asset ('/landing/lib/wow/wow.min.js')}}"></script>
    <script src="{{asset ('/landing/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset ('/landing/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset ('/landing/lib/counterup/counterup.min.js')}}"></script>
    <script src="{{asset ('/landing/lib/owlcarousel/owl.carousel.min.js')}}"></script>
    
    <!-- 4. Template Javascript -->
    <script src="{{asset ('/landing/js/main.js') }}"></script>
    @stack('scripts')

</body>
</html>