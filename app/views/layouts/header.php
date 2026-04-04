<?php $currentUser = $_SESSION['user'] ?? null; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? APP_NAME) ?> - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-main: #f4f7fb;
            --bg-card: #ffffff;
            --text-main: #17212f;
            --muted: #6c7a89;
            --brand: #3b82f6;
        }
        body {
            background: radial-gradient(circle at top right, #e9f2ff, var(--bg-main));
            color: var(--text-main);
            transition: background-color .25s ease, color .25s ease;
        }
        body.theme-dark {
            --bg-main: #0d1117;
            --bg-card: #161b22;
            --text-main: #e6edf3;
            --muted: #9ca3af;
            --brand: #60a5fa;
            background: linear-gradient(120deg, #0b1020, #0d1117);
        }
        .card {
            border: 0;
            border-radius: 1rem;
            background: var(--bg-card);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }
        .card-modern {
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .page-title {
            font-weight: 700;
            letter-spacing: .2px;
        }
        .text-secondary {
            color: var(--muted) !important;
        }
        .navbar {
            backdrop-filter: blur(8px);
        }
        .theme-switch {
            border-radius: 999px;
        }
    </style>
</head>
<body>
<?php if ($currentUser): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= APP_URL ?>/dashboard"><i class="bi bi-grid-1x2-fill me-2"></i>AdminPro MVC</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuApp">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuApp">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/dashboard"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/users"><i class="bi bi-people me-1"></i>Usuarios</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/roles"><i class="bi bi-person-badge me-1"></i>Roles</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/departments"><i class="bi bi-diagram-3 me-1"></i>Departamentos</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3 text-white">
                <button id="themeToggle" class="btn btn-outline-light btn-sm theme-switch" type="button" title="Cambiar tema">
                    <i class="bi bi-moon-stars"></i>
                </button>
                <span><?= htmlspecialchars($currentUser['name']) ?></span>
                <a href="<?= APP_URL ?>/auth/logout" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Salir</a>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>
<div class="container pb-4">
<?php if ($msg = get_flash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($msg = get_flash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
