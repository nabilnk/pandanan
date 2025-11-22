@extends('layout.adminlayout')

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-4">Edit Laporan: {{ $report->title }}</h3>
    <form id="reportForm" action="{{ route('reports.update', $report) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm">
        @csrf
        @method('PUT') 
        
        <div class="mb-3">
            <label for="title" class="form-label">Judul Laporan</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $report->title) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="current_file" class="form-label">File Saat Ini</label>
            <p><a href="{{ Storage::url($report->file_path) }}" target="_blank">Lihat File</a></p>
        </div>
        
        <div class="mb-3">
            <label for="file" class="form-label">Ganti File (Kosongkan jika tidak diganti)</label>
            <input type="file" class="form-control" id="file" name="file">
            <div class="form-text">Maksimal 5MB.</div>
        </div>

        <div id="alertContainer" class="mb-3"></div>

        <button type="submit" id="submitBtn" class="btn btn-primary">Perbarui Laporan</button>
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


        const formData = new FormData(this);

        formData.append('_method', 'PUT'); 

      
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST', 
            data: formData, 
            processData: false, 
            contentType: false, 
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response, status, xhr) {

                window.location.href = "{{ route('reports.index') }}";
            },
            error: function(xhr) {

                button.prop('disabled', false);
                button.html('Perbarui Laporan');

                let errorHtml = '<div class="alert alert-danger"><ul>';
                
       
                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        errorHtml += '<li>' + value[0] + '</li>';
                    });
                } else {
                    errorHtml += '<li>Terjadi kesalahan saat memperbarui. Cek koneksi Anda.</li>';
                }
                errorHtml += '</ul></div>';
                
                alertContainer.html(errorHtml);
                $('html, body').animate({ scrollTop: 0 }, 'slow'); 
            }
        });
    });
});
</script>
@endpush