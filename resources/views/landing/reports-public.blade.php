@extends('layout.layout')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4" style="font-family: 'Playfair Display', serif; font-weight: 700;">Laporan & Dokumen Resmi</h1>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <p class="text-center lead mb-5">Dokumen dan Laporan penting dari Pandanan Marine Technopark dapat diunduh dari halaman ini.</p>

            <ul class="list-group shadow-sm mb-5">
                @forelse($reports as $report)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        
                        <div class="report-title-wrapper">
                            <h5 class="mb-0">{{ $report->title }}</h5> 
                            <small class="text-muted">Diunggah: {{ $report->created_at->format('d M Y') }}</small>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="{{ Storage::url($report->file_path) }}" target="_blank" class="btn btn-sm btn-outline-info me-2">
                                <i class="fas fa-eye"></i> Lihat Dokumen
                            </a>
                            
                            <a href="{{ Storage::url($report->file_path) }}" download class="btn btn-sm btn-primary">
                                <i class="fas fa-download"></i> Unduh
                            </a>
                        </div>

                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Belum ada dokumen yang diunggah.</li>
                @endforelse
            </ul>
            
            <p class="text-center mt-5">Informasi terbaru dapat dipantau di media sosial: 
                <a href="#">Facebook</a>, <a href="#">Instagram</a>, <a href="#">Tiktok</a>, dan <a href="#">Youtube</a>.
            </p>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>

.report-title-wrapper h5 {
    font-weight: 600;
    color: #004d40; 
}
</style>
@endpush