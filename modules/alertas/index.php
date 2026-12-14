<?php
// Controlador de consulta para alertas de stock minimo (CU-09).
// Accesible para Administrador y Almacenista; evalua saldo 3FN mediante obtenerSaldoMaterial().

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_guard.php';
requerirRol(['Administrador', 'Almacenista']);
require_once __DIR__ . '/../../config/conexion.php';

// Consulta todos los materiales junto a su estante fisico en deposito.
$stmtMateriales = $pdo->prepare(
    'SELECT m.id_material, m.codigo_material, m.nombre, m.unidad_medida, m.stock_minimo,
            u.codigo_ubicacion, u.descripcion AS ubicacion_descripcion
     FROM materiales m
     INNER JOIN ubicaciones u ON m.id_ubicacion = u.id_ubicacion
     ORDER BY m.codigo_material ASC'
);
$stmtMateriales->execute();
$materiales = $stmtMateriales->fetchAll();

// Filtra los insumos cuyo saldo 3FN actual es igual o inferior al stock minimo.
$alertas = [];
$totalAgotados = 0;
$totalBajoMinimo = 0;

foreach ($materiales as $mat) {
    $saldoActual = obtenerSaldoMaterial($pdo, (int) $mat['id_material']);
    $stockMinimo = (float) $mat['stock_minimo'];

    if ($saldoActual <= $stockMinimo) {
        $esAgotado = ($saldoActual <= 0.0);
        if ($esAgotado) {
            $totalAgotados++;
        } else {
            $totalBajoMinimo++;
        }

        $mat['saldo_disponible'] = $saldoActual;
        $mat['deficit'] = max(0.0, $stockMinimo - $saldoActual);
        $mat['criticidad'] = $esAgotado ? 'Agotado' : 'Bajo Mínimo';
        $alertas[] = $mat;
    }
}

// Ordena primero los materiales agotados y luego por mayor deficit de reposicion.
usort($alertas, static function (array $a, array $b): int {
    $prioA = ($a['criticidad'] === 'Agotado') ? 0 : 1;
    $prioB = ($b['criticidad'] === 'Agotado') ? 0 : 1;
    if ($prioA !== $prioB) {
        return $prioA <=> $prioB;
    }
    return $b['deficit'] <=> $a['deficit'];
});

$tituloPagina = 'Alertas de Stock Mínimo';
$moduloActivo = 'alertas';

require __DIR__ . '/vista_alertas.php';
