<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Tienda.php';
require __DIR__ . '/_fields.php';

$id = requestId($camposTienda['id_tienda']['max']);
$modelo = new Tienda((new Database())->getConnection());
$datos = $modelo->getById($id);

if ($datos === null) {
    notFound('La tienda solicitada no existe.');
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    [$datos, $errores] = validarTienda($camposTienda, $datos['id_tienda']);

    if ($errores === []) {
        if (!$modelo->update($datos['id_tienda'], $datos)) {
            notFound('La tienda solicitada no existe.');
        }

        setFlash('Los cambios de la tienda se guardaron correctamente.');
        redirectTo('views/tiendas/index.php');
    }

    http_response_code(422);
}

$pageTitle = 'Editar tienda';
$activePage = 'tiendas';
$editando = true;
$formAction = appUrl('views/tiendas/editar.php?id=' . rawurlencode($datos['id_tienda']));
$saveLabel = 'Guardar cambios';

require __DIR__ . '/../../includes/header.php';
?>
<div class="page-heading mb-4">
    <h1 class="mb-0"><?= e($pageTitle) ?></h1>
</div>
<?php
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
