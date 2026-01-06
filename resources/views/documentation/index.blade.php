@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center" 
             style="background: linear-gradient(135deg, #0d6efd, #00b4d8); color: #fff;">
            <h4 class="card-title mb-0">Dokumentasi Rapat</h4>
            <a href="{{ route('documentation.create') }}" class="btn btn-light text-primary fw-bold">
                <i class="fas fa-plus"></i> Tambah Dokumentasi
            </a>
        </div>
        <div class="card-body">
            <table id="documentationTable" class="table table-striped table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Rapat</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documentations as $doc)
                        <tr>
                            <td>{{ $doc->presence->nama_kegiatan ?? '-' }}</td>
                            <td>{{ $doc->title }}</td>
                            <td>{{ $doc->description }}</td>
                            <td>
                                @if($doc->file)
                                    @php
                                        $extension = pathinfo($doc->file, PATHINFO_EXTENSION);
                                    @endphp

                                    @if(in_array(strtolower($extension), ['jpg','jpeg','png','gif']))
                                        <img src="{{ asset('storage/'.$doc->file) }}" 
                                             alt="Dokumentasi" 
                                             style="width: 80px; height:auto; border-radius: 5px; object-fit: cover; cursor:pointer;"
                                             data-bs-toggle="modal"
                                             data-bs-target="#imageModal"
                                             data-src="{{ asset('storage/'.$doc->file) }}">
                                    @else
                                        <a href="{{ asset('storage/'.$doc->file) }}" target="_blank">Lihat File</a>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td class="d-flex gap-1">
                                <!-- Tombol Edit -->
                                <a href="{{ route('documentation.edit', $doc->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('documentation.destroy', $doc->id) }}" method="POST" 
                                      onsubmit="return confirm('Hapus dokumentasi?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($documentations->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center">Belum ada dokumentasi.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal untuk preview gambar --}}
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-body p-0">
        <img src="" alt="Preview" id="modalImage" class="img-fluid w-100">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        $('#documentationTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari dokumentasi...",
                paginate: {
                    previous: "<",
                    next: ">"
                },
                lengthMenu: "Tampilkan _MENU_ entri"
            },
        });

        // Preview gambar di modal
        $('#imageModal').on('show.bs.modal', function (event) {
            var img = $(event.relatedTarget); // element yang diklik
            var src = img.data('src');       // ambil data-src
            var modal = $(this);
            modal.find('#modalImage').attr('src', src);
        });
    });
</script>
@endpush
