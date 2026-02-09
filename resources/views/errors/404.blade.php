<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan - SIPMAS</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .error-container {
            text-align: center;
            max-width: 600px;
            padding: 40px;
        }

        /* Efek Teks 404 */
        .error-code {
            font-size: 8rem;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0;
            position: relative;
            display: inline-block;
        }

        /* Ikon kecil di samping angka */
        .error-icon {
            font-size: 2rem;
            color: #0d6efd;
            position: absolute;
            top: 20px;
            right: -30px;
            animation: bounce 2s infinite;
        }

        .error-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #343a40;
            margin-top: 10px;
        }

        .error-desc {
            color: #6c757d;
            margin-bottom: 30px;
            font-size: 1rem;
        }

        .btn-home {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
            color: white;
        }

        /* Animasi */
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-10px);}
            60% {transform: translateY(-5px);}
        }

        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="container fade-in">
        <div class="row justify-content-center">
            <div class="col-md-8 error-container">

                <div class="position-relative d-inline-block">
                    <h1 class="error-code">404</h1>
                    <i class="bi bi-exclamation-circle-fill error-icon"></i>
                </div>

                <h2 class="error-title">Oops! Halaman Tidak Ditemukan</h2>
                <p class="error-desc">
                    Sepertinya halaman yang Anda cari telah dipindahkan, dihapus, atau tidak tersedia saat ini.
                </p>

                <a href="{{ url('/') }}" class="btn btn-primary btn-home">
                    <i class="bi bi-house-door-fill me-2"></i> Kembali
                </a>

                <div class="mt-4 text-muted small">
                    &copy; {{ date('Y') }} SIPMAS - Sistem Pengaduan Masyarakat Sekolah
                </div>
            </div>
        </div>
    </div>

</body>
</html>
