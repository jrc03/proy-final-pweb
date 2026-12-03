<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Inicio';
$activePage = 'inicio';
require __DIR__ . '/includes/header.php';
?>
<section class="welcome-panel" aria-labelledby="welcome-title">
    <div class="welcome-content">
        <h1 id="welcome-title">Gestión de librería</h1>
        <p>Consulta y actualiza las tiendas y los títulos de tu catálogo.</p>
    </div>
    <div class="spines" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
</section>

<div class="row g-4 module-grid">
    <div class="col-md-6">
        <section class="card module-card h-100">
            <div class="card-body">
                <span class="module-symbol" aria-hidden="true">▤</span>
                <h2 class="h4">Tiendas</h2>
                <p class="text-muted">Consulta las sucursales, sus direcciones y sus términos comerciales.</p>
                <a class="btn btn-primary" href="<?= e(appUrl('views/tiendas/index.php')) ?>">Ver tiendas</a>
            </div>
        </section>
    </div>
    <div class="col-md-6">
        <section class="card module-card h-100">
            <div class="card-body">
                <span class="module-symbol" aria-hidden="true">▥</span>
                <h2 class="h4">Títulos</h2>
                <p class="text-muted">Gestiona los títulos del catálogo y la editorial asociada a cada uno.</p>
                <a class="btn btn-primary" href="<?= e(appUrl('views/titulos/index.php')) ?>">Ver títulos</a>
            </div>
        </section>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
