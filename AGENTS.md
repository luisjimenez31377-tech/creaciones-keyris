# AGENTS.md — Sistema Automatizado de Gestión de Inventario de Almacén (Creaciones Keyris C.A.)

## 1. Identidad y Contexto del Proyecto
- **Sistema:** Sistema Automatizado de Gestión de Inventario de Almacén — *Creaciones Keyris C.A.* (Morón, Estado Carabobo, Venezuela).
- **Autores / Equipo:** Luis Jiménez (desarrollador principal), Félix Bracho y Rusbel Medina.
- **Propósito:** Proyecto socio-tecnológico universitario (UPTPC) con defensa oral individual de código. **Cada línea generada debe ser clara, didáctica y auditada**, sin magia oculta ni sobreingeniería.
- **Fuente de verdad arquitectónica:** Los diagramas UML y el Modelo Relacional ubicados en `diagramas_correcciones/` (Diagrama de Casos de Uso `CU-01` a `CU-12`, Diagrama de Clases, Modelo Relacional en 3FN, Árbol de Navegación y 24 diagramas de Secuencia `DS` y Actividad `DA`).

## 2. Stack Tecnológico Estricto
- **Backend:** PHP 8.x nativo (prohibido usar Laravel, Symfony o frameworks pesados).
- **Base de Datos:** MariaDB con conexión exclusiva mediante **PDO** (`utf8mb4`, `ERRMODE_EXCEPTION`, `EMULATE_PREPARES => false`).
- **Frontend:** HTML5 semántico + **Tailwind CSS** compilado localmente (`assets/css/app.css`, sin depender de CDN externo en producción/defensa) + **JavaScript Vanilla** modular (`// @ts-check` en la cabecera de cada `.js`).
- **Servidor Local:** Apache `httpd` en Garuda Linux (`http://127.0.0.1/creaciones-keyris/`).

## 3. Protocolo Obligatorio Antes de Crear Carpetas o Código
1. **Inspección inicial:** Antes de crear la estructura de directorios, lee todos los archivos disponibles en `diagramas_correcciones/` para alinear exactamente los nombres de tablas, atributos, métodos, roles y módulos con el Árbol de Navegación y los 12 Casos de Uso.
2. **Estructura modular:** Crea las carpetas siguiendo fielmente el Árbol de Navegación aprobado (no Carta Estructurada) y el Diagrama de Clases.
3. **Flujo Git:** Trabajar siempre en la rama `avance` (crear si no existe). Nunca ejecutar `git push` sin autorización explícita y mantener `main` intacta.

## 4. Reglas de Negocio Inquebrantables
- **Moneda:** Todos los costos, precios y valorizaciones se expresan **exclusivamente en Bolívares (`Bs.`)**. Prohibido usar dólares (`$`, `USD`).
- **Tercera Forma Normal (3FN):** El saldo disponible (`saldo_disponible`) de un material **NO se almacena como columna fija**; se calcula dinámicamente mediante `SUM` sobre `movimientos_inventario` (entradas menos mermas y despachos).
- **Entradas vs. Mermas (`CU-06`):**
  - Si `tipo_movimiento === 'Entrada'`: `id_proveedor` es obligatorio (`> 0`).
  - Si `tipo_movimiento === 'Merma'`: `id_proveedor` debe guardarse como `NULL` y el sistema debe validar previamente que `saldo_disponible >= cantidad`.
- **Despachos al Taller (`CU-07`):** Validar siempre `saldo_disponible >= cantidad` antes de registrar la salida.
- **Respaldos (`CU-12`):** Implementar respaldo manual y verificación de respaldo automático diario mediante `mariadb-dump` desde la lógica PHP en `modules/respaldos/`, validando existencia y tamaño `> 0 bytes` del archivo `.sql` almacenado en la carpeta `backups/` de la raíz.

