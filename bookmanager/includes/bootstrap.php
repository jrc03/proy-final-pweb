<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

// Los formularios comparten una sesión para CSRF y mensajes tras redirigir.
ini_set('display_errors', '0');
set_exception_handler(static function (Throwable $error): void {
    error_log(sprintf('BookManager: %s (%s) en %s:%d', $error::class, $error->getCode(), $error->getFile(), $error->getLine()));
    renderError(500, 'No pudimos completar la solicitud', 'Intenta de nuevo en unos momentos.');
});

$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_name('BookManager');
if (!session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_secure' => $https,
    'cookie_samesite' => 'Lax',
    'cookie_path' => appUrl(),
])) {
    throw new RuntimeException('No se pudo iniciar la sesión.');
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function appUrl(string $path = ''): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $root = preg_replace('~/(?:views/(?:tiendas|titulos)/)?[^/]+\.php$~', '', $script);

    return rtrim($root ?? '', '/') . '/' . ltrim($path, '/');
}

function redirectTo(string $path): never
{
    header('Location: ' . appUrl($path), true, 303);
    exit;
}

function csrfField(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf']) . '">';
}

function requireCsrf(): void
{
    $token = $_POST['csrf_token'] ?? null;

    if (!is_string($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        renderError(403, 'La solicitud no pudo verificarse', 'Vuelve al listado y abre el formulario de nuevo.');
    }
}

function postText(string $field): string
{
    $value = $_POST[$field] ?? '';

    return is_string($value) ? trim($value) : '';
}

function textLength(string $value): int
{
    $length = preg_match_all('/./us', $value);

    // Un valor con UTF-8 inválido no debe pasar las comprobaciones de longitud.
    return $length === false ? PHP_INT_MAX : $length;
}

function requestId(int $maxLength): string
{
    $id = $_GET['id'] ?? null;

    if (!is_string($id) || trim($id) === '' || textLength($id) > $maxLength) {
        notFound('El identificador del registro no es válido.');
    }

    return $id;
}

function setFlash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function notFound(string $message): never
{
    renderError(404, 'Registro no encontrado', $message);
}

function renderError(int $status, string $pageTitle, string $message): never
{
    http_response_code($status);
    require __DIR__ . '/header.php';
    ?>
    <section class="card error-panel">
        <div class="card-body p-4 p-md-5">
            <h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>
            <p class="text-muted mb-4"><?= e($message) ?></p>
            <a class="btn btn-primary" href="<?= e(appUrl('index.php')) ?>">Volver al inicio</a>
        </div>
    </section>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}
