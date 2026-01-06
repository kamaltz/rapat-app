@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background: linear-gradient(135deg, #0d6efd, #00b4d8); color: #fff;">
            <h4 class="card-title mb-0">Edit Dokumentasi</h4>
            <a href="{{ route('documentation.index') }}" class="btn btn-light text-primary fw-bold">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('documentation.update', $documentation->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="presence_id" class="form-label fw-semibold">Rapat</label>
                    <select name="presence_id" id="presence_id" class="form-select">
                        <option value="">-- Pilih Rapat --</option>
                        @foreach($presences as $p)
                            <option value="{{ $p->id }}" {{ old('presence_id', $documentation->presence_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_kegiatan }}
                            </option>
                        @endforeach
                    </select>
                    @error('presence_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul Dokumentasi</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $documentation->title) }}">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $documentation->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label fw-semibold">Upload File (opsional)</label>
                    <input type="file" name="file" id="file" class="form-control">
                    @if($documentation->file)
                        <div class="mt-2">
                            <span class="fw-semibold">File Saat Ini:</span><br>
                            @php
                                $extension = pathinfo($documentation->file, PATHINFO_EXTENSION);
                            @endphp
                            @if(in_array(strtolower($extension), ['jpg','jpeg','png','gif']))
                                <img src="{{ asset('storage/'.$documentation->file) }}" alt="Dokumentasi" style="width: 100px; border-radius: 5px;">
                            @else
                                <a href="{{ asset('storage/'.$documentation->file) }}" target="_blank">Lihat File</a>
                            @endif
                        </div>
                    @endif
                    @error('file')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button class="btn btn-primary fw-bold" type="submit">
                    <i class="fas fa-save"></i> Update
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
