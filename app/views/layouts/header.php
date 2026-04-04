<?php $currentUser = $_SESSION['user'] ?? null; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? APP_NAME) ?> - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .card { border: 0; border-radius: 1rem; }
    </style>
</head>
<body>
<?php if ($currentUser): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= APP_URL ?>/dashboard">AdminPro MVC</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuApp">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuApp">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/users">Usuarios</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/roles">Roles</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/departments">Departamentos</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3 text-white">
                <span><?= htmlspecialchars($currentUser['name']) ?></span>
                <a href="<?= APP_URL ?>/auth/logout" class="btn btn-outline-light btn-sm">Salir</a>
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
