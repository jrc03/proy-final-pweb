<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Titulo.php';

$modelo = new Titulo((new Database())->getConnection());
$titulos = $modelo->getAll();

$pageTitle = 'Títulos';
$activePage = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>
<div class="page-heading d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h1 class="mb-0"><?= e($pageTitle) ?></h1>
    <a class="btn btn-primary" href="<?= e(appUrl('views/titulos/crear.php')) ?>">Crear título</a>
</div>
<section class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Título</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Editorial</th>
                    <th scope="col" class="text-end">Precio</th>
                    <th scope="col" class="text-end">Avance</th>
                    <th scope="col" class="text-end text-nowrap">Total de ventas</th>
                    <th scope="col">Notas</th>
                    <th scope="col">Publicación</th>
                    <th scope="col">Contrato</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($titulos === []): ?>
                    <tr><td colspan="11" class="text-muted p-4">Aún no hay títulos registrados.</td></tr>
                <?php endif; ?>
                <?php foreach ($titulos as $titulo): ?>
                    <?php $id = rawurlencode($titulo['id_titulo']); ?>
                    <tr>
                        <th scope="row" class="text-nowrap"><?= e($titulo['id_titulo']) ?></th>
                        <td><?= e($titulo['titulo']) ?></td>
                        <td><?= e($titulo['tipo']) ?></td>
                        <td>
                            <?= e($titulo['nombre_pub'] ?? 'Editorial no disponible') ?>
                            <span class="d-block small text-muted"><?= e($titulo['id_pub']) ?></span>
                        </td>
                        <td class="text-end"><?= e($titulo['precio'] ?? '—') ?></td>
                        <td class="text-end"><?= e($titulo['avance'] ?? '—') ?></td>
                        <td class="text-end"><?= e($titulo['total_ventas'] ?? '—') ?></td>
                        <td><?= e($titulo['notas']) ?></td>
                        <td class="text-nowrap"><?= e($titulo['fecha_pub']) ?></td>
                        <td><?= e(match ($titulo['contrato']) { '1' => 'Sí', '0' => 'No', default => $titulo['contrato'] }) ?></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a class="btn btn-sm btn-outline-primary"
                                    href="<?= e(appUrl('views/titulos/editar.php?id=' . $id)) ?>"
                                    aria-label="Editar <?= e($titulo['titulo']) ?>">Editar</a>
                                <a class="btn btn-sm btn-outline-danger"
                                    href="<?= e(appUrl('views/titulos/eliminar.php?id=' . $id)) ?>"
                                    aria-label="Eliminar <?= e($titulo['titulo']) ?>">Eliminar</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
