# ARQUITECTURA_Y_REGLAS.md — Especificación Técnica PHP 8 + MariaDB

## 1. Base de Datos MariaDB (3FN)
- **Nombre sugerido:** `creaciones_keyris_db` (cotejamiento `utf8mb4_unicode_ci`).
- **Estructura:** Las **9 tablas normalizadas en 3FN** definidas en el Modelo Relacional dentro de `diagramas_correcciones/`.
- **Integridad Referencial:** Todas las llaves foráneas (`FK`) deben declararse explícitamente con `ON UPDATE CASCADE` y `ON DELETE RESTRICT` para proteger la trazabilidad histórica del inventario.
- **Cálculo de Existencias:** Crear una función centralizada `obtenerSaldoMaterial(PDO $pdo, int $idMaterial): float` que calcule `SUM(entradas) - SUM(mermas + despachos)` directamente desde `movimientos_inventario`.

## 2. Mapeo de los 12 Casos de Uso (`CU-01` a `CU-12`)
Antigravity debe mapear cada caso de uso de `diagramas_correcciones/` con su respectiva vista y controlador/procesador PHP:
- **Gestión de Acceso y Usuarios (`CU-01` a `CU-03`):** Inicio de sesión con `password_hash()` / `password_verify()`, gestión de usuarios y control de roles (*Administrador* vs. *Almacenista*).
- **Catálogos Base (`CU-04`, `CU-05`):** Gestión de materiales/insumos textiles, categorías, unidades de medida, stock mínimo, ubicaciones físicas en almacén y proveedores.
- **Operaciones de Inventario (`CU-06`, `CU-07`):**
  - `CU-06`: Registro de entradas de mercancía (con proveedor) y mermas/pérdidas (sin proveedor, validando stock).
  - `CU-07`: Registro de despachos/salidas hacia el taller de confección (validando stock y orden/destino).
- **Consultas, Alertas y Reportes (`CU-08` a `CU-11`):** Consulta de existencias en tiempo real, alertas visuales de stock bajo, historial Kardex por material/fecha y generación de reportes valorizados en **Bs.**
- **Seguridad y Respaldos (`CU-12`):**
  - Lógica PHP del módulo en `modules/respaldos/`; la carpeta `backups/` de la raíz almacena únicamente los archivos `.sql` generados.
  - Respaldo manual bajo demanda desde el panel del Administrador.
  - Verificación automática al iniciar sesión el Administrador: si no existe un respaldo `.sql` del día actual en `backups/`, ejecutar el volcado en segundo plano y registrar el evento.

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