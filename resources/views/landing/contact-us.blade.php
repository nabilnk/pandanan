@extends('layout.layout')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="text-center mb-4">Hubungi Kami</h1>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="subject" class="form-label">Subjek</label>
                    <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject') }}" required>
                    @error('subject') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="body" class="form-label">Pesan Anda</label>
                    <textarea class="form-control" id="body" name="body" rows="5" required>{{ old('body') }}</textarea>
                    @error('body') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary custom-btn">Kirim Pesan</button>
                </div>
            </form>

            <hr class="my-5">

            <h2 class="text-center mb-3">Kontak Cepat</h2>
            <p class="text-center">Jika Anda membutuhkan respons lebih cepat, silakan hubungi kami melalui WhatsApp.</p>
            <div class="d-grid col-lg-6 mx-auto">
                {{-- NOMOR DUMMY --}}
                <a href="https://wa.me/628123456789" target="_blank" class="btn btn-success custom-btn">
                    <i class="fab fa-whatsapp"></i> WhatsApp Admin
                </a>
            </div>
        </div>
    </div>
</section>
@endsection