<?php
// header.php - Template Atas & Navigasi (Sesuai Tampilan Versi MVC)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Klinik Hewan' ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --mono-dark: #18181b;
            --mono-gray: #71717a;
            --mono-light: #f4f4f5;
            --mono-border: #e4e4e7;
        }
        body { 
            background-color: #fafafa; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
            color: #18181b;
        }
        .content { flex: 1; padding: 28px 0; }
        .navbar-mono {
            background-color: var(--mono-dark) !important;
            border-bottom: 1px solid #27272a;
        }
        .card {
            border: 1px solid var(--mono-border);
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .btn-dark {
            background-color: var(--mono-dark);
            border-color: var(--mono-dark);
        }
        .btn-dark:hover {
            background-color: #27272a;
            border-color: #27272a;
        }
        .btn-outline-dark {
            color: var(--mono-dark);
            border-color: var(--mono-dark);
        }
        .btn-outline-dark:hover {
            background-color: var(--mono-dark);
            color: #ffffff;
        }
        .nav-pills .nav-link.active {
            background-color: var(--mono-dark);
        }
        .nav-pills .nav-link {
            color: var(--mono-dark);
        }
        .badge-mono-dark {
            background-color: var(--mono-dark);
            color: #ffffff;
        }
        .badge-mono-light {
            background-color: var(--mono-light);
            color: var(--mono-dark);
            border: 1px solid var(--mono-border);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-mono shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Klinik Hewan
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'pemilik'): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard_pemilik.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="tambah_hewan.php">+ Tambah Hewan</a></li>
                    <li class="nav-item"><a class="nav-link" href="buat_janji.php">Buat Janji</a></li>
                    <li class="nav-item"><a class="nav-link" href="riwayat.php">Riwayat & Tagihan</a></li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'dokter'): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard_dokter.php">Antrean Pasien</a></li>
                    <li class="nav-item"><a class="nav-link" href="rekam_medis.php">Arsip Rekam Medis</a></li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">
                <?php if (isset($_SESSION['role'])): ?>
                    <li class="nav-item me-3 text-light small">
                        Masuk: <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong> (<?= ucfirst($_SESSION['role']) ?>)
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="index.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="content">
    <div class="container">
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-dark alert-dismissible fade show border" role="alert">
                <i class="bi bi-check2-circle me-1"></i> <?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-secondary alert-dismissible fade show border border-dark" role="alert">
                <i class="bi bi-exclamation-circle me-1"></i> <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
