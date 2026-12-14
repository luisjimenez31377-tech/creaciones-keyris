<?php
// Controlador de procesamiento para crear, editar y cambiar estado de usuarios (CU-01).
// PHP 8 puro con validacion de rol Administrador, CSRF, unicidad y patron PRG.

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador']);
require_once __DIR__ . '/../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('modules/usuarios/index.php');
}

$tokenCsrf = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;
if (!validarCsrf($tokenCsrf)) {
    setFlash('error', 'Token de seguridad inválido. Intente nuevamente.');
    redirigir('modules/usuarios/index.php');
}

$accion = trim((string) ($_POST['accion'] ?? ''));
$idUsuarioSesion = (int) ($_SESSION['id_usuario'] ?? 0);

try {
    if ($accion === 'crear') {
        $nombreCompleto = trim((string) ($_POST['nombre_completo'] ?? ''));
        $cedula = strtoupper(trim((string) ($_POST['cedula'] ?? '')));
        $usuarioLogin = strtolower(trim((string) ($_POST['usuario_login'] ?? '')));
        $idRol = (int) ($_POST['id_rol'] ?? 0);
        $contrasena = (string) ($_POST['contrasena'] ?? '');
        $estado = (string) ($_POST['estado'] ?? 'Activo');

        if ($nombreCompleto === '' || $cedula === '' || $usuarioLogin === '' || $idRol <= 0 || $contrasena === '') {
            setFlash('error', 'Complete todos los campos obligatorios para registrar el usuario.');
            redirigir('modules/usuarios/index.php');
        }

        if (!preg_match('/^[VEJPG]-\d{6,9}$/', $cedula)) {
            setFlash('error', 'La cédula debe cumplir el formato venezolano (ej. V-28456123).');
            redirigir('modules/usuarios/index.php');
        }

        if (!preg_match('/^[a-z0-9._-]{4,40}$/', $usuarioLogin)) {
            setFlash('error', 'El usuario de acceso debe tener entre 4 y 40 caracteres alfanuméricos.');
            redirigir('modules/usuarios/index.php');
        }

        if (strlen($contrasena) < 8) {
            setFlash('error', 'La contraseña debe tener al menos 8 caracteres.');
            redirigir('modules/usuarios/index.php');
        }

        if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
            $estado = 'Activo';
        }

        // Verifica que el rol seleccionado exista en el catalogo.
        $stmtRol = $pdo->prepare('SELECT COUNT(*) FROM roles WHERE id_rol = :id_rol');
        $stmtRol->execute([':id_rol' => $idRol]);
        if ((int) $stmtRol->fetchColumn() === 0) {
            setFlash('error', 'El rol seleccionado no es válido.');
            redirigir('modules/usuarios/index.php');
        }

        // Verifica unicidad previa de cedula y usuario_login antes de insertar.
        $stmtDup = $pdo->prepare(
            'SELECT cedula, usuario_login FROM usuarios
             WHERE cedula = :cedula OR usuario_login = :usuario_login
             LIMIT 1'
        );
        $stmtDup->execute([
            ':cedula'        => $cedula,
            ':usuario_login' => $usuarioLogin,
        ]);
        $duplicado = $stmtDup->fetch();
        if ($duplicado) {
            $detalle = strtoupper((string) $duplicado['cedula']) === $cedula
                ? 'La cédula ya está registrada en otro usuario.'
                : 'El nombre de usuario ya está en uso.';
            setFlash('error', $detalle);
            redirigir('modules/usuarios/index.php');
        }

        $hash = password_hash($contrasena, PASSWORD_BCRYPT, ['cost' => 10]);

        $stmtInsert = $pdo->prepare(
            'INSERT INTO usuarios (id_rol, nombre_completo, cedula, usuario_login, contrasena_hash, estado)
             VALUES (:id_rol, :nombre_completo, :cedula, :usuario_login, :contrasena_hash, :estado)'
        );
        $stmtInsert->execute([
            ':id_rol'          => $idRol,
            ':nombre_completo' => $nombreCompleto,
            ':cedula'          => $cedula,
            ':usuario_login'   => $usuarioLogin,
            ':contrasena_hash' => $hash,
            ':estado'          => $estado,
        ]);

        setFlash('exito', 'Usuario registrado correctamente.');
        redirigir('modules/usuarios/index.php');
    }

    if ($accion === 'editar') {
        $idUsuario = (int) ($_POST['id_usuario'] ?? 0);
        $nombreCompleto = trim((string) ($_POST['nombre_completo'] ?? ''));
        $cedula = strtoupper(trim((string) ($_POST['cedula'] ?? '')));
        $usuarioLogin = strtolower(trim((string) ($_POST['usuario_login'] ?? '')));
        $idRol = (int) ($_POST['id_rol'] ?? 0);
        $estado = (string) ($_POST['estado'] ?? 'Activo');
        $nuevaContrasena = (string) ($_POST['contrasena'] ?? '');

        if ($idUsuario <= 0 || $nombreCompleto === '' || $cedula === '' || $usuarioLogin === '' || $idRol <= 0) {
            setFlash('error', 'Complete todos los campos obligatorios del usuario.');
            redirigir('modules/usuarios/index.php');
        }

        if (!preg_match('/^[VEJPG]-\d{6,9}$/', $cedula)) {
            setFlash('error', 'La cédula debe cumplir el formato venezolano (ej. V-28456123).');
            redirigir('modules/usuarios/index.php?editar=' . $idUsuario);
        }

        if (!preg_match('/^[a-z0-9._-]{4,40}$/', $usuarioLogin)) {
            setFlash('error', 'El usuario de acceso debe tener entre 4 y 40 caracteres alfanuméricos.');
            redirigir('modules/usuarios/index.php?editar=' . $idUsuario);
        }

        if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
            setFlash('error', 'El estado indicado no es válido.');
            redirigir('modules/usuarios/index.php?editar=' . $idUsuario);
        }

        // Impide que el administrador en sesion se desactive a si mismo.
        if ($idUsuario === $idUsuarioSesion && $estado === 'Inactivo') {
            setFlash('error', 'No puede desactivar su propia cuenta mientras mantiene la sesión activa.');
            redirigir('modules/usuarios/index.php?editar=' . $idUsuario);
        }

        $stmtRol = $pdo->prepare('SELECT COUNT(*) FROM roles WHERE id_rol = :id_rol');
        $stmtRol->execute([':id_rol' => $idRol]);
        if ((int) $stmtRol->fetchColumn() === 0) {
            setFlash('error', 'El rol seleccionado no es válido.');
            redirigir('modules/usuarios/index.php?editar=' . $idUsuario);
        }

        // Verifica duplicados excluyendo el registro actual.
        $stmtDup = $pdo->prepare(
            'SELECT cedula, usuario_login FROM usuarios
             WHERE (cedula = :cedula OR usuario_login = :usuario_login)
               AND id_usuario <> :id_usuario
             LIMIT 1'
        );
        $stmtDup->execute([
            ':cedula'        => $cedula,
            ':usuario_login' => $usuarioLogin,
            ':id_usuario'    => $idUsuario,
        ]);
        $duplicado = $stmtDup->fetch();
        if ($duplicado) {
            $detalle = strtoupper((string) $duplicado['cedula']) === $cedula
                ? 'La cédula ya pertenece a otro usuario.'
                : 'El nombre de usuario ya pertenece a otro usuario.';
            setFlash('error', $detalle);
            redirigir('modules/usuarios/index.php?editar=' . $idUsuario);
        }

        if ($nuevaContrasena !== '') {
            if (strlen($nuevaContrasena) < 8) {
                setFlash('error', 'La nueva contraseña debe tener al menos 8 caracteres.');
                redirigir('modules/usuarios/index.php?editar=' . $idUsuario);
            }

            $hash = password_hash($nuevaContrasena, PASSWORD_BCRYPT, ['cost' => 10]);
            $stmtUpdate = $pdo->prepare(
                'UPDATE usuarios
                 SET id_rol = :id_rol,
                     nombre_completo = :nombre_completo,
                     cedula = :cedula,
                     usuario_login = :usuario_login,
                     contrasena_hash = :contrasena_hash,
                     estado = :estado
                 WHERE id_usuario = :id_usuario'
            );
            $stmtUpdate->execute([
                ':id_rol'          => $idRol,
                ':nombre_completo' => $nombreCompleto,
                ':cedula'          => $cedula,
                ':usuario_login'   => $usuarioLogin,
                ':contrasena_hash' => $hash,
                ':estado'          => $estado,
                ':id_usuario'      => $idUsuario,
            ]);
        } else {
            $stmtUpdate = $pdo->prepare(
                'UPDATE usuarios
                 SET id_rol = :id_rol,
                     nombre_completo = :nombre_completo,
                     cedula = :cedula,
                     usuario_login = :usuario_login,
                     estado = :estado
                 WHERE id_usuario = :id_usuario'
            );
            $stmtUpdate->execute([
                ':id_rol'          => $idRol,
                ':nombre_completo' => $nombreCompleto,
                ':cedula'          => $cedula,
                ':usuario_login'   => $usuarioLogin,
                ':estado'          => $estado,
                ':id_usuario'      => $idUsuario,
            ]);
        }

        setFlash('exito', 'Datos del usuario actualizados correctamente.');
        redirigir('modules/usuarios/index.php');
    }

    if ($accion === 'cambiar_estado') {
        $idUsuario = (int) ($_POST['id_usuario'] ?? 0);
        $nuevoEstado = (string) ($_POST['estado'] ?? '');

        if ($idUsuario <= 0 || !in_array($nuevoEstado, ['Activo', 'Inactivo'], true)) {
            setFlash('error', 'Solicitud de cambio de estado inválida.');
            redirigir('modules/usuarios/index.php');
        }

        // Regla de seguridad: el administrador autenticado no puede inactivarse a si mismo.
        if ($idUsuario === $idUsuarioSesion && $nuevoEstado === 'Inactivo') {
            setFlash('error', 'No puede desactivar su propia cuenta mientras mantiene la sesión activa.');
            redirigir('modules/usuarios/index.php');
        }

        $stmtEstado = $pdo->prepare('UPDATE usuarios SET estado = :estado WHERE id_usuario = :id_usuario');
        $stmtEstado->execute([
            ':estado'     => $nuevoEstado,
            ':id_usuario' => $idUsuario,
        ]);

        setFlash('exito', 'Estado del usuario actualizado a ' . $nuevoEstado . '.');
        redirigir('modules/usuarios/index.php');
    }

    setFlash('error', 'Acción no reconocida.');
    redirigir('modules/usuarios/index.php');
} catch (PDOException $e) {
    error_log('Error en usuarios/procesar.php: ' . $e->getMessage());
    setFlash('error', 'No se pudo completar la operación sobre el usuario.');
    redirigir('modules/usuarios/index.php');
}
