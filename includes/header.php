<?php
/**
 * Cabecera común: <head>, barra superior y menú lateral (AdminLTE 4 / Bootstrap 5).
 *
 * Antes de incluirlo, cada página define:
 *   $raiz          Ruta relativa a la carpeta raíz ('' en index.php, '../../' en views/x/)
 *   $tituloPagina  Título que se muestra arriba
 *   $seccion       'inicio' | 'tiendas' | 'titulos' (marca el menú activo)
 *   $migas         (opcional) [['texto' => ..., 'url' => ...], ...]
 */
$raiz         = $raiz ?? '';
$tituloPagina = $tituloPagina ?? 'BookManager';
$seccion      = $seccion ?? 'inicio';
$migas        = $migas ?? [];

$activo = fn(string $s): string => $seccion === $s ? ' active' : '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina) ?> | BookManager</title>
    <link rel="stylesheet" href="<?= $raiz ?>assets/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= $raiz ?>assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= $raiz ?>assets/css/app.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <!-- Barra superior -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Mostrar u ocultar menú">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="<?= $raiz ?>index.php" class="nav-link">Inicio</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link text-body-secondary"><i class="bi bi-book-half me-1"></i>Librería BookManager</span>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Menú lateral -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= $raiz ?>index.php" class="brand-link">
                <i class="bi bi-journal-bookmark-fill brand-image opacity-75 fs-4"></i>
                <span class="brand-text fw-light">BookManager</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="navigation" aria-label="Menú principal">
                    <li class="nav-header">GENERAL</li>
                    <li class="nav-item">
                        <a href="<?= $raiz ?>index.php" class="nav-link<?= $activo('inicio') ?>">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Inicio</p>
                        </a>
                    </li>
                    <li class="nav-header">GESTIÓN</li>
                    <li class="nav-item">
                        <a href="<?= $raiz ?>views/tiendas/index.php" class="nav-link<?= $activo('tiendas') ?>">
                            <i class="nav-icon bi bi-shop"></i>
                            <p>Tiendas</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $raiz ?>views/titulos/index.php" class="nav-link<?= $activo('titulos') ?>">
                            <i class="nav-icon bi bi-book"></i>
                            <p>Títulos</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Contenido -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0"><?= e($tituloPagina) ?></h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="<?= $raiz ?>index.php">Inicio</a></li>
                            <?php foreach ($migas as $miga): ?>
                                <?php if (!empty($miga['url'])): ?>
                                    <li class="breadcrumb-item"><a href="<?= e($miga['url']) ?>"><?= e($miga['texto']) ?></a></li>
                                <?php else: ?>
                                    <li class="breadcrumb-item active" aria-current="page"><?= e($miga['texto']) ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <?php mostrarFlash(); ?>
