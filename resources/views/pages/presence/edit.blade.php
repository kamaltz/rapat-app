@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header text-white" 
             style="background: linear-gradient(135deg, #0d6efd, #00b4d8);">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i> Edit Kegiatan
                    </h4>
                </div>
                <div class="col text-end">
                    <a href="{{ route('presence.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('presence.update', $presence->id) }}" method="post">
                @csrf
                @method('put')

                {{-- Nama Kegiatan --}}
                <div class="mb-3">
                    <label for="nama_kegiatan" class="fw-bold">Nama Kegiatan</label>
                    <input type="text" class="form-control" name="nama_kegiatan" id="nama_kegiatan" 
                        value="{{ old('nama_kegiatan', $presence->nama_kegiatan) }}">
                    @error('nama_kegiatan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Kegiatan --}}
                <div class="mb-3">
                    <label for="tgl_kegiatan" class="fw-bold">Tanggal Kegiatan</label>
                    <input type="date" class="form-control" name="tgl_kegiatan" id="tgl_kegiatan" 
                        value="{{ old('tgl_kegiatan', date('Y-m-d', strtotime($presence->tgl_kegiatan))) }}">
                    @error('tgl_kegiatan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Waktu Mulai --}}
                <div class="mb-3">
                    <label for="waktu_mulai" class="fw-bold">Waktu Mulai</label>
                    <input type="time" class="form-control" name="waktu_mulai" id="waktu_mulai" 
                        value="{{ old('waktu_mulai', $presence->waktu_mulai) }}">
                    @error('waktu_mulai')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label for="status" class="fw-bold">Status Rapat</label>
                    <select class="form-control" name="status" id="status">
                        <option value="terjadwal" {{ old('status', $presence->status) == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="berlangsung" {{ old('status', $presence->status) == 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="selesai" {{ old('status', $presence->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ old('status', $presence->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
