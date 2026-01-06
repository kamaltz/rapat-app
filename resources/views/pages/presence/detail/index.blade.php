@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm rounded-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Detail Absen</h4>
            <div class="d-flex gap-2">
                <button type="button" onclick="copyLink()" class="btn btn-warning btn-sm">
                    <i class="bi bi-clipboard-fill"></i> Copy Link
                </button>
                <a href="{{ route('presence-detail.export-pdf', $presence->id) }}" target="_blank" class="btn btn-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
                </a>
                <a href="{{ route('presence.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <table class="table table-sm table-borderless">
                    <tbody>
                        <tr>
                            <td class="fw-bold" width="200">📌 Nama Kegiatan</td>
                            <td width="20">:</td>
                            <td>{{ $presence->nama_kegiatan }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold" width="180">📅 Tanggal Kegiatan</td>
                            <td >:</td>
                            <td>{{ date('d-m-Y', strtotime($presence->tgl_kegiatan)) }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold" width="180">⏰ Waktu Mulai</td>
                            <td>:</td>
                            <td>{{ date('H:i', strtotime($presence->tgl_kegiatan)) }} WIB</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- DataTable --}}
            <div class="table-responsive">
                {{ $dataTable->table(['class' => 'table table-striped table-bordered align-middle']) }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    function copyLink() {
        navigator.clipboard.writeText("{{ route('absen.index', $presence->slug) }}");
        alert('Link berhasil dicopy ke clipboard!');
    }
</script>

{{ $dataTable->scripts(attributes: ['type' => 'module']) }}

<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
    });

    $(document).on('click', '.btn-delete', function (e) {
        e.preventDefault();
        let url = $(this).attr('href');

        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'DELETE',
                url: url,
                success: function () {
                    window.location.reload();
                },
                error: function (xhr, status, error) {
                    console.log(error);
                }
            });
        }
    });
</script>
@endpush
