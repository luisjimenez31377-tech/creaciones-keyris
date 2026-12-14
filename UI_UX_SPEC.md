# UI_UX_SPEC.md — Especificación Visual y Experiencia de Usuario

## 1. Identidad Visual Corporativa ("Atelier Alta Costura")
Diseño editorial refinado, luminoso y sofisticado inspirado en una casa de **prendas de alta costura elegante** para **Creaciones Keyris C.A.** (Morón, Estado Carabobo), priorizando jerarquía tipográfica, contraste nítido y legibilidad operativa en almacén.

| Elemento | Color | HEX | Clases Tailwind CSS |
| :--- | :--- | :--- | :--- |
| **Sidebar / Panel Editorial** | Azul Medianoche Sastre | `#0F172A` | `bg-slate-900 text-slate-100` (degradado `from-slate-950 via-slate-900 to-indigo-950`) |
| **Acento Principal (Marca)** | Índigo Zafiro Couture | `#4338CA` | `bg-indigo-700 hover:bg-indigo-600 text-white` |
| **Detalle de Distinción** | Dorado Champagne | `#CA8A04` | `border-yellow-600 text-yellow-600` / `text-yellow-400` |
| **Fondo Principal (Lienzo)** | Seda Alabastro | `#F8FAFC` | `bg-slate-50 text-slate-900` |
| **Tarjetas, Modales y Tablas** | Blanco Marfil + Borde Sutil | `#FFFFFF` / `#E2E8F0` | `bg-white border border-slate-200 rounded-xl shadow-sm` |
| **Estado: Óptimo / Entrada / Disponible** | Verde Jade | `#059669` | `bg-emerald-50 text-emerald-700 border-emerald-200` |
| **Estado: Stock Bajo / Alerta** | Ámbar Miel | `#D97706` | `bg-amber-50 text-amber-700 border-amber-200` |
| **Estado: Merma / Agotado / Dañada** | Rojo Rubí | `#E11D48` | `bg-rose-50 text-rose-700 border-rose-200` |
| **Estado: Despacho / Asignada** | Azul Cobalto | `#2563EB` | `bg-blue-50 text-blue-700 border-blue-200` |

## 2. Layout y Navegación (Árbol de Navegación)
- **Pantalla de Acceso (`modules/auth/login.php`):** Composición *Split-Screen* editorial con panel izquierdo de identidad en degradado `from-slate-950 via-slate-900 to-indigo-950` y formulario limpio a la derecha sin registro público.
- **Estructura Privada:** Sidebar colapsable responsivo a la izquierda (`bg-slate-900`) + Barra superior limpia con título del módulo actual, usuario en sesión, insignia de rol (*Administrador* o *Almacenista*) y cierre de sesión.
- **Control de visibilidad por rol:** El menú lateral renderiza solo las opciones permitidas según `$_SESSION['rol']` y `ARQUITECTURA_Y_REGLAS.md` (verificado también en backend en cada ruta).

## 3. Patrones de Interfaz por Módulo
- **Dashboard (Nivel 1.0):** 4 tarjetas KPI con filete superior `border-t-2 border-yellow-600` (Total Materiales, Alertas de Stock Mínimo, Herramientas Disponibles/Asignadas y Movimientos Recientes) + tabla de últimos 5 movimientos del Kardex + accesos directos acordes al rol.
- **Tablas de Datos:** Buscador instantáneo en cliente (JS Vanilla), filtro por ubicación/estado, cantidades numéricas alineadas a la derecha con `tabular-nums` y badges de estado.
- **Formularios Críticos (`CU-06` y `CU-07`):** Diseño en 2 columnas (*Split-View*) con vista previa en vivo de `codigo_ubicacion` y `saldo_disponible` antes de guardar.
- **Reportes (`CU-10`):** Vista limpia con reglas `@media print` y membrete institucional de *Creaciones Keyris C.A.* (Morón, Carabobo).

## 4. Interactividad en JavaScript Vanilla (`assets/js/`)
- Código modular con `// @ts-check` en la línea 1 y eventos enlazados exclusivamente con `addEventListener`:
  - `app.js`: Menú móvil responsivo del sidebar y cierre interactivo de alertas flash.
  - `auth.js`: Visibilidad de contraseña y validación previa en el acceso.
  - `movimientos.js`, `filtros.js`, `modales.js`: Dinamismo de formularios críticos y tablas en fases siguientes.
