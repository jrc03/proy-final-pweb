<?php

declare(strict_types=1);

function tituloFormValues(?array $titulo = null): array
{
    $values = [
        'id_titulo' => '',
        'titulo' => '',
        'tipo' => '',
        'id_pub' => '',
        'precio' => '',
        'avance' => '',
        'total_ventas' => '',
        'notas' => '',
        'fecha_pub' => '',
        'contrato' => '',
    ];

    if ($titulo !== null) {
        foreach (array_keys($values) as $field) {
            $values[$field] = (string) ($titulo[$field] ?? '');
        }
        $values['fecha_pub'] = str_replace(' ', 'T', $values['fecha_pub']);
    }

    return $values;
}

function readTituloForm(?string $id = null): array
{
    $values = tituloFormValues();
    foreach (array_keys($values) as $field) {
        $values[$field] = postText($field);
    }

    $values['id_titulo'] = $id ?? $values['id_titulo'];
    $notes = $_POST['notas'] ?? null;
    $values['notas'] = is_string($notes) ? str_replace("\r\n", "\n", $notes) : '';

    return $values;
}

function validateTituloForm(array $values, Titulo $modelo): array
{
    $errors = [];
    $requiredText = [
        'id_titulo' => ['Código', 6],
        'titulo' => ['Título', 60],
        'tipo' => ['Tipo', 15],
    ];

    foreach ($requiredText as $field => [$label, $limit]) {
        if ($values[$field] === '' || textLength($values[$field]) > $limit) {
            $errors[] = "$label debe tener entre 1 y $limit caracteres.";
        }
    }

    if ($values['id_pub'] === '' || textLength($values['id_pub']) > 4 || !$modelo->publicadorExiste($values['id_pub'])) {
        $errors[] = 'Selecciona una editorial disponible.';
    }

    $price = $values['precio'];
    if ($price !== '' && (!is_numeric($price) || !is_finite((float) $price) || (float) $price < 0)) {
        $errors[] = 'Precio debe ser un número mayor o igual que cero.';
    }

    $advance = $values['avance'];
    if ($advance !== '' && (!is_numeric($advance) || !is_finite((float) $advance))) {
        $errors[] = 'Avance debe ser un número.';
    }

    $sales = $values['total_ventas'];
    if ($sales !== '' && (preg_match('/\A[+-]?[0-9]+\z/', $sales) !== 1
            || (float) $sales < -2147483648 || (float) $sales > 2147483647)) {
        $errors[] = 'Total de ventas debe ser un entero entre −2147483648 y 2147483647.';
    }

    if (textLength($values['notas']) > 255) {
        $errors[] = 'Notas debe tener un máximo de 255 caracteres.';
    }

    $datePattern = '/\A([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})T(?:[01][0-9]|2[0-3]):[0-5][0-9](?::[0-5][0-9])?\z/';
    if (preg_match($datePattern, $values['fecha_pub'], $date) !== 1
            || !checkdate((int) $date[2], (int) $date[3], (int) $date[1])) {
        $errors[] = 'Introduce una fecha y hora de publicación válidas.';
    }

    if (!in_array($values['contrato'], ['0', '1'], true)) {
        $errors[] = 'Selecciona si el título tiene contrato.';
    }

    return $errors;
}

function tituloDatabaseValues(array $values): array
{
    foreach (['precio', 'avance', 'total_ventas'] as $field) {
        if ($values[$field] === '') {
            $values[$field] = null;
        }
    }
    if ($values['total_ventas'] !== null) {
        $values['total_ventas'] = (int) $values['total_ventas'];
    }

    $values['fecha_pub'] = str_replace('T', ' ', $values['fecha_pub']);
    if (strlen($values['fecha_pub']) === 16) {
        $values['fecha_pub'] .= ':00';
    }

    return $values;
}

function renderTituloForm(array $values, array $publicadores, array $errors, string $formAction, bool $editing): void
{
    ?>
    <section class="card">
        <div class="card-body p-4">
            <?php if ($errors !== []): ?>
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e($formAction) ?>">
                <?= csrfField() ?>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label" for="id_titulo">Código</label>
                        <input class="form-control" id="id_titulo" name="id_titulo" maxlength="6"
                            value="<?= e($values['id_titulo']) ?>" <?= $editing ? 'readonly' : 'required' ?>>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label" for="titulo">Título</label>
                        <input class="form-control" id="titulo" name="titulo" maxlength="60"
                            value="<?= e($values['titulo']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="tipo">Tipo</label>
                        <input class="form-control" id="tipo" name="tipo" maxlength="15"
                            value="<?= e($values['tipo']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="id_pub">Editorial</label>
                        <select class="form-select" id="id_pub" name="id_pub" required>
                            <option value="">Selecciona una editorial</option>
                            <?php foreach ($publicadores as $publicador): ?>
                                <option value="<?= e($publicador['id_pub']) ?>"
                                    <?= $publicador['id_pub'] === $values['id_pub'] ? 'selected' : '' ?>>
                                    <?= e($publicador['nombre_pub']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="precio">Precio</label>
                        <input class="form-control" type="number" id="precio" name="precio" min="0" step="any"
                            value="<?= e($values['precio']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="avance">Avance</label>
                        <input class="form-control" type="number" id="avance" name="avance" step="any"
                            value="<?= e($values['avance']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="total_ventas">Total de ventas</label>
                        <input class="form-control" type="number" id="total_ventas" name="total_ventas" step="1"
                            min="-2147483648" max="2147483647" value="<?= e($values['total_ventas']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="fecha_pub">Fecha y hora de publicación</label>
                        <input class="form-control" type="datetime-local" id="fecha_pub" name="fecha_pub" step="1"
                            min="1000-01-01T00:00" max="9999-12-31T23:59:59"
                            value="<?= e($values['fecha_pub']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="contrato">Contrato</label>
                        <select class="form-select" id="contrato" name="contrato" required>
                            <option value="">Selecciona una opción</option>
                            <option value="1" <?= $values['contrato'] === '1' ? 'selected' : '' ?>>Sí</option>
                            <option value="0" <?= $values['contrato'] === '0' ? 'selected' : '' ?>>No</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="notas">Notas</label>
                        <textarea class="form-control" id="notas" name="notas" maxlength="255" rows="3">
<?= e($values['notas']) ?></textarea>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><?= $editing ? 'Guardar cambios' : 'Guardar título' ?></button>
                    <a class="btn btn-outline-secondary" href="<?= e(appUrl('views/titulos/index.php')) ?>">Cancelar</a>
                </div>
            </form>
        </div>
    </section>
    <?php
}
