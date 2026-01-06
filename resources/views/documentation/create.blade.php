@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background: linear-gradient(135deg, #0d6efd, #00b4d8); color: #fff;">
            <h4 class="card-title mb-0">Tambah Dokumentasi</h4>
            <a href="{{ route('documentation.index') }}" class="btn btn-light text-primary fw-bold">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('documentation.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="presence_id" class="form-label fw-semibold">Rapat</label>
                    <select name="presence_id" id="presence_id" class="form-select">
                        <option value="">-- Pilih Rapat --</option>
                        @foreach($presences as $p)
                            <option value="{{ $p->id }}" {{ old('presence_id') == $p->id ? 'selected' : '' }}>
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
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label fw-semibold">Upload File (opsional)</label>
                    <input type="file" name="file" id="file" class="form-control">
                    @error('file')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button class="btn btn-primary fw-bold" type="submit">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
