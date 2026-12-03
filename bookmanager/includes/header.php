<?php

declare(strict_types=1);

$pageTitle ??= 'Inicio';
$activePage ??= '';
$navigation = [
    'inicio' => ['Inicio', 'index.php', '⌂'],
    'tiendas' => ['Tiendas', 'views/tiendas/index.php', '▤'],
    'titulos' => ['Títulos', 'views/titulos/index.php', '▥'],
];
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · BookManager</title>
    <link rel="icon" href="<?= e(appUrl('assets/favicon.png')) ?>" type="image/png">
    <link rel="stylesheet" href="<?= e(appUrl('assets/vendor/sb-admin.css')) ?>">
    <link rel="stylesheet" href="<?= e(appUrl('assets/bookmanager.css')) ?>">
</head>
<body class="sb-nav-fixed">
<a class="skip-link visually-hidden-focusable" href="#contenido">Saltar al contenido</a>
<header class="sb-topnav navbar navbar-expand">
    <a class="navbar-brand brand" href="<?= e(appUrl('index.php')) ?>">
        <span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span>
        BookManager
    </a>
    <button class="btn sidebar-toggle" id="sidebarToggle" type="button" aria-label="Alternar menú lateral" aria-controls="sidenavAccordion">
        <span aria-hidden="true">☰</span>
    </button>
    <span class="topbar-label d-none d-sm-inline">Gestión de librería</span>
</header>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav sb-sidenav-dark" id="sidenavAccordion" aria-label="Menú principal">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <?php foreach ($navigation as $key => [$label, $path, $symbol]): ?>
                        <a class="nav-link<?= $activePage === $key ? ' active' : '' ?>" href="<?= e(appUrl($path)) ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>>
                            <span class="nav-symbol" aria-hidden="true"><?= e($symbol) ?></span>
                            <?= e($label) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main id="contenido" class="app-content container-fluid">
            <?php if (is_string($flash)): ?>
                <div class="alert alert-success" role="status"><?= e($flash) ?></div>
            <?php endif; ?>
