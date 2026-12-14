<?php
// Controlador de procesamiento para registro y actualizacion de herramientas (CU-03).
// PHP 8 puro; valida rol Administrador, CSRF, unicidad de codigo y estados fisicos del esquema 3FN.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('modules/herramientas/index.php');
}

$tokenCsrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!validarCsrf($tokenCsrf)) {
    setFlash('error', 'Token de seguridad inválido. Intente nuevamente.');
    redirigir('modules/herramientas/index.php');
}

$accion = trim((string) ($_POST['accion'] ?? ''));
$idHerramienta = (int) ($_POST['id_herramienta'] ?? 0);
$idUbicacion = (int) ($_POST['id_ubicacion'] ?? 0);
$codigoHerramienta = strtoupper(trim((string) ($_POST['codigo_herramienta'] ?? '')));
$nombre = trim((string) ($_POST['nombre'] ?? ''));
$estadoFisico = trim((string) ($_POST['estado_fisico'] ?? 'Operativa'));

$estadosValidos = ['Operativa', 'En mantenimiento', 'Dañada'];
$rutaRetorno = ($accion === 'editar' && $idHerramienta > 0)
    ? 'modules/herramientas/index.php?editar=' . $idHerramienta
    : 'modules/herramientas/index.php';

if (!in_array($accion, ['crear', 'editar'], true)) {
    setFlash('error', 'Acción no reconocida.');
    redirigir('modules/herramientas/index.php');
}

if ($idUbicacion <= 0 || $codigoHerramienta === '' || $nombre === '') {
    setFlash('error', 'Complete todos los campos obligatorios de la herramienta.');
    redirigir($rutaRetorno);
}

if (!in_array($estadoFisico, $estadosValidos, true)) {
    setFlash('error', 'El estado físico seleccionado no es válido.');
    redirigir($rutaRetorno);
}

try {
    $stmtUbi = $pdo->prepare('SELECT COUNT(*) FROM ubicaciones WHERE id_ubicacion = :id_ubicacion');
    $stmtUbi->execute([':id_ubicacion' => $idUbicacion]);
    if ((int) $stmtUbi->fetchColumn() === 0) {
        setFlash('error', 'La ubicación física seleccionada no existe.');
        redirigir($rutaRetorno);
    }

    if ($accion === 'crear') {
        $stmtDup = $pdo->prepare('SELECT COUNT(*) FROM herramientas WHERE codigo_herramienta = :codigo');
        $stmtDup->execute([':codigo' => $codigoHerramienta]);
        if ((int) $stmtDup->fetchColumn() > 0) {
            setFlash('error', 'Ya existe una herramienta con el código ' . $codigoHerramienta . '.');
            redirigir('modules/herramientas/index.php');
        }

        // Toda herramienta nueva ingresa al catalogo con disponibilidad inicial Disponible (DA-03).
        $stmtInsert = $pdo->prepare(
            "INSERT INTO herramientas (id_ubicacion, codigo_herramienta, nombre, estado_fisico, disponibilidad)
             VALUES (:id_ubicacion, :codigo_herramienta, :nombre, :estado_fisico, 'Disponible')"
        );
        $stmtInsert->execute([
            ':id_ubicacion'       => $idUbicacion,
            ':codigo_herramienta' => $codigoHerramienta,
            ':nombre'             => $nombre,
            ':estado_fisico'      => $estadoFisico,
        ]);

        setFlash('exito', 'Herramienta registrada correctamente.');
        redirigir('modules/herramientas/index.php');
    }

    if ($idHerramienta <= 0) {
        setFlash('error', 'Identificador de herramienta inválido.');
        redirigir('modules/herramientas/index.php');
    }

    $stmtDup = $pdo->prepare(
        'SELECT COUNT(*) FROM herramientas
         WHERE codigo_herramienta = :codigo AND id_herramienta <> :id_herramienta'
    );
    $stmtDup->execute([
        ':codigo'         => $codigoHerramienta,
        ':id_herramienta' => $idHerramienta,
    ]);
    if ((int) $stmtDup->fetchColumn() > 0) {
        setFlash('error', 'El código ingresado ya pertenece a otra herramienta.');
        redirigir($rutaRetorno);
    }

    $stmtUpdate = $pdo->prepare(
        'UPDATE herramientas
         SET id_ubicacion = :id_ubicacion,
             codigo_herramienta = :codigo_herramienta,
             nombre = :nombre,
             estado_fisico = :estado_fisico
         WHERE id_herramienta = :id_herramienta'
    );
    $stmtUpdate->execute([
        ':id_ubicacion'       => $idUbicacion,
        ':codigo_herramienta' => $codigoHerramienta,
        ':nombre'             => $nombre,
        ':estado_fisico'      => $estadoFisico,
        ':id_herramienta'     => $idHerramienta,
    ]);

    setFlash('exito', 'Herramienta actualizada correctamente.');
    redirigir('modules/herramientas/index.php');
} catch (PDOException $e) {
    error_log('Error en herramientas/procesar.php: ' . $e->getMessage());
    setFlash('error', 'No se pudo completar la operación sobre la herramienta.');
    redirigir($rutaRetorno);
}
