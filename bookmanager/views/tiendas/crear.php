<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Tienda.php';
require __DIR__ . '/_fields.php';

$datos = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    [$datos, $errores] = validarTienda($camposTienda, postText('id_tienda'));

    if ($errores === []) {
        $modelo = new Tienda((new Database())->getConnection());

        if ($modelo->getById($datos['id_tienda']) !== null) {
            $errores['id_tienda'] = 'Ya existe una tienda con ese ID.';
        } else {
            try {
                $modelo->create($datos);
                setFlash('La tienda se creó correctamente.');
                redirectTo('views/tiendas/index.php');
            } catch (PDOException $exception) {
                if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                    throw $exception;
                }

                $errores['id_tienda'] = 'Ya existe una tienda con ese ID.';
            }
        }
    }

    http_response_code(422);
}

$pageTitle = 'Crear tienda';
$activePage = 'tiendas';
$editando = false;
$formAction = appUrl('views/tiendas/crear.php');
$saveLabel = 'Crear tienda';

require __DIR__ . '/../../includes/header.php';
?>
<div class="page-heading mb-4">
    <h1 class="mb-0"><?= e($pageTitle) ?></h1>
</div>
<?php
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
