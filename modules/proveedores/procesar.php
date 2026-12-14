<?php
// Controlador de procesamiento para registro y actualizacion de proveedores (CU-04).
// PHP 8 puro; valida rol Administrador, CSRF, formato de RIF venezolano y unicidad.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('modules/proveedores/index.php');
}

$tokenCsrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!validarCsrf($tokenCsrf)) {
    setFlash('error', 'Token de seguridad inválido. Intente nuevamente.');
    redirigir('modules/proveedores/index.php');
}

$accion = trim((string) ($_POST['accion'] ?? ''));
$idProveedor = (int) ($_POST['id_proveedor'] ?? 0);
$rif = strtoupper(trim((string) ($_POST['rif'] ?? '')));
$razonSocial = trim((string) ($_POST['razon_social'] ?? ''));
$telefono = trim((string) ($_POST['telefono'] ?? ''));
$correoRaw = trim((string) ($_POST['correo'] ?? ''));
$correo = $correoRaw !== '' ? strtolower($correoRaw) : null;
$direccion = trim((string) ($_POST['direccion'] ?? ''));

$rutaRetorno = ($accion === 'editar' && $idProveedor > 0)
    ? 'modules/proveedores/index.php?editar=' . $idProveedor
    : 'modules/proveedores/index.php';

if (!in_array($accion, ['crear', 'editar'], true)) {
    setFlash('error', 'Acción no reconocida.');
    redirigir('modules/proveedores/index.php');
}

if ($rif === '' || $razonSocial === '' || $telefono === '' || $direccion === '') {
    setFlash('error', 'Complete todos los campos obligatorios del proveedor.');
    redirigir($rutaRetorno);
}

// Valida formato de RIF venezolano con prefijo J-, V-, G- o E-.
if (!preg_match('/^[JVGE]-\d{7,9}-\d$/', $rif)) {
    setFlash('error', 'El RIF debe iniciar con J-, V-, G- o E- seguido de 7 a 9 dígitos y dígito verificador (ej. J-40512890-1).');
    redirigir($rutaRetorno);
}

if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $telefono)) {
    setFlash('error', 'El teléfono ingresado no tiene un formato válido.');
    redirigir($rutaRetorno);
}

if ($correo !== null && filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
    setFlash('error', 'El correo electrónico ingresado no es válido.');
    redirigir($rutaRetorno);
}

try {
    if ($accion === 'crear') {
        $stmtDup = $pdo->prepare(
            'SELECT rif, correo FROM proveedores
             WHERE rif = :rif OR (:correo IS NOT NULL AND correo = :correo_dup)
             LIMIT 1'
        );
        $stmtDup->execute([
            ':rif'        => $rif,
            ':correo'     => $correo,
            ':correo_dup' => $correo,
        ]);
        $duplicado = $stmtDup->fetch();
        if ($duplicado) {
            $mensaje = strtoupper((string) $duplicado['rif']) === $rif
                ? 'Ya existe un proveedor registrado con ese RIF.'
                : 'El correo electrónico ya pertenece a otro proveedor.';
            setFlash('error', $mensaje);
            redirigir('modules/proveedores/index.php');
        }

        $stmtInsert = $pdo->prepare(
            'INSERT INTO proveedores (rif, razon_social, telefono, correo, direccion)
             VALUES (:rif, :razon_social, :telefono, :correo, :direccion)'
        );
        $stmtInsert->execute([
            ':rif'          => $rif,
            ':razon_social' => $razonSocial,
            ':telefono'     => $telefono,
            ':correo'       => $correo,
            ':direccion'    => $direccion,
        ]);

        setFlash('exito', 'Proveedor registrado correctamente.');
        redirigir('modules/proveedores/index.php');
    }

    if ($idProveedor <= 0) {
        setFlash('error', 'Identificador de proveedor inválido.');
        redirigir('modules/proveedores/index.php');
    }

    $stmtDup = $pdo->prepare(
        'SELECT rif, correo FROM proveedores
         WHERE (rif = :rif OR (:correo IS NOT NULL AND correo = :correo_dup))
           AND id_proveedor <> :id_proveedor
         LIMIT 1'
    );
    $stmtDup->execute([
        ':rif'          => $rif,
        ':correo'       => $correo,
        ':correo_dup'   => $correo,
        ':id_proveedor' => $idProveedor,
    ]);
    $duplicado = $stmtDup->fetch();
    if ($duplicado) {
        $mensaje = strtoupper((string) $duplicado['rif']) === $rif
            ? 'El RIF ingresado ya pertenece a otro proveedor.'
            : 'El correo electrónico ya pertenece a otro proveedor.';
        setFlash('error', $mensaje);
        redirigir($rutaRetorno);
    }

    $stmtUpdate = $pdo->prepare(
        'UPDATE proveedores
         SET rif = :rif,
             razon_social = :razon_social,
             telefono = :telefono,
             correo = :correo,
             direccion = :direccion
         WHERE id_proveedor = :id_proveedor'
    );
    $stmtUpdate->execute([
        ':rif'          => $rif,
        ':razon_social' => $razonSocial,
        ':telefono'     => $telefono,
        ':correo'       => $correo,
        ':direccion'    => $direccion,
        ':id_proveedor' => $idProveedor,
    ]);

    setFlash('exito', 'Proveedor actualizado correctamente.');
    redirigir('modules/proveedores/index.php');
} catch (PDOException $e) {
    error_log('Error en proveedores/procesar.php: ' . $e->getMessage());
    setFlash('error', 'No se pudo completar la operación sobre el proveedor.');
    redirigir($rutaRetorno);
}
