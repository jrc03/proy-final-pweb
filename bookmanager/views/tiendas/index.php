<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Tienda.php';
require __DIR__ . '/_fields.php';

$modelo = new Tienda((new Database())->getConnection());
$tiendas = $modelo->getAll();
$pageTitle = 'Tiendas';
$activePage = 'tiendas';

require __DIR__ . '/../../includes/header.php';
?>
<div class="page-heading d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <h1 class="mb-0">Tiendas</h1>
    <a href="<?= e(appUrl('views/tiendas/crear.php')) ?>" class="btn btn-primary">Crear tienda</a>
</div>

<section class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Listado de tiendas</caption>
            <thead>
                <tr>
                    <?php foreach ($camposTienda as $campo): ?>
                        <th scope="col"><?= e($campo['label']) ?></th>
                    <?php endforeach; ?>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tiendas as $tienda): ?>
                    <?php $query = '?id=' . rawurlencode($tienda['id_tienda']); ?>
                    <tr>
                        <?php foreach ($camposTienda as $nombre => $campo): ?>
                            <td><?= e($tienda[$nombre]) ?></td>
                        <?php endforeach; ?>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?= e(appUrl('views/tiendas/editar.php' . $query)) ?>"
                                    class="btn btn-sm btn-outline-primary"
                                    aria-label="Editar <?= e($tienda['nombre_tienda']) ?>">Editar</a>
                                <a href="<?= e(appUrl('views/tiendas/eliminar.php' . $query)) ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    aria-label="Eliminar <?= e($tienda['nombre_tienda']) ?>">Eliminar</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($tiendas === []): ?>
                    <tr>
                        <td colspan="9" class="text-center text-body-secondary py-4">No hay tiendas registradas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
