# BITACORA.md — Registro de Desarrollo y Estado del Sistema

## Estado Actual
- **Fase:** Inicio de desarrollo técnico (Post-aprobación de los 28 diagramas UML y Árbol de Navegación por las profesoras Maricela Materano y Yesmín).
- **Entorno:** `/home/luis/Documentos/creaciones-keyris/` enlazado a `/srv/http/creaciones-keyris/`.
- **Rama activa:** `avance` (creada a partir de `main`).

## Checklist de Implementación (Orden Sugerido)
- [x] **Fase 0 — Arquitectura y Estructura:** Lectura de `diagramas_correciones/`, creación de carpetas del sistema según Árbol de Navegación y `CU-01`..`CU-12`, configuración de `.gitignore` y protección de `backups/` (`.htaccess` e `index.php` 403).
- [x] **Fase 1 — Base de Datos (`sql/schema_3fn.sql`):** Script SQL 3FN generado con las 9 tablas InnoDB (`utf8mb4_unicode_ci`) 100% fieles al Modelo Relacional (`diagramas_correciones/`), integridad `ON UPDATE CASCADE / ON DELETE RESTRICT` y datos semilla iniciales.
- [x] **Fase 2 — Núcleo PHP y Módulo de Acceso:** Implementados `config/conexion.php` (excluido en `.gitignore`), `includes/helpers.php`, `includes/auth_guard.php`, `index.php`, `modules/auth/*` (Nivel 0.0: login/logout PRG + CSRF), `assets/js/auth.js` y `assets/css/app.css`.
- [x] **Fase 3 — Rediseño Tailwind, Plantillas Globales y Dashboard (Nivel 1.0):** Actualizada identidad "Atelier Alta Costura" en `UI_UX_SPEC.md` y `assets/css/app.css`, rediseñado `modules/auth/login.php` (Split-Screen), creados `includes/header.php`, `sidebar.php`, `footer.php`, `assets/js/app.js` y `modules/dashboard/*`.
- [x] **Fase 3B / Fase 4 — Catálogos Maestros (`CU-01` a `CU-04`):** Implementados `modules/usuarios/`, `modules/materiales/` (incluyendo `ubicaciones` y saldo 3FN en vivo), `modules/herramientas/`, `modules/proveedores/` y `assets/js/catalogos.js` con acceso exclusivo Administrador, CSRF, PRG y alineación 100% al esquema `sql/schema_3fn.sql`.
- [x] **Fase 5 — Control de Inventario y Operaciones Críticas (`CU-05` a `CU-08`):** Implementados `modules/existencias/` (`CU-05`), `modules/movimientos/` (`CU-06`), `modules/despachos/` (`CU-07`), `modules/asignaciones/` (`CU-08`) y `assets/js/operaciones.js` con transacciones ACID (`FOR UPDATE`), saldo 3FN y acceso para `Administrador` y `Almacenista`.
- [x] **Fase 6 — Alertas, Reportes y Respaldos (`CU-09` a `CU-12`):** Implementados `modules/alertas/` (`CU-09`), `modules/reportes/` (`CU-10` con `@media print` y exportación CSV UTF-8 BOM), `assets/js/reportes.js` y `modules/respaldos/` (`CU-11`/`CU-12` con `mariadb-dump`, descarga autenticada y `backups/` protegida).

## Mapa Oficial de Casos de Uso (Extraído de `diagramas_correciones/`)
- **0.0 Acceso / Validación de Credenciales:** Inicio y cierre de sesión por perfil (`Administrador` / `Almacenista`).
- **1.0 Panel Principal (Dashboard):** Indicadores rápidos y navegación según rol (`Administrador` / `Almacenista`).
- **CU-01:** Gestionar usuarios y roles (`Administrador`).
- **CU-02:** Gestionar materiales y ubicación física (`Administrador`).
- **CU-03:** Gestionar catálogo de herramientas (`Administrador`).
- **CU-04:** Gestionar proveedores (`Administrador`).
- **CU-05:** Consultar existencias y ubicación en depósito (`Administrador`, `Almacenista`).
- **CU-06:** Registrar entradas y mermas de materiales (`Administrador`, `Almacenista`).
- **CU-07:** Registrar despacho de materiales (`Administrador`, `Almacenista`).
- **CU-08:** Registrar asignación y devolución de herramientas (`Administrador`, `Almacenista`).
- **CU-09:** Consultar alertas de stock mínimo (`Administrador`, `Almacenista`).
- **CU-10:** Generar reportes de inventario y movimientos (`Administrador`, `Almacenista`).
- **CU-11:** Gestionar respaldos de base de datos — supervisión y ejecución manual (`Administrador`).
- **CU-12:** Ejecutar respaldo automático de base de datos (`Sistema / Temporizador SGBD`).

