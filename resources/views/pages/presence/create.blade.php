@extends('layouts.app')

@section('content')
<div class="container my-5">

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header rounded-top-4 text-white" 
             style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="card-title mb-0 fw-bold">
                        Tambah Kegiatan
                    </h4>
                </div>
                <div class="col text-end">
                    <a href="{{ route('presence.index') }}" 
                       class="btn btn-light btn-sm fw-semibold shadow-sm">
                        ⬅️ Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('presence.store') }}" method="post">
                @csrf

                <div class="mb-3">
                    <label for="nama_kegiatan" class="form-label fw-semibold">Nama Kegiatan</label>
                    <input type="text" class="form-control rounded-3 shadow-sm" 
                           name="nama_kegiatan" id="nama_kegiatan" 
                           value="{{ old('nama_kegiatan') }}">
                    @error('nama_kegiatan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tgl_kegiatan" class="form-label fw-semibold">Tanggal Kegiatan</label>
                    <input type="date" class="form-control rounded-3 shadow-sm" 
                           name="tgl_kegiatan" id="tgl_kegiatan" 
                           value="{{ old('tgl_kegiatan') }}">
                    @error('tgl_kegiatan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="waktu_mulai" class="form-label fw-semibold">Waktu Mulai</label>
                    <input type="time" class="form-control rounded-3 shadow-sm" 
                           name="waktu_mulai" id="waktu_mulai" 
                           value="{{ old('waktu_mulai') }}">
                    @error('waktu_mulai')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status Rapat</label>
                    <select name="status" id="status" class="form-select rounded-3 shadow-sm">
                        <option value="">-- Pilih Status --</option>
                        <option value="terjadwal" {{ old('status') == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="berlangsung" {{ old('status') == 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary fw-semibold shadow-sm rounded-3 px-4">
                        💾 Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
