<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maroon Optik</title>

    <!-- bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- bootstrap icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- google fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background-color: #f0f6ff;
            min-height: 100vh;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #1341b0, #1a56db);
            box-shadow: 0 4px 20px rgba(26,86,219,.25);
            padding: 0.9rem 0;
        }

        .page-wrapper {
            padding: 2rem 0 3rem;
            font-style: normal;
        }
    </style>
</head>
<body>

<!-- navbar -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="index.php">
            <div class="bg-white rounded-3 d-flex align-items-center justify-content-center"
                style="width:42px;height:42px;">
                <i class="bi bi-eyeglasses fs-4" style="color:#1a56db;"></i>
            </div>
            <div>
                <div style="font-size:1.4rem;font-weight:800;color:#fff;">
                    Maroon <span style="color:#38bdf8;">Optik</span>
                </div>
                <div style="font-size:0.72rem;color:rgba(255,255,255,.65);">
                    Kacamata Premium & Lensa Berkualitas
                </div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center gap-1 mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link fw-500 text-white" href="index.php">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-500 text-white" href="produk.php">
                        <i class="bi bi-grid me-1"></i>Produk
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="page-wrapper">