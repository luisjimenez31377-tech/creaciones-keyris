<?php
// Vista de gestion de usuarios y roles (CU-01).
// Renderiza indicadores, buscador, tabla de cuentas y modales sin SQL ni logica POST.

declare(strict_types=1);

if (!defined('BASE_URL')) {
    header('Location: index.php');
    exit;
}

$usuarios = isset($usuarios) && is_array($usuarios) ? $usuarios : [];
$roles = isset($roles) && is_array($roles) ? $roles : [];
$usuarioEditar = isset($usuarioEditar) && is_array($usuarioEditar) ? $usuarioEditar : null;
$totalActivos = $totalActivos ?? 0;
$idUsuarioSesion = $idUsuarioSesion ?? 0;
$csrfToken = $csrfToken ?? '';

require __DIR__ . '/../../includes/header.php';
?>
<section class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Cuentas</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 tabular-nums"><?php echo e((string) count($usuarios)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Usuarios registrados en el sistema</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Cuentas Activas</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-700 tabular-nums"><?php echo e((string) $totalActivos); ?></p>
            <p class="mt-1 text-xs text-slate-500">Con acceso habilitado</p>
        </article>

        <article class="bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Perfiles Disponibles</p>
            <p class="mt-2 text-3xl font-semibold text-indigo-700 tabular-nums"><?php echo e((string) count($roles)); ?></p>
            <p class="mt-1 text-xs text-slate-500">Administrador y Almacenista</p>
        </article>
    </div>

    <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <header class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Directorio de Usuarios y Roles (CU-01)</h2>
                <p class="text-xs text-slate-500">Gestión exclusiva del Administrador; las cuentas nunca se eliminan físicamente</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <input
                    type="search"
                    placeholder="Buscar por nombre, cédula o usuario..."
                    data-buscador-tabla="tbody-usuarios"
                    class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/20"
                >
                <button
                    type="button"
                    data-modal-abrir="modal-crear-usuario"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-700"
                >
                    Nuevo Usuario
                </button>
            </div>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3">Nombre Completo</th>
                        <th class="px-6 py-3">Cédula</th>
                        <th class="px-6 py-3">Usuario</th>
                        <th class="px-6 py-3">Rol</th>
                        <th class="px-6 py-3">Estado</th>
                        <th class="px-6 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody-usuarios" class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                No hay usuarios registrados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $usr): ?>
                            <?php
                            $idUsr = (int) $usr['id_usuario'];
                            $esActivo = (($usr['estado'] ?? '') === 'Activo');
                            $esSesionActual = ($idUsr === (int) $idUsuarioSesion);
                            $claseEstado = $esActivo
                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                : 'bg-rose-50 text-rose-700 border-rose-200';
                            $claseRol = (($usr['nombre_rol'] ?? '') === 'Administrador')
                                ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
                                : 'bg-slate-100 text-slate-700 border-slate-200';
                            ?>
                            <tr data-fila-buscable class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-3.5 font-medium text-slate-900">
                                    <?php echo e((string) $usr['nombre_completo']); ?>
                                    <?php if ($esSesionActual): ?>
                                        <span class="ml-1.5 text-xs font-normal text-indigo-700">(Sesión actual)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600 tabular-nums whitespace-nowrap">
                                    <?php echo e((string) $usr['cedula']); ?>
                                </td>
                                <td class="px-6 py-3.5 text-slate-700 whitespace-nowrap">
                                    <?php echo e((string) $usr['usuario_login']); ?>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseRol); ?>">
                                        <?php echo e((string) $usr['nombre_rol']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium <?php echo e($claseEstado); ?>">
                                        <?php echo e((string) $usr['estado']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a
                                            href="<?php echo e(BASE_URL . '/modules/usuarios/index.php?editar=' . $idUsr); ?>"
                                            class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-medium text-slate-700 hover:border-indigo-700 hover:text-indigo-700 transition-colors"
                                        >
                                            Editar
                                        </a>

                                        <?php if (!$esSesionActual): ?>
                                            <form action="procesar.php" method="POST" class="inline-flex" data-confirm="<?php echo e($esActivo ? '¿Desea desactivar este usuario?' : '¿Desea reactivar este usuario?'); ?>" data-confirm-titulo="Estado de usuario">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                                <input type="hidden" name="accion" value="cambiar_estado">
                                                <input type="hidden" name="id_usuario" value="<?php echo e((string) $idUsr); ?>">
                                                <input type="hidden" name="estado" value="<?php echo e($esActivo ? 'Inactivo' : 'Activo'); ?>">
                                                <button
                                                    type="submit"
                                                    class="rounded-lg border px-3 py-1 text-xs font-medium transition-colors <?php echo $esActivo ? 'border-rose-200 text-rose-700 hover:bg-rose-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50'; ?>"
                                                >
                                                    <?php echo $esActivo ? 'Desactivar' : 'Activar'; ?>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>

<!-- Modal de creacion de usuario -->
<div id="modal-crear-usuario" class="hidden fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
    <div class="w-full max-w-lg bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden max-h-screen overflow-y-auto">
        <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-base font-semibold text-slate-900">Registrar Nuevo Usuario</h3>
            <button type="button" data-modal-cerrar="modal-crear-usuario" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                Cerrar
            </button>
        </header>

        <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
            <input type="hidden" name="accion" value="crear">

            <div>
                <label for="crear_nombre" class="block text-sm font-medium text-slate-800 mb-1">Nombre completo</label>
                <input type="text" id="crear_nombre" name="nombre_completo" maxlength="100" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="crear_cedula" class="block text-sm font-medium text-slate-800 mb-1">Cédula</label>
                    <input type="text" id="crear_cedula" name="cedula" maxlength="15" required placeholder="V-28456123" data-formato="cedula" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>
                <div>
                    <label for="crear_login" class="block text-sm font-medium text-slate-800 mb-1">Usuario de acceso</label>
                    <input type="text" id="crear_login" name="usuario_login" maxlength="40" required placeholder="almacen2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="crear_rol" class="block text-sm font-medium text-slate-800 mb-1">Rol asignado</label>
                    <select id="crear_rol" name="id_rol" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                        <option value="">Seleccione un rol...</option>
                        <?php foreach ($roles as $rol): ?>
                            <option value="<?php echo e((string) $rol['id_rol']); ?>">
                                <?php echo e((string) $rol['nombre_rol']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="crear_estado" class="block text-sm font-medium text-slate-800 mb-1">Estado inicial</label>
                    <select id="crear_estado" name="estado" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="crear_clave" class="block text-sm font-medium text-slate-800 mb-1">Contraseña (mínimo 8 caracteres)</label>
                <input type="password" id="crear_clave" name="contrasena" minlength="8" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" data-modal-cerrar="modal-crear-usuario" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Cancelar
                </button>
                <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                    Guardar Usuario
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ($usuarioEditar !== null): ?>
    <!-- Modal de edicion de usuario -->
    <div id="modal-editar-usuario" data-modal-autoabrir="true" class="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/60 p-4">
        <div class="w-full max-w-lg bg-white border border-slate-200 border-t-2 border-t-yellow-600 rounded-xl shadow-sm overflow-hidden max-h-screen overflow-y-auto">
            <header class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Editar Usuario</h3>
                <a href="<?php echo e(BASE_URL . '/modules/usuarios/index.php'); ?>" class="rounded-md p-1 text-slate-500 hover:text-slate-900">
                    Cerrar
                </a>
            </header>

            <form action="procesar.php" method="POST" class="p-6 space-y-4" data-validar-catalogo>
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_usuario" value="<?php echo e((string) $usuarioEditar['id_usuario']); ?>">

                <div>
                    <label for="editar_nombre" class="block text-sm font-medium text-slate-800 mb-1">Nombre completo</label>
                    <input type="text" id="editar_nombre" name="nombre_completo" maxlength="100" required value="<?php echo e((string) $usuarioEditar['nombre_completo']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="editar_cedula" class="block text-sm font-medium text-slate-800 mb-1">Cédula</label>
                        <input type="text" id="editar_cedula" name="cedula" maxlength="15" required value="<?php echo e((string) $usuarioEditar['cedula']); ?>" data-formato="cedula" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    </div>
                    <div>
                        <label for="editar_login" class="block text-sm font-medium text-slate-800 mb-1">Usuario de acceso</label>
                        <input type="text" id="editar_login" name="usuario_login" maxlength="40" required value="<?php echo e((string) $usuarioEditar['usuario_login']); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="editar_rol" class="block text-sm font-medium text-slate-800 mb-1">Rol asignado</label>
                        <select id="editar_rol" name="id_rol" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                            <?php foreach ($roles as $rol): ?>
                                <?php $selRol = ((int) $rol['id_rol'] === (int) $usuarioEditar['id_rol']) ? 'selected' : ''; ?>
                                <option value="<?php echo e((string) $rol['id_rol']); ?>" <?php echo $selRol; ?>>
                                    <?php echo e((string) $rol['nombre_rol']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="editar_estado" class="block text-sm font-medium text-slate-800 mb-1">Estado</label>
                        <select id="editar_estado" name="estado" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                            <option value="Activo" <?php echo ($usuarioEditar['estado'] === 'Activo') ? 'selected' : ''; ?>>Activo</option>
                            <option value="Inactivo" <?php echo ($usuarioEditar['estado'] === 'Inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="editar_clave" class="block text-sm font-medium text-slate-800 mb-1">Nueva contraseña (opcional)</label>
                    <input type="password" id="editar_clave" name="contrasena" minlength="8" placeholder="Dejar en blanco para conservar la actual" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-700 focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="<?php echo e(BASE_URL . '/modules/usuarios/index.php'); ?>" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Cancelar
                    </a>
                    <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-600">
                        Actualizar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>
<?php
require __DIR__ . '/../../includes/footer.php';
