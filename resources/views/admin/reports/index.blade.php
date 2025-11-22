@extends('layout.adminlayout') 

@section('content')
<div class="container-fluid py-4">
    <h3 class="mb-4">Manajemen Laporan</h3>
    <a href="{{ route('reports.create') }}" class="btn btn-primary mb-3">Tambah Laporan Baru</a>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <table class="table table-bordered bg-white shadow-sm">
        <thead>
            <tr><th>No</th><th>Judul</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse (\App\Models\Report::all() as $report)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $report->title }}</td>
                <td>
                    <a href="{{ Storage::url($report->file_path) }}" target="_blank" class="btn btn-sm btn-info">Lihat File</a>
                    <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-warning">Edit</a>
                    
                    <!-- Tombol Pemicu Modal Delete -->
                    <button type="button" 
                            class="btn btn-sm btn-danger delete-btn" 
                            data-report-id="{{ $report->id }}"> 
                            Hapus
                    </button>
                    
                    <form id="delete-form-{{ $report->id }}" action="{{ route('reports.destroy', $report) }}" method="POST" style="display:none;">
                        @csrf @method('DELETE')
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center">Belum ada laporan yang diunggah.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    // 1. Logika Pemicu Modal Manual (Tombol yang di klik)
    $('.delete-btn').on('click', function() {
        const reportId = $(this).data('report-id');
        const actionUrl = "{{ route('reports.destroy', ':id') }}";
        const finalUrl = actionUrl.replace(':id', reportId);
        
        
        $('#deleteForm').attr('action', finalUrl);
        
        
        $('#deleteModal').modal('show');
    });

    // 2. Logika Submit Form Hapus di dalam Modal
    $('#deleteForm').on('submit', function(e) {
        e.preventDefault(); 
        const deleteButton = $('#deleteButton');
        const originalHtml = deleteButton.html();

        deleteButton.prop('disabled', true);
        deleteButton.html('<i class="fas fa-spinner fa-spin"></i> Menghapus...');
        
        // Submit Form AJAX
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST', 
            data: $(this).serialize(),
            success: function(response) {

                $('#deleteModal').modal('hide');

                window.location.href = "{{ route('reports.index') }}"; 
            },
            error: function() {
                alert('Gagal menghapus laporan. Silakan coba lagi.');
                $('#deleteModal').modal('hide');
                deleteButton.prop('disabled', false);
                deleteButton.html(originalHtml);
            }
        });
    });

    // 3. Reset tombol saat modal tertutup
    $('#deleteModal').on('hide.bs.modal', function () {
        $('#deleteButton').prop('disabled', false).html('Ya, Hapus!');
    });
});
</script>
@endpush