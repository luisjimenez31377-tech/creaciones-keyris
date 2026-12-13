# BITACORA.md — Registro de Desarrollo y Estado del Sistema

## Estado Actual
- **Fase:** Inicio de desarrollo técnico (Post-aprobación de los 28 diagramas UML y Árbol de Navegación por las profesoras Maricela Materano y Yesmín).
- **Entorno:** `/home/luis/Documentos/creaciones-keyris/` enlazado a `/srv/http/creaciones-keyris/`.
- **Rama activa:** `avance` (pendiente de crear en primer commit).

## Checklist de Implementación (Orden Sugerido)
- [ ] **Fase 0 — Arquitectura y Estructura:** Leer `diagramas/`, generar carpetas del sistema según Árbol de Navegación, configurar Tailwind CSS local (`app.css`) y crear `backups/.htaccess`.
- [ ] **Fase 1 — Base de Datos (`sql/schema_3fn.sql`):** Generar script SQL de las 9 tablas en 3FN + datos iniciales (usuario Administrador y Almacenista de prueba, ubicaciones, categorías y materiales textiles en Bs.).
- [ ] **Fase 2 — Núcleo PHP y Plantilla Base:** Implementar `config/conexion.php`, `includes/helpers.php`, `includes/auth_guard.php`, layout Tailwind ("Alta Costura") y `CU-01` (Login/Logout).
- [ ] **Fase 3 — Catálogos Maestros:** Implementar gestión de Usuarios, Ubicaciones, Proveedores y Materiales (`CU-02` a `CU-05`).
- [ ] **Fase 4 — Operaciones Críticas:** Implementar `CU-06` (Entradas y Mermas con JS dinámico y validación de stock) y `CU-07` (Despachos al taller).
- [ ] **Fase 5 — Dashboard, Kardex y Reportes:** Implementar KPIs en vivo, alertas de stock mínimo, Kardex filtrable y reportes imprimibles/CSV en `Bs.` (`CU-08` a `CU-11`).
- [ ] **Fase 6 — Módulo de Respaldos (`CU-12`):** Implementar volcado manual y automático con `mariadb-dump`, validación de integridad (`> 0 bytes`) y permisos `2775` en `backups/`.

## Historial de Sesiones
- **2026-12-13:** Aprobación definitiva de diagramas por la profesora Yesmín. Creación de carpeta raíz del proyecto, enlace simbólico en Apache y documentos de gobernanza (`AGENTS.md`, `TOKEN_BUDGET.md`, `UI_UX_SPEC.md`, `ARQUITECTURA_Y_REGLAS.md`, `BITACORA.md`).