## 5. Estándar de Código y Seguridad
- **Prevención SQLi:** 100% consultas preparadas con PDO (`prepare()` + `execute()`). Prohibido concatenar variables en cadenas SQL.
- **Prevención XSS:** Escapar toda salida HTML con una función helper `e($valor)` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`).
- **Prevención CSRF:** Token `$_SESSION['csrf_token']` validado en todo formulario `POST`.
- **Patrón PRG:** Todo procesamiento `POST` exitoso debe redirigir con `header('Location: ...')` y mensajes flash en sesión (`POST-Redirect-GET`).
- **Comentarios didácticos:** Comentar en español el propósito de cada bloque lógico y consulta SQL para facilitar el estudio y la defensa oral.

## 6. Regla de Separación Estricta de Capas (MVC Simplificado) y DRY
- **Controladores (`modules/<modulo>/procesar.php` y endpoints `api_*.php`):** PHP 8 puro. Reciben peticiones `POST`/`GET`, validan sesión y CSRF, ejecutan consultas PDO, guardan mensajes flash y redirigen (`POST-Redirect-GET`). Prohibido incluir etiquetas HTML.
- **Vistas (`modules/<modulo>/index.php`, `crear.php`, `editar.php`):** Conservarán extensión `.php` únicamente para ejecutar `auth_guard.php`, reutilizar plantillas (`include`) y pintar variables ya preparadas con `e()`. Por dentro serán HTML5 + Tailwind CSS; queda prohibido escribir consultas SQL (`prepare`, `query`, `PDO`), lógica de procesamiento `$_POST` o bloques `<script>` incrustados.
- **Comportamiento (`assets/js/<modulo>.js`):** JavaScript Vanilla modular con `// @ts-check` en la primera línea, cargado con `defer` desde `includes/footer.php`. Prohibido usar atributos inline (`onclick="..."`, `onchange="..."`) en el HTML; todo evento se enlaza con `addEventListener`.
- **Centralización (Principio DRY):** Toda utilidad compartida (conexión PDO, escape XSS, CSRF, formato en `Bs.`, cálculo de saldo 3FN y guardia de roles) vive una sola vez en `config/` e `includes/`.

## 7. Estándar de Comentarios Sobrios y Profesionales
- Todos los archivos `.php`, `.sql` y `.js` deben comentarse en español natural, directo y profesional (sin emojis, sin adornos ASCII extravagantes y sin bloques de texto innecesarios) para facilitar la lectura del equipo (Luis, Félix y Rusbel) y la defensa oral:
  1. **Encabezado de archivo (1-2 líneas):** Indica brevemente el propósito del archivo y su Caso de Uso (`CU-XX`).
  2. **Funciones y bloques clave (1 línea):** Explica de forma concisa qué hace la función o el bloque (ejemplo: `// Calcula el saldo disponible sumando entradas y restando salidas/mermas.`).
  3. **Reglas de negocio en SQL/PHP (1 línea):** Aclara únicamente validaciones no obvias (ejemplo: `// En mermas el proveedor va NULL porque no corresponde a una compra.`).

## 8. Protocolo de Alerta en Archivos Críticos y Selección de Modelo
- **Clasificación de Archivos Sensibles (Nivel Crítico):**
  1. **Base de datos:** `sql/schema_3fn.sql` y cualquier migración o alteración de tablas.
  2. **Seguridad y núcleo:** `config/conexion.php`, `includes/auth_guard.php`, `includes/helpers.php` (CSRF, XSS, cálculo de saldo 3FN) y `modules/auth/*`.
  3. **Lógica transaccional y respaldos:** `modules/movimientos/procesar.php` (`CU-06`), `modules/despachos/procesar.php` (`CU-07`) y `modules/respaldos/*` (`CU-12`).
- **Regla de Detención Preventiva (Alerta antes de editar):**
  - Si una instrucción solicita crear o modificar alguno de los archivos críticos anteriores y el agente opera con un modelo rápido/cotidiano (**Gemini 4 Hydrogen** o **Flash**), **debe detenerse antes de escribir código**, alertar explícitamente qué archivo sensible se va a tocar y recomendar cambiar a **Gemini 4 Neon** (o **Argon / Pro con Pensamiento Alto**), pidiendo confirmación antes de proceder.
  - Si la tarea involucra únicamente archivos estándar (plantillas HTML/Tailwind, catálogos CRUD `CU-02` a `CU-05`, vistas de reportes o JS de interfaz), puede ejecutarse directamente con **Gemini 4 Hydrogen** (Pensamiento Bajo/Medio) para conservar la cuota semanal de Neon.