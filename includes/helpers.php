<?php
/**
 * Funciones de apoyo para las vistas: conexión, escape de HTML,
 * mensajes flash, protección CSRF y redirecciones.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Devuelve la conexión PDO o muestra un aviso si la BD no responde. */
function conexion(): PDO
{
    try {
        return (new Database())->getConnection();
    } catch (PDOException $e) {
        http_response_code(500);
        echo '<!doctype html><meta charset="utf-8"><title>Error de conexión</title>'
           . '<div style="font-family:sans-serif;max-width:560px;margin:60px auto">'
           . '<h2>No se pudo conectar a la base de datos</h2>'
           . '<p>Revisa los datos de <code>config/credenciales.php</code> '
           . '(host, nombre de la base, usuario y contraseña).</p></div>';
        exit;
    }
}

/** Escapa texto para imprimirlo en HTML de forma segura. */
function e(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirigir(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/** Guarda un mensaje para mostrarlo después de redirigir. */
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function mostrarFlash(): void
{
    if (empty($_SESSION['flash'])) {
        return;
    }

    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);

    echo '<div class="alert alert-' . e($f['tipo']) . ' alert-dismissible fade show" role="alert">'
       . e($f['mensaje'])
       . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>'
       . '</div>';
}

/** Campo oculto con el token CSRF para los formularios POST. */
function campoCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function csrfValido(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

/** Clases y mensaje de error de Bootstrap para un campo del formulario. */
function claseCampo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? ' is-invalid' : '';
}

function errorCampo(array $errores, string $campo): string
{
    return isset($errores[$campo])
        ? '<div class="invalid-feedback">' . e($errores[$campo]) . '</div>'
        : '';
}

function dinero(mixed $valor): string
{
    return $valor === null ? '—' : '$' . number_format((float) $valor, 2);
}
