<!-- resources/views/components/navbar.blade.php -->

<!-- Menggunakan struktur yang diminta dengan perbaikan Rute dan Active Class -->
<div class="navbar-nav ms-auto py-0">
    <!-- Home -->
    <a href="{{ url('/') }}" class="nav-item nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>
    
    <!-- Coral Reef Restoration -->
    <a href="{{ route('info.restoration') }}" 
       class="nav-item nav-link {{ Request::is('restoration') ? 'active' : '' }}">
       Coral Reef Restoration
    </a>
    
    <!-- Ecotourism -->
    <a href="{{ route('info.ecotourism') }}" 
       class="nav-item nav-link {{ Request::is('ecotourism') ? 'active' : '' }}">
       Ecotourism
    </a>
    
    <!-- Internship -->
    <a href="{{ route('info.internship') }}" 
       class="nav-item nav-link {{ Request::is('internship') ? 'active' : '' }}">
       Internship
    </a>
    
    <!-- Report (Laporan & Dokumen Publik) -->
    <a href="{{ route('info.documents') }}" 
       class="nav-item nav-link {{ Request::is('documents') ? 'active' : '' }}">
       Report
    </a>
    
    <!-- Contact Us (Wajib ada) -->
    {{-- <a href="{{ route('contact.show') }}" 
       class="nav-item nav-link {{ Request::is('contact') ? 'active' : '' }}">
       Contact Us
    </a> --}}
    
    <!-- Admin Login (Wajib ada) -->
    {{-- <a href="{{ route('login') }}" 
       class="nav-item nav-link {{ Request::is('dash-log') ? 'active' : '' }}">
       Admin
    </a> --}}
</div>

<!-- Tombol Coral Adopt -->
<a href="{{ url('/under-develop')}}" 
   class="btn btn-primary rounded-pill d-inline-flex flex-shrink-0 py-2 px-4" 
   style="background-color: #2B7BF3 !important; border-color: #2B7BF3 !important;">
   Coral Adopt
</a>