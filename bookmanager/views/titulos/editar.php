<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/_form.php';

$id = requestId(6);
$modelo = new Titulo((new Database())->getConnection());
$titulo = $modelo->getById($id);
if ($titulo === null) {
    notFound('El título solicitado no existe.');
}

$publicadores = $modelo->getPublicadores();
$values = tituloFormValues($titulo);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $values = readTituloForm($titulo['id_titulo']);
    $errors = validateTituloForm($values, $modelo);

    if ($errors === []) {
        if (!$modelo->update($titulo['id_titulo'], tituloDatabaseValues($values))) {
            notFound('El título solicitado no existe.');
        }

        setFlash('Título actualizado correctamente.');
        redirectTo('views/titulos/index.php');
    }

    http_response_code(422);
}

$pageTitle = 'Editar título';
$activePage = 'titulos';
$formAction = appUrl('views/titulos/editar.php?id=' . rawurlencode($titulo['id_titulo']));
require __DIR__ . '/../../includes/header.php';
?>
<div class="page-heading mb-4">
    <h1 class="mb-0"><?= e($pageTitle) ?></h1>
</div>
<?php renderTituloForm($values, $publicadores, $errors, $formAction, true); ?>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
