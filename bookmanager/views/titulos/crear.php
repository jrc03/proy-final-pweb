<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/_form.php';

$modelo = new Titulo((new Database())->getConnection());
$publicadores = $modelo->getPublicadores();
$values = tituloFormValues();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $values = readTituloForm();
    $errors = validateTituloForm($values, $modelo);

    if ($errors === []) {
        try {
            $modelo->create(tituloDatabaseValues($values));
            setFlash('Título creado correctamente.');
            redirectTo('views/titulos/index.php');
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }
            $errors[] = 'Ya existe un título con ese código.';
        }
    }

    http_response_code(422);
}

$pageTitle = 'Crear título';
$activePage = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>
<div class="page-heading mb-4">
    <h1 class="mb-0"><?= e($pageTitle) ?></h1>
</div>
<?php renderTituloForm($values, $publicadores, $errors, appUrl('views/titulos/crear.php'), false); ?>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
