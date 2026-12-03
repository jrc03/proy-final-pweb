<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Titulo.php';

$id = requestId(6);
$modelo = new Titulo((new Database())->getConnection());
$titulo = $modelo->getById($id);
if ($titulo === null) {
    notFound('El título solicitado no existe.');
}

$errorConfirmacion = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    if (postText('confirmar') === '1') {
        if (!$modelo->delete($titulo['id_titulo'])) {
            notFound('El título solicitado no existe.');
        }

        setFlash('Título eliminado correctamente.');
        redirectTo('views/titulos/index.php');
    }

    $errorConfirmacion = true;
    http_response_code(422);
}

$pageTitle = 'Eliminar título';
$activePage = 'titulos';
$formAction = appUrl('views/titulos/eliminar.php?id=' . rawurlencode($titulo['id_titulo']));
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

        <p>¿Quieres eliminar <strong><?= e($titulo['titulo']) ?></strong> (<?= e($titulo['id_titulo']) ?>)?</p>
        <form method="post" action="<?= e($formAction) ?>" class="d-flex flex-wrap gap-2">
            <?= csrfField() ?>
            <button class="btn btn-danger" type="submit" name="confirmar" value="1">Eliminar título</button>
            <a class="btn btn-outline-secondary" href="<?= e(appUrl('views/titulos/index.php')) ?>">Cancelar</a>
        </form>
    </div>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
