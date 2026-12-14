# BITACORA.md — Registro de Desarrollo y Estado del Sistema

## Estado Actual
- **Fase:** Inicio de desarrollo técnico (Post-aprobación de los 28 diagramas UML y Árbol de Navegación por las profesoras Maricela Materano y Yesmín).
- **Entorno:** `/home/luis/Documentos/creaciones-keyris/` enlazado a `/srv/http/creaciones-keyris/`.
- **Rama activa:** `avance` (creada a partir de `main`).

## Checklist de Implementación (Orden Sugerido)
- [x] **Fase 0 — Arquitectura y Estructura:** Lectura de `diagramas_correciones/`, creación de carpetas del sistema según Árbol de Navegación y `CU-01`..`CU-12`, configuración de `.gitignore` y protección de `backups/` (`.htaccess` e `index.php` 403).
- [x] **Fase 1 — Base de Datos (`sql/schema_3fn.sql`):** Script SQL 3FN generado con las 9 tablas InnoDB (`utf8mb4_unicode_ci`) 100% fieles al Modelo Relacional (`diagramas_correciones/`), integridad `ON UPDATE CASCADE / ON DELETE RESTRICT` y datos semilla iniciales.
- [ ] **Fase 2 — Núcleo PHP y Plantilla Base:** Implementar `config/conexion.php`, `includes/helpers.php`, `includes/auth_guard.php`, layout Tailwind ("Alta Costura") y `CU-01` (Login/Logout).
- [ ] **Fase 3 — Catálogos Maestros:** Implementar gestión de Usuarios, Ubicaciones, Proveedores y Materiales (`CU-02` a `CU-05`).
- [ ] **Fase 4 — Operaciones Críticas:** Implementar `CU-06` (Entradas y Mermas con JS dinámico y validación de stock) y `CU-07` (Despachos al taller).
- [ ] **Fase 5 — Dashboard, Kardex y Reportes:** Implementar KPIs en vivo, alertas de stock mínimo, Kardex filtrable y reportes imprimibles/CSV en `Bs.` (`CU-08` a `CU-11`).
- [ ] **Fase 6 — Módulo de Respaldos (`CU-12`):** Implementar en `modules/respaldos/` la lógica PHP de volcado manual y automático con `mariadb-dump`, validación de integridad (`> 0 bytes`) y almacenamiento de `.sql` en `backups/` (permisos `2775`).

## Historial de Sesiones
- **2026-12-13:** Aprobación definitiva de diagramas por la profesora Yesmín. Creación de carpeta raíz del proyecto, enlace simbólico en Apache y documentos de gobernanza (`AGENTS.md`, `TOKEN_BUDGET.md`, `UI_UX_SPEC.md`, `ARQUITECTURA_Y_REGLAS.md`, `BITACORA.md`).
- **2026-12-13 (Fase 0):** Creada rama `avance` (con `main` intacta), `.gitignore` y estructura modular de directorios (`sql/`, `config/`, `includes/`, `assets/`, `backups/`, `modules/*`) alineada con el Árbol de Navegación y `CU-01`..`CU-12`.
- **2026-12-13 (Fase 0 — Limpieza):** Normalizados a mayúsculas los 5 `.md` de raíz, actualizadas referencias a `diagramas_correciones/` y separación `backups/` (`.sql`) vs `modules/respaldos/` (PHP `CU-12`), y protegida `backups/` con `.htaccess` e `index.php` (HTTP 403).
- **2026-12-13 (Fase 0 — Gobernanza MVC/DRY):** Incorporada en `AGENTS.md` y `ARQUITECTURA_Y_REGLAS.md` la separación estricta de capas (Controladores PHP puro, Vistas `.php` solo para `auth_guard`/`include`/`e()`, JS modular con `addEventListener`), principio DRY y estándar de comentarios sobrios y profesionales.
- **2026-12-13 (Fase 0 — Protocolo de Modelos):** Añadido en `AGENTS.md` y `TOKEN_BUDGET.md` el protocolo de detención preventiva en archivos críticos (BD, seguridad/núcleo, `CU-06`, `CU-07`, `CU-12`) con recomendación de cambio a Gemini 4 Neon / Argon / Pro.
- **2026-12-13 (Fase 1 — Esquema 3FN):** Creado `sql/schema_3fn.sql` con las 9 tablas 100% fieles al Modelo Relacional (`creaciones_keyris_db`), `id_proveedor` nullable para mermas y datos semilla con usuarios `bcrypt` y entradas iniciales; normalizada la ruta `diagramas_correciones/` en los `.md`.