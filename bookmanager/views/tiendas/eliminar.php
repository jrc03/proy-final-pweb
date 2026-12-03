<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Tienda.php';
require __DIR__ . '/_fields.php';

$id = requestId($camposTienda['id_tienda']['max']);
$modelo = new Tienda((new Database())->getConnection());
$tienda = $modelo->getById($id);

if ($tienda === null) {
    notFound('La tienda solicitada no existe.');
}

$errorConfirmacion = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();

    if (postText('confirmar') === '1') {
        if (!$modelo->delete($tienda['id_tienda'])) {
            notFound('La tienda solicitada no existe.');
        }

        setFlash('La tienda se eliminó correctamente.');
        redirectTo('views/tiendas/index.php');
    }

    $errorConfirmacion = true;
    http_response_code(422);
}

$pageTitle = 'Eliminar tienda';
$activePage = 'tiendas';
$formAction = appUrl('views/tiendas/eliminar.php?id=' . rawurlencode($tienda['id_tienda']));

require __DIR__ . '/../../includes/header.php';
?>
<div class="page-heading mb-4">
    <h1 class="mb-0"><?= e($pageTitle) ?></h1>
</div>

<section class="card">
    <div class="card-body p-4">
        <?php if ($errorConfirmacion): ?>
            <div class="alert alert-danger" role="alert">Confirma la eliminación con el botón de este formulario.</div>
        <?php endif; ?>

        <p class="mb-3">¿Quieres eliminar esta tienda de forma permanente?</p>
        <dl class="row mb-3">
            <?php foreach ($camposTienda as $nombre => $campo): ?>
                <dt class="col-sm-4"><?= e($campo['label']) ?></dt>
                <dd class="col-sm-8"><?= e($tienda[$nombre]) ?></dd>
            <?php endforeach; ?>
        </dl>

        <form method="post" action="<?= e($formAction) ?>" class="d-flex flex-wrap gap-2">
            <?= csrfField() ?>
            <button type="submit" name="confirmar" value="1" class="btn btn-danger">Eliminar tienda</button>
            <a href="<?= e(appUrl('views/tiendas/index.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
