<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ env('APP_NAME') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .05);
        }

        .card-header {
            border-radius: 1rem 1rem 0 0 !important;
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: white;
        }

        .signature-pad {
            border: 2px dashed #ccc;
            border-radius: 8px;
            width: 100%;
            height: 150px;
        }

        .table-borderless td {
            padding: .4rem .75rem;
        }
    </style>
</head>

<body>
    <div class="container my-5">

        <!-- Header Kegiatan -->
        <div class="card mb-4">
            <div class="card-header text-center">
                <h3 class="fw-bold">{{ env('APP_NAME') }}</h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="p-3 border rounded bg-light">
                            <h6 class="text-muted mb-1">Nama Kegiatan</h6>
                            <p class="fw-semibold mb-0 text-primary">{{ $presence->nama_kegiatan }}</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="p-3 border rounded bg-light">
                            <h6 class="text-muted mb-1">Tanggal Kegiatan</h6>
                            <p class="fw-semibold mb-0 text-success">
                                {{ date('d-m-Y', strtotime($presence->tgl_kegiatan)) }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light">
                            <h6 class="text-muted mb-1">Waktu Mulai</h6>
                            <p class="fw-semibold mb-0 text-danger">
                                {{ date('H:i', strtotime($presence->tgl_kegiatan)) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row Utama -->
        <div class="row g-4">

            <!-- Form Absen -->
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Form Absen</h5>
                    </div>
                    <div class="card-body">
                        <form id="form-absen" action="{{ route('absen.save', $presence->id) }}" method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama">
                                @error('nama')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="jabatan" class="form-label">Jabatan</label>
                                <input type="text" class="form-control" id="jabatan" name="jabatan">
                                @error('jabatan')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="asal_instansi" class="form-label">Asal Instansi</label>
                                <input type="text" class="form-control" id="asal_instansi" name="asal_instansi">
                                @error('asal_instansi')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tanda_tangan" class="form-label">Tanda Tangan</label>
                                <div class="form-control p-0 mb-2">
                                    <!-- Tambahkan width & height -->
                                    <canvas id="signature-pad" class="signature-pad" width="400" height="150"></canvas>
                                </div>
                                <textarea name="signature" id="signature64" class="d-none"></textarea>
                                @error('signature')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <button type="button" id="clear" class="btn btn-sm btn-outline-danger mt-2">
                                    🗑 Clear
                                </button>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Daftar Kehadiran -->
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Daftar Kehadiran</h5>
                    </div>
                    <div class="card-body" style="overflow-x:auto;">
                        {{ $dataTable->table() }}
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Signature Pad (CDN resmi) -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.js"></script>

    <script>
        $(function () {
            let canvas = document.getElementById('signature-pad');
            let signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 0)',
                penColor: 'rgb(0, 0, 0)',
            });

            // Resize agar responsive
            function resizeCanvas() {
                let ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePad.clear();
            }
            window.addEventListener("resize", resizeCanvas);
            resizeCanvas();

            // simpan tanda tangan ke textarea hidden
            function saveSignature() {
                if (!signaturePad.isEmpty()) {
                    $('#signature64').val(signaturePad.toDataURL());
                }
            }

            canvas.addEventListener("mouseup", saveSignature);
            canvas.addEventListener("touchend", saveSignature);

            // tombol clear
            $('#clear').on('click', function (e) {
                e.preventDefault();
                signaturePad.clear();
                $('#signature64').val('');
            });

            // disable tombol submit setelah klik
            $('#form-absen').on('submit', function () {
                saveSignature();
                $(this).find('button[type="submit"]').attr('disabled', 'disabled');
            });
        });
    </script>

    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
</body>

</html>
