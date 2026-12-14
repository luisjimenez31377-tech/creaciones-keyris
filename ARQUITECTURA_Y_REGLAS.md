# ARQUITECTURA_Y_REGLAS.md — Especificación Técnica PHP 8 + MariaDB

## 1. Base de Datos MariaDB (3FN)
- **Nombre sugerido:** `creaciones_keyris_db` (cotejamiento `utf8mb4_unicode_ci`).
- **Estructura:** Las **9 tablas normalizadas en 3FN** definidas en el Modelo Relacional dentro de `diagramas_correciones/`.
- **Integridad Referencial:** Todas las llaves foráneas (`FK`) deben declararse explícitamente con `ON UPDATE CASCADE` y `ON DELETE RESTRICT` para proteger la trazabilidad histórica del inventario.
- **Cálculo de Existencias:** Crear una función centralizada `obtenerSaldoMaterial(PDO $pdo, int $idMaterial): float` que calcule `SUM(entradas) - SUM(mermas + despachos)` directamente desde `movimientos_inventario`.

## 2. Mapeo Oficial de Niveles y Casos de Uso (`CU-01` a `CU-12`)
Extraído directamente de `diagramas_correciones/` (Diagrama de Casos de Uso y Árbol de Navegación). Ningún archivo puede usar un número de `CU-XX` distinto a esta tabla:

| Código / Nivel | Nombre oficial (Diagramas UML / Árbol de Navegación) | Actores autorizados | Módulo |
| :--- | :--- | :--- | :--- |
| `Nivel 0.0` | Inicio / Validación de Credenciales (Acceso según Perfil) | `Administrador`, `Almacenista` | `modules/auth/` |
| `Nivel 1.0` | Panel Principal (Dashboard de Almacén e Indicadores Rápidos) | `Administrador`, `Almacenista` | `modules/dashboard/` |
| `CU-01` (`1.1`) | Gestionar usuarios y roles | `Administrador` | `modules/usuarios/` |
| `CU-02` (`2.1`) | Gestionar materiales y ubicación física | `Administrador` | `modules/materiales/`, `modules/ubicaciones/` |
| `CU-03` (`2.2`) | Gestionar catálogo de herramientas | `Administrador` | `modules/herramientas/` |
| `CU-04` (`2.3`) | Gestionar proveedores | `Administrador` | `modules/proveedores/` |
| `CU-05` (`3.1`) | Consultar existencias y ubicación en depósito | `Administrador`, `Almacenista` | `modules/existencias/` |
| `CU-06` (`3.2`) | Registrar entradas y mermas de materiales | `Administrador`, `Almacenista` | `modules/movimientos/` |
| `CU-07` (`3.3`) | Registrar despacho de materiales (al taller) | `Administrador`, `Almacenista` | `modules/despachos/` |
| `CU-08` (`3.4`) | Registrar asignación y devolución de herramientas | `Administrador`, `Almacenista` | `modules/asignaciones/` |
| `CU-09` (`4.1`) | Consultar alertas de stock mínimo | `Administrador`, `Almacenista` | `modules/alertas/` |
| `CU-10` (`4.2`) | Generar reportes de inventario y movimientos | `Administrador`, `Almacenista` | `modules/reportes/` |
| `CU-11` (`4.3`) | Gestionar respaldos de base de datos (supervisión y ejecución manual) | `Administrador` | `modules/respaldos/` |
| `CU-12` (`4.3`) | Ejecutar respaldo automático de base de datos | `Sistema / Temporizador (SGBD)` | `modules/respaldos/` |

## 3. Convenciones de Archivos PHP
- **Separación de responsabilidades:**
  - `config/conexion.php`: Instancia única `$pdo` con credenciales locales.
  - `includes/helpers.php`: Funciones `e()`, `formatearBs()`, `verificarCsrf()`, `flashMessage()`, `obtenerSaldoMaterial()`.
  - `includes/auth_guard.php`: Verifica sesión activa y rol autorizado antes de cargar cualquier vista privada.
  - `modules/<modulo>/`: Archivos separados para vista (`index.php`, `crear.php`, `editar.php`), procesamiento (`guardar.php`, `procesar.php`) y endpoints JSON ligeros (`api_saldo.php`).

## 4. Separación Estricta de Capas (MVC Simplificado) y Principio DRY
- **Controladores (`procesar.php`, `api_*.php`):** PHP 8 puro. Validan sesión y CSRF, ejecutan PDO, guardan mensajes flash y redirigen (PRG). Prohibido emitir HTML.
- **Vistas (`index.php`, `crear.php`, `editar.php`):** Conservan extensión `.php` solo para `auth_guard.php`, `include` de plantillas y `e()`. Por dentro son HTML5 + Tailwind CSS; prohibido escribir SQL (`prepare`, `query`, `PDO`), procesar `$_POST` o incrustar `<script>`.
- **Comportamiento (`assets/js/<modulo>.js`):** JS Vanilla modular con `// @ts-check` en línea 1, cargado con `defer` desde `includes/footer.php`. Prohibido usar eventos inline (`onclick`, `onchange`); enlazar siempre con `addEventListener`.
- **Centralización (Principio DRY):** Centralizar conexión PDO, helpers (`e()`, `formatearBs()`, CSRF, flash, saldo 3FN), guardia de roles y layout compartido en `config/` e `includes/`.

## 5. Estándar de Comentarios Sobrios y Profesionales
- Comentar `.php`, `.sql` y `.js` en español natural, directo y sin emojis ni adornos ASCII:
  1. **Encabezado (1-2 líneas):** Propósito del archivo y Caso de Uso (`CU-XX`).
  2. **Funciones y bloques clave (1 línea):** Qué hace la función o bloque de forma concisa.
  3. **Reglas de negocio (1 línea):** Aclarar únicamente validaciones no obvias en SQL/PHP.