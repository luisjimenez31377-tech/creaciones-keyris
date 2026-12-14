# TOKEN_BUDGET.md — Protocolo de Ahorro de Tokens

## Reglas de Ejecución para Google Antigravity
1. **Lectura Selectiva:** Leer únicamente los diagramas y archivos directamente vinculados al Caso de Uso (`CU-XX`) asignado en el turno actual. No releer todo el proyecto en cada prompt.
2. **Desarrollo Incremental por Caso de Uso:** Implementar máximo **1 módulo o 1 Caso de Uso por iteración** siguiendo el orden de `BITACORA.md`.
3. **Ediciones Quirúrgicas:** Al modificar archivos existentes, actualizar solo las funciones o secciones necesarias. Prohibido reescribir archivos completos si solo cambia un bloque.
4. **Respuestas Concisas:** Entregar código listo y un resumen técnico breve (máximo 5 líneas) de los archivos creados/modificados y qué probar en el navegador. Sin introducciones largas ni explicaciones redundantes.
5. **Reutilización de Componentes:** Usar plantillas compartidas en `includes/` (`header.php`, `sidebar.php`, `footer.php`, `auth_guard.php`, `helpers.php`) para no repetir HTML ni lógica de sesión en cada vista.
6. **Actualización de Estado:** Al finalizar cada tarea, registrar el avance en `BITACORA.md` en máximo 3 líneas para mantener memoria persistente sin gastar contexto en futuros turnos.

## Protocolo de Alerta en Archivos Críticos y Selección de Modelo
- **Archivos Sensibles (Nivel Crítico):**
  1. `sql/schema_3fn.sql` y migraciones o alteraciones de tablas.
  2. `config/conexion.php`, `includes/auth_guard.php`, `includes/helpers.php` (CSRF, XSS, saldo 3FN) y `modules/auth/*`.
  3. `modules/movimientos/procesar.php` (`CU-06`), `modules/despachos/procesar.php` (`CU-07`) y `modules/respaldos/*` (`CU-12`).
- **Detención Preventiva:** Al operar con **Gemini 4 Hydrogen** o **Flash** y recibir una solicitud sobre archivos críticos, detenerse antes de escribir código, alertar qué archivo sensible se tocará, recomendar cambiar a **Gemini 4 Neon** (o **Argon / Pro con Pensamiento Alto**) y pedir confirmación.
- **Uso de Cuota:** Tareas en archivos estándar (plantillas HTML/Tailwind, CRUD `CU-02` a `CU-05`, vistas de reportes o JS de interfaz) se ejecutan con **Gemini 4 Hydrogen** (Pensamiento Bajo/Medio) para preservar la cuota de Neon.