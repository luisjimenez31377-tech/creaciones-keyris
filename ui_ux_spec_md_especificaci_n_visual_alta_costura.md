# UI_UX_SPEC.md — Especificación Visual y Experiencia de Usuario

## 1. Identidad Visual Corporativa ("Alta Costura")
Diseño editorial sobrio y elegante inspirado en sastrería y confección de alta costura para **Creaciones Keyris C.A.**, manteniendo alta legibilidad operativa para control de almacén.

| Elemento | Color | HEX | Clases Tailwind CSS |
| :--- | :--- | :--- | :--- |
| **Sidebar / Estructura oscura** | Negro Carbón Sastre | `#18181B` | `bg-zinc-900 text-zinc-100` |
| **Acento Principal (Marca)** | Vino Borgoña Couture | `#881337` | `bg-rose-900 hover:bg-rose-800 text-white` |
| **Detalle de Distinción** | Oro Viejo / Champagne | `#B45309` | `border-amber-700 text-amber-700` |
| **Fondo Principal (Lienzo)** | Marfil / Lino Claro | `#FAFAF9` | `bg-stone-50 text-stone-900` |
| **Tarjetas, Modales y Tablas** | Blanco Puro + Borde Piedra | `#FFFFFF` / `#E7E5E4` | `bg-white border border-stone-200 rounded-lg shadow-sm` |
| **Estado: Óptimo / Entrada** | Verde Esmeralda | `#047857` | `bg-emerald-50 text-emerald-700 border-emerald-200` |
| **Estado: Stock Bajo (Alerta)** | Ámbar Cálido | `#B45309` | `bg-amber-50 text-amber-800 border-amber-200` |
| **Estado: Merma / Agotado** | Carmesí | `#B91C1C` | `bg-red-50 text-red-700 border-red-200` |

## 2. Layout y Navegación (Árbol de Navegación)
- **Estructura:** Sidebar colapsable responsivo a la izquierda (`bg-zinc-900`) + Barra superior limpia con título del módulo actual, rol activo (*Administrador* o *Almacenista*) y botón de cierre de sesión.
- **Control de visibilidad por rol:** El menú lateral renderiza solo las opciones permitidas según `$_SESSION['rol']` (verificado también en backend en cada ruta).

## 3. Patrones de Interfaz por Módulo
- **Dashboard:** 4 tarjetas KPI con filete superior `border-t-2 border-amber-700` (Total Materiales, Alertas de Stock Mínimo, Entradas del Mes, Despachos al Taller) + tabla de materiales con stock crítico + últimos movimientos registrados.
- **Tablas de Datos (Materiales, Proveedores, Kardex):** Buscador instantáneo en cliente (JS Vanilla), filtro por categoría/ubicación, montos en **`Bs.`** alineados a la derecha con `tabular-nums`, y badges de estado.
- **Formularios Críticos (`CU-06` Entradas/Mermas y `CU-07` Despachos):** Diseño en 2 columnas (*Split-View*): formulario a la izquierda y panel de vista previa en vivo a la derecha que muestra ubicación en almacén (`codigo_ubicacion`) y `saldo_disponible` actual antes de guardar.
- **Comprobantes y Reportes:** Vista limpia con reglas `@media print` para imprimir o guardar en PDF desde el navegador con membrete institucional de *Creaciones Keyris C.A.* (Morón, Carabobo) y exportación directa a `.csv` compatible con OnlyOffice.

## 4. Interactividad en JavaScript Vanilla (`assets/js/`)
- Código limpio y modular usando `// @ts-check`, funciones pequeñas con nombres descriptivos y manejo de eventos sin librerías externas:
  - `movimientos.js`: Alterna visibilidad y atributo `required` del campo `id_proveedor` según se elija `Entrada` o `Merma` (`CU-06`), y consulta `saldo_disponible` vía `fetch()` al seleccionar un material.
  - `filtros.js`: Filtrado en tiempo real sobre filas de tablas HTML por texto o estado.
  - `modales.js`: Confirmación antes de registrar mermas, despachos o restauraciones/respaldos.