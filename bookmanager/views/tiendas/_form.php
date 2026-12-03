<?php
if (!isset($formAction)) {
    http_response_code(404);
    exit;
}
?>
<section class="card">
    <div class="card-body p-4">
        <?php if ($errores !== []): ?>
            <div class="alert alert-danger" role="alert">Revisa los campos marcados para guardar la tienda.</div>
        <?php endif; ?>

        <form method="post" action="<?= e($formAction) ?>">
            <?= csrfField() ?>
            <div class="row g-3">
                <?php foreach ($camposTienda as $nombre => $campo): ?>
                    <?php
                    $soloLectura = $editando && $nombre === 'id_tienda';
                    $error = $errores[$nombre] ?? null;
                    ?>
                    <div class="col-md-6">
                        <label for="<?= e($nombre) ?>" class="form-label"><?= e($campo['label']) ?></label>
                        <input type="text" class="form-control<?= $error === null ? '' : ' is-invalid' ?>"
                            id="<?= e($nombre) ?>" name="<?= e($nombre) ?>"
                            value="<?= e($datos[$nombre] ?? '') ?>" maxlength="<?= e($campo['max']) ?>"
                            <?= $soloLectura ? 'readonly' : '' ?>
                            <?= ($campo['required'] ?? false) && !$soloLectura ? 'required' : '' ?>
                            <?php if ($error !== null): ?>
                                aria-invalid="true" aria-describedby="<?= e($nombre) ?>-error"
                            <?php endif; ?>>
                        <?php if ($error !== null): ?>
                            <div class="invalid-feedback" id="<?= e($nombre) ?>-error"><?= e($error) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><?= e($saveLabel) ?></button>
                <a href="<?= e(appUrl('views/tiendas/index.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</section>
