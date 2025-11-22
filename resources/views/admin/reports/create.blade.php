@extends('layout.adminlayout')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-4">Unggah Laporan Baru</h3>

     @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form id="reportForm" action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm">
        @csrf
        
        <div class="mb-3">
            <label for="title" class="form-label">Judul Laporan</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
        </div>
        <div class="mb-3">
            <label for="file" class="form-label">File Dokumen/Gambar</label>
            <input type="file" class="form-control" id="file" name="file" required>
        </div>

         <div id="alertContainer" class="mb-3"></div>

        <button type="submit" id="submitBtn" class="btn btn-primary">Unggah Laporan</button>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

@push('scripts') 
<script>
$(document).ready(function() {
    $('#reportForm').on('submit', function(e) {
        e.preventDefault(); 

        const button = $('#submitBtn');
        const alertContainer = $('#alertContainer');
        
        button.prop('disabled', true);
        button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...');
        alertContainer.empty(); 

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: new FormData(this), 
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response, status, xhr) {

                window.location.href = "{{ route('reports.index') }}" + "?status=success";
            },
            error: function(xhr) {

                button.prop('disabled', false);
                button.html('Unggah Laporan');

                let errorHtml = '<div class="alert alert-danger"><ul>';
                
    
                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        errorHtml += '<li>' + value[0] + '</li>';
                    });
                } else {
                    errorHtml += '<li>Terjadi kesalahan saat mengunggah. Cek koneksi Anda.</li>';
                }
                errorHtml += '</ul></div>';
                
                alertContainer.html(errorHtml);
            }
        });
    });
});
</script>
@endpush