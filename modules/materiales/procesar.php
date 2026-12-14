<?php
// Controlador de procesamiento para materiales y ubicaciones fisicas (CU-02).
// PHP 8 puro; valida rol Administrador, CSRF, unicidad de codigos y stock_minimo >= 0.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('modules/materiales/index.php');
}

$tokenCsrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!validarCsrf($tokenCsrf)) {
    setFlash('error', 'Token de seguridad inválido. Intente nuevamente.');
    redirigir('modules/materiales/index.php');
}

$accion = trim((string) ($_POST['accion'] ?? ''));

try {
    if ($accion === 'crear_ubicacion') {
        $codigoUbicacion = strtoupper(trim((string) ($_POST['codigo_ubicacion'] ?? '')));
        $descripcion = trim((string) ($_POST['descripcion'] ?? ''));

        if ($codigoUbicacion === '' || $descripcion === '') {
            setFlash('error', 'Complete el código y la descripción de la ubicación.');
            redirigir('modules/materiales/index.php');
        }

        $stmtDup = $pdo->prepare('SELECT COUNT(*) FROM ubicaciones WHERE codigo_ubicacion = :codigo');
        $stmtDup->execute([':codigo' => $codigoUbicacion]);
        if ((int) $stmtDup->fetchColumn() > 0) {
            setFlash('error', 'Ya existe una ubicación con el código ' . $codigoUbicacion . '.');
            redirigir('modules/materiales/index.php');
        }

        $stmtInsert = $pdo->prepare(
            'INSERT INTO ubicaciones (codigo_ubicacion, descripcion) VALUES (:codigo, :descripcion)'
        );
        $stmtInsert->execute([
            ':codigo'      => $codigoUbicacion,
            ':descripcion' => $descripcion,
        ]);

        setFlash('exito', 'Ubicación física registrada correctamente.');
        redirigir('modules/materiales/index.php');
    }

    if ($accion === 'editar_ubicacion') {
        $idUbicacion = (int) ($_POST['id_ubicacion'] ?? 0);
        $codigoUbicacion = strtoupper(trim((string) ($_POST['codigo_ubicacion'] ?? '')));
        $descripcion = trim((string) ($_POST['descripcion'] ?? ''));

        if ($idUbicacion <= 0 || $codigoUbicacion === '' || $descripcion === '') {
            setFlash('error', 'Complete todos los campos obligatorios de la ubicación.');
            redirigir('modules/materiales/index.php');
        }

        $stmtDup = $pdo->prepare(
            'SELECT COUNT(*) FROM ubicaciones WHERE codigo_ubicacion = :codigo AND id_ubicacion <> :id'
        );
        $stmtDup->execute([
            ':codigo' => $codigoUbicacion,
            ':id'     => $idUbicacion,
        ]);
        if ((int) $stmtDup->fetchColumn() > 0) {
            setFlash('error', 'El código de ubicación ya pertenece a otro estante.');
            redirigir('modules/materiales/index.php?editar_ubicacion=' . $idUbicacion);
        }

        $stmtUpdate = $pdo->prepare(
            'UPDATE ubicaciones SET codigo_ubicacion = :codigo, descripcion = :descripcion WHERE id_ubicacion = :id'
        );
        $stmtUpdate->execute([
            ':codigo'      => $codigoUbicacion,
            ':descripcion' => $descripcion,
            ':id'          => $idUbicacion,
        ]);

        setFlash('exito', 'Ubicación física actualizada correctamente.');
        redirigir('modules/materiales/index.php');
    }

    if ($accion === 'crear_material' || $accion === 'editar_material') {
        $idMaterial = (int) ($_POST['id_material'] ?? 0);
        $idUbicacion = (int) ($_POST['id_ubicacion'] ?? 0);
        $codigoMaterial = strtoupper(trim((string) ($_POST['codigo_material'] ?? '')));
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $unidadMedida = trim((string) ($_POST['unidad_medida'] ?? ''));
        $stockMinimoRaw = str_replace(',', '.', trim((string) ($_POST['stock_minimo'] ?? '')));

        $rutaRetorno = ($accion === 'editar_material' && $idMaterial > 0)
            ? 'modules/materiales/index.php?editar=' . $idMaterial
            : 'modules/materiales/index.php';

        if ($idUbicacion <= 0 || $codigoMaterial === '' || $nombre === '' || $unidadMedida === '' || $stockMinimoRaw === '') {
            setFlash('error', 'Complete todos los campos obligatorios del material.');
            redirigir($rutaRetorno);
        }

        if (!is_numeric($stockMinimoRaw) || (float) $stockMinimoRaw < 0) {
            setFlash('error', 'El stock mínimo debe ser un número mayor o igual a cero.');
            redirigir($rutaRetorno);
        }
        $stockMinimo = round((float) $stockMinimoRaw, 2);

        // Verifica existencia de la ubicacion seleccionada.
        $stmtUbi = $pdo->prepare('SELECT COUNT(*) FROM ubicaciones WHERE id_ubicacion = :id_ubicacion');
        $stmtUbi->execute([':id_ubicacion' => $idUbicacion]);
        if ((int) $stmtUbi->fetchColumn() === 0) {
            setFlash('error', 'La ubicación física seleccionada no existe.');
            redirigir($rutaRetorno);
        }

        if ($accion === 'crear_material') {
            $stmtDup = $pdo->prepare('SELECT COUNT(*) FROM materiales WHERE codigo_material = :codigo');
            $stmtDup->execute([':codigo' => $codigoMaterial]);
            if ((int) $stmtDup->fetchColumn() > 0) {
                setFlash('error', 'Ya existe un material registrado con el código ' . $codigoMaterial . '.');
                redirigir('modules/materiales/index.php');
            }

            // En 3FN no se inserta columna de stock actual; el saldo inicia en 0 hasta registrar entradas.
            $stmtInsert = $pdo->prepare(
                'INSERT INTO materiales (id_ubicacion, codigo_material, nombre, unidad_medida, stock_minimo)
                 VALUES (:id_ubicacion, :codigo_material, :nombre, :unidad_medida, :stock_minimo)'
            );
            $stmtInsert->execute([
                ':id_ubicacion'    => $idUbicacion,
                ':codigo_material' => $codigoMaterial,
                ':nombre'          => $nombre,
                ':unidad_medida'   => $unidadMedida,
                ':stock_minimo'    => $stockMinimo,
            ]);

            setFlash('exito', 'Material registrado correctamente en el catálogo.');
            redirigir('modules/materiales/index.php');
        }

        if ($idMaterial <= 0) {
            setFlash('error', 'Identificador de material inválido.');
            redirigir('modules/materiales/index.php');
        }

        $stmtDup = $pdo->prepare(
            'SELECT COUNT(*) FROM materiales WHERE codigo_material = :codigo AND id_material <> :id_material'
        );
        $stmtDup->execute([
            ':codigo'      => $codigoMaterial,
            ':id_material' => $idMaterial,
        ]);
        if ((int) $stmtDup->fetchColumn() > 0) {
            setFlash('error', 'El código de material ya pertenece a otro insumo.');
            redirigir($rutaRetorno);
        }

        $stmtUpdate = $pdo->prepare(
            'UPDATE materiales
             SET id_ubicacion = :id_ubicacion,
                 codigo_material = :codigo_material,
                 nombre = :nombre,
                 unidad_medida = :unidad_medida,
                 stock_minimo = :stock_minimo
             WHERE id_material = :id_material'
        );
        $stmtUpdate->execute([
            ':id_ubicacion'    => $idUbicacion,
            ':codigo_material' => $codigoMaterial,
            ':nombre'          => $nombre,
            ':unidad_medida'   => $unidadMedida,
            ':stock_minimo'    => $stockMinimo,
            ':id_material'     => $idMaterial,
        ]);

        setFlash('exito', 'Material actualizado correctamente.');
        redirigir('modules/materiales/index.php');
    }

    setFlash('error', 'Acción no reconocida.');
    redirigir('modules/materiales/index.php');
} catch (PDOException $e) {
    error_log('Error en materiales/procesar.php: ' . $e->getMessage());
    setFlash('error', 'No se pudo completar la operación en materiales o ubicaciones.');
    redirigir('modules/materiales/index.php');
}
