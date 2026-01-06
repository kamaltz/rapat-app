@extends('layouts.app')

@section('content')
<div class="container my-5">

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header rounded-top-4 text-white" 
             style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="card-title mb-0 fw-bold">
                        Daftar Kegiatan Rapat
                    </h4>
                </div>
                <div class="col text-end">
                    <a href="{{ route('presence.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                        ➕ Tambah Data
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                {{ $dataTable->table(['class' => 'table table-striped table-bordered align-middle w-100']) }}
            </div>
        </div>
    </div>

</div>
@endsection

@push('js')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });

        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            let url = $(this).attr('href');

            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                $.ajax({
                    type: 'DELETE',
                    url: url,
                    success: function(data) {
                        window.location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }
                });
            }
        });
    </script>
@endpush
