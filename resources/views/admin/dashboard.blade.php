@extends('layouts.app')

@section('content')
<div class="container mt-4">
    {{-- Card utama --}}
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        {{-- Header dengan gradient --}}
        <div class="card-header text-white" 
             style="background: linear-gradient(135deg, #0d6efd, #00b4d8);">
            <h4 class="mb-0 d-flex align-items-center gap-2">
                <i class="fas fa-tachometer-alt"></i> Dashboard Admin
            </h4>
        </div>

        {{-- Body --}}
        <div class="card-body p-4">
            <h5 class="fw-bold">Selamat Datang, {{ auth('admin')->user()->name }} 👋</h5>
            <p class="text-muted">Senang melihat Anda kembali. Berikut ringkasan sistem hari ini:</p>

            {{-- Ringkasan (contoh bisa diisi data dari database) --}}
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="card text-bg-primary shadow-sm border-0 rounded-3">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-calendar-alt fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-0">Total Rapat</h6>
                                <span class="fw-bold">{{ $totalPresences }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card text-bg-success shadow-sm border-0 rounded-3">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-users fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-0">Peserta Aktif</h6>
                                <span class="fw-bold">48</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card text-bg-warning shadow-sm border-0 rounded-3">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-file-alt fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-0">Total Dokumentasi</h6>
                                <span class="fw-bold">{{ $totalDocumentations }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
