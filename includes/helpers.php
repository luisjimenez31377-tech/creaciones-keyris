<?php
// Utilidades compartidas del sistema: escape XSS, CSRF, sesion segura, flash y saldo 3FN.
// Centraliza la logica transversal (DRY) para todos los modulos (CU-01 a CU-12).

declare(strict_types=1);

if (!defined('BASE_URL')) {
    define('BASE_URL', '/creaciones-keyris');
}

// Inicia la sesion PHP con banderas seguras de cookie si aun no esta activa.
function iniciarSesionSegura(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $esHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $esHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        ini_set('session.use_strict_mode', '1');
        session_start();
    }
}

// Escapa cualquier cadena antes de imprimirla en HTML para prevenir ataques XSS.
function e(?string $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

// Genera y conserva un token CSRF criptograficamente seguro en la sesion activa.
function generarCsrf(): string
{
    iniciarSesionSegura();

    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Valida en tiempo constante el token CSRF recibido desde un formulario POST.
function validarCsrf(?string $token): bool
{
    iniciarSesionSegura();

    if (empty($token) || empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

// Guarda un mensaje flash temporal en sesion para el patron POST-Redirect-GET.
function setFlash(string $tipo, string $mensaje): void
{
    iniciarSesionSegura();
    $_SESSION['flash'] = [
        'tipo'    => $tipo,
        'mensaje' => $mensaje,
    ];
}

// Recupera y elimina el mensaje flash pendiente para mostrarlo una sola vez.
function getFlash(): ?array
{
    iniciarSesionSegura();

    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

// Redirige a una ruta relativa dentro de la aplicacion y finaliza la ejecucion.
function redirigir(string $rutaRelativa): never
{
    $destino = BASE_URL . '/' . ltrim($rutaRelativa, '/');
    header('Location: ' . $destino);
    exit;
}

// Formatea montos monetarios exclusivamente en Bolivares (Bs.).
function formatearBs(float $monto): string
{
    return 'Bs. ' . number_format($monto, 2, ',', '.');
}

// Calcula el saldo disponible en 3FN sumando entradas y restando despachos y mermas.
function obtenerSaldoMaterial(PDO $pdo, int $idMaterial): float
{
    // Regla 3FN: el stock nunca se lee de una columna fija, se agrega desde movimientos_inventario.
    $sql = "SELECT COALESCE(SUM(
                CASE
                    WHEN tipo_movimiento = 'Entrada' THEN cantidad
                    WHEN tipo_movimiento IN ('Despacho', 'Merma') THEN -cantidad
                    ELSE 0
                END
            ), 0) AS saldo_disponible
            FROM movimientos_inventario
            WHERE id_material = :id_material";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_material' => $idMaterial]);
    $resultado = $stmt->fetchColumn();

    return $resultado !== false ? (float) $resultado : 0.0;
}
