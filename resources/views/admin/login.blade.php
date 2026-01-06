<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Admin - Rapat.id</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #00b4d8);
      color: #fff;
    }
    .welcome-text {
      font-size: 2rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: 25px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
      animation: fadeInDown 1s ease-in-out;
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

<div class="container" style="max-width: 900px;">
  {{-- Teks Selamat Datang --}}
  <h2 class="welcome-text">
    👋 Selamat Datang di <span class="fw-bold">Rapat.id</span><br>
    <small class="fw-light">Kelola rapat lebih mudah, cepat, dan efisien</small>
  </h2>

  <div class="row justify-content-center align-items-stretch">

    {{-- Kolom kiri: Deskripsi Website dan Role Admin --}}
    <div class="col-md-6 mb-4 mb-md-0 d-flex">
      <div class="card shadow-lg p-4 w-100 h-100" style="border-radius: 15px;">
        <h4 class="text-primary mb-3"><i class="fas fa-info-circle"></i> Tentang Rapat.id</h4>
        <p class="text-muted">
          <b>Rapat.id</b> adalah aplikasi manajemen rapat berbasis website yang membantu
          proses absensi, pencatatan jadwal, serta dokumentasi rapat secara mudah & efisien.
        </p>

        <h5 class="mt-3 text-secondary"><i class="fas fa-user-cog"></i> Role Admin</h5>
        <ul class="text-muted">
          <li><i class="fas fa-calendar-check text-success"></i> Mengelola jadwal rapat</li>
          <li><i class="fas fa-users text-info"></i> CRUD data rapat & peserta</li>
          <li><i class="fas fa-history text-warning"></i> Melihat riwayat rapat</li>
          <li><i class="fas fa-file-alt text-danger"></i> Mengatur dokumentasi rapat</li>
        </ul>
      </div>
    </div>

    {{-- Kolom kanan: Form Login --}}
    <div class="col-md-6 d-flex">
      <div class="card shadow-lg p-4 w-100 h-100 d-flex flex-column" style="border-radius: 15px;">
        <h3 class="text-center mb-3 text-primary">
          <i class="fas fa-user-shield"></i> Login Admin
        </h3>
        <p class="text-muted text-center mb-4">Akses dashboard dan kelola rapat di <b>Rapat.id</b></p>

        {{-- Error message --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="d-flex flex-column h-100">
          @csrf
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email admin" required autofocus>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
          </div>

          <div class="mt-auto">
            <button type="submit" class="btn btn-primary w-100">Login</button>
            <!-- <div class="text-center mt-3">
                <p class="mb-1">Belum punya akun admin?</p>
                <a href="{{ route('admin.register') }}" class="btn btn-outline-secondary w-100">Daftar Admin</a>
            </div> -->
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

</body>
</html>