## Historial de Sesiones
- **2026-12-13:** Aprobación definitiva de diagramas por la profesora Yesmín. Creación de carpeta raíz del proyecto, enlace simbólico en Apache y documentos de gobernanza (`AGENTS.md`, `TOKEN_BUDGET.md`, `UI_UX_SPEC.md`, `ARQUITECTURA_Y_REGLAS.md`, `BITACORA.md`).
- **2026-12-13 (Fase 0):** Creada rama `avance` (con `main` intacta), `.gitignore` y estructura modular de directorios (`sql/`, `config/`, `includes/`, `assets/`, `backups/`, `modules/*`) alineada con el Árbol de Navegación y `CU-01`..`CU-12`.
- **2026-12-13 (Fase 0 — Limpieza):** Normalizados a mayúsculas los 5 `.md` de raíz, actualizadas referencias a `diagramas_correciones/` y separación `backups/` (`.sql`) vs `modules/respaldos/` (PHP `CU-12`), y protegida `backups/` con `.htaccess` e `index.php` (HTTP 403).
- **2026-12-13 (Fase 0 — Gobernanza MVC/DRY):** Incorporada en `AGENTS.md` y `ARQUITECTURA_Y_REGLAS.md` la separación estricta de capas (Controladores PHP puro, Vistas `.php` solo para `auth_guard`/`include`/`e()`, JS modular con `addEventListener`), principio DRY y estándar de comentarios sobrios y profesionales.
- **2026-12-13 (Fase 0 — Protocolo de Modelos):** Añadido en `AGENTS.md` y `TOKEN_BUDGET.md` el protocolo de detención preventiva en archivos críticos (BD, seguridad/núcleo, `CU-06`, `CU-07`, `CU-12`) con recomendación de cambio a Gemini 4 Neon / Argon / Pro.
- **2026-12-13 (Fase 1 — Esquema 3FN):** Creado `sql/schema_3fn.sql` con las 9 tablas 100% fieles al Modelo Relacional (`creaciones_keyris_db`), `id_proveedor` nullable para mermas y datos semilla con usuarios `bcrypt` y entradas iniciales; normalizada la ruta `diagramas_correciones/` en los `.md`.
- **2026-12-13 (Fase 2 — Núcleo y Acceso):** Auditados los 28 diagramas de `diagramas_correciones/` y fijado el mapa oficial `CU-01`..`CU-12`. Creados `config/conexion.php` (ignorado en `.gitignore`), `includes/helpers.php`, `includes/auth_guard.php`, `index.php`, `modules/auth/*`, `assets/js/auth.js` y `assets/css/app.css`.
- **2026-12-13 (Diagnóstico Apache 403):** Confirmados `+x` en `/home/luis` (`701`) y `FollowSymLinks`/`DirectoryIndex index.php` en `httpd.conf`; causa raíz detectada: `ProtectHome=yes` en `httpd.service` y `AllowOverride None` en `/srv/http` (pendiente aplicar con `sudo`). Aplicado `chmod 2775` en `backups/`.
- **2026-12-13 (Fase 3 — Diseño Editorial, Plantillas y Nivel 1.0):** Definida paleta "Atelier Alta Costura" en `UI_UX_SPEC.md` y `assets/css/app.css`; rediseñado `login.php` (Split-Screen); creadas plantillas globales (`includes/header.php`, `sidebar.php`, `footer.php`), `assets/js/app.js` y Panel Principal (`modules/dashboard/*` con KPIs 3FN).
- **2026-12-14 (Fase 4 — Catálogos `CU-01`..`CU-04`):** Implementados Usuarios/Roles (`CU-01`), Materiales/Ubicaciones con `obtenerSaldoMaterial()` (`CU-02`), Herramientas (`CU-03`), Proveedores con validación RIF (`CU-04`) y `assets/js/catalogos.js`, 100% alineados con `sql/schema_3fn.sql` (sin columnas monetarias extra).
- **2026-12-14 (Corrección Login Split-Screen):** Restaurado diseño Split-Screen de Fase 3 en `modules/auth/login.php` y corregido `.hidden` en `assets/css/app.css` (sin `!important`, respetando `lg:flex` y modales `CU-01`..`CU-04`).
- **2026-12-14 (Fase 5 — Operación `CU-05`..`CU-08`):** Implementados Existencias 3FN (`CU-05`), Entradas/Mermas ACID en `modules/movimientos/` (`CU-06`), Despachos ACID con `FOR UPDATE` (`CU-07`), Asignación/Devolución atómica de herramientas (`CU-08`) y `assets/js/operaciones.js`.
- **2026-12-14 (UI Modales Globales):** Reemplazados `window.confirm()` y `window.alert()` por `<dialog id="modal-sistema">` en `includes/footer.php` y `assets/js/ui_modales.js` (`data-confirm`, `confirmarAccionModal`, `mostrarAlertaModal`).
- **2026-12-14 (Fase 6 — Cierre `CU-09`..`CU-12`):** Completados los 12 Casos de Uso (`CU-01`..`CU-12`): Alertas 3FN (`CU-09`), Reportes Kardex imprimibles y CSV UTF-8 BOM (`CU-10`, `assets/js/reportes.js`) y Respaldos manual/automático con `mariadb-dump` y descarga autenticada (`CU-11`/`CU-12`).
- **2026-12-14 (Limpieza de Datos Semilla):** Eliminados los datos semilla operativos en `sql/schema_3fn.sql` y en `creaciones_keyris_db`, conservando únicamente los 2 roles y el usuario `admin`.