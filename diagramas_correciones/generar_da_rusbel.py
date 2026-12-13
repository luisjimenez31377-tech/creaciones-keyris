import matplotlib.pyplot as plt
import matplotlib.patches as patches

NAVY = "#1e293b"
TEXT = "#0f172a"
LIGHT_BG = "#f1f5f9"
LANE_HDR = "#e2e8f0"
WHITE = "#ffffff"


def create_canvas(
    title,
    subtitle,
    tag,
    actor_name,
    mid_lane="Interfaz del Sistema",
    right_lane="Base de Datos (MariaDB)",
):
    fig, ax = plt.subplots(figsize=(16, 9), dpi=300)
    fig.patch.set_facecolor(WHITE)
    ax.set_facecolor(WHITE)
    ax.set_xlim(0, 100)
    ax.set_ylim(0, 100)
    ax.axis("off")

    # Título y subtítulo
    ax.text(
        50,
        96.5,
        title,
        ha="center",
        va="center",
        fontsize=13.5,
        fontweight="bold",
        color=TEXT,
    )
    ax.text(
        50, 93.3, subtitle, ha="center", va="center", fontsize=10.2, color="#334155"
    )

    # Marco exterior UML 2.5
    frame = patches.Rectangle(
        (3, 6.8), 94, 83.7, linewidth=1.6, edgecolor=NAVY, facecolor="none", zorder=2
    )
    ax.add_patch(frame)

    # Pestaña superior izquierda (act DA-XX)
    tab = patches.Polygon(
        [(3, 90.5), (15.5, 90.5), (15.5, 87.8), (14.2, 86.5), (3, 86.5)],
        closed=True,
        linewidth=1.6,
        edgecolor=NAVY,
        facecolor=LIGHT_BG,
        zorder=4,
    )
    ax.add_patch(tab)
    ax.text(
        9.0,
        88.5,
        tag,
        ha="center",
        va="center",
        fontsize=9.5,
        fontweight="bold",
        color=TEXT,
        zorder=5,
    )

    # Carriles (Swimlanes)
    lanes = [
        (3, 34, actor_name),
        (34, 67, mid_lane),
        (67, 97, right_lane),
    ]
    for x0, x1, label in lanes:
        hdr = patches.Rectangle(
            (x0, 81.5),
            x1 - x0,
            5.0,
            linewidth=1.3,
            edgecolor=NAVY,
            facecolor=LANE_HDR,
            zorder=3,
        )
        ax.add_patch(hdr)
        body = patches.Rectangle(
            (x0, 6.8),
            x1 - x0,
            74.7,
            linewidth=1.1,
            edgecolor=NAVY,
            facecolor="none",
            zorder=1,
        )
        ax.add_patch(body)
        cx = (x0 + x1) / 2
        if x0 == 3:
            cx += 3.5  # despejar pestaña act DA-XX
        ax.text(
            cx,
            84.0,
            label,
            ha="center",
            va="center",
            fontsize=9.3,
            fontweight="bold",
            color=TEXT,
            zorder=4,
        )

    # Pie institucional
    ax.text(
        50,
        3.4,
        "Creaciones Keyris C.A. (Morón, Estado Carabobo) Fuente: Jiménez, Bracho y Medina (2026)",
        ha="center",
        va="center",
        fontsize=9.5,
        color="#334155",
    )
    return fig, ax


def start_node(ax, x, y):
    c = patches.Circle((x, y), 1.15, facecolor=NAVY, edgecolor=NAVY, zorder=5)
    ax.add_patch(c)


def end_node(ax, x, y):
    outer = patches.Circle(
        (x, y), 1.45, facecolor=WHITE, edgecolor=NAVY, linewidth=1.5, zorder=5
    )
    inner = patches.Circle((x, y), 0.9, facecolor=NAVY, edgecolor=NAVY, zorder=6)
    ax.add_patch(outer)
    ax.add_patch(inner)


def action(ax, x, y, text, w=25.0, h=6.4, fill=WHITE):
    box = patches.FancyBboxPatch(
        (x - w / 2, y - h / 2),
        w,
        h,
        boxstyle="round,pad=0.2,rounding_size=1.1",
        linewidth=1.35,
        edgecolor=NAVY,
        facecolor=fill,
        zorder=4,
    )
    ax.add_patch(box)
    ax.text(x, y, text, ha="center", va="center", fontsize=7.9, color=TEXT, zorder=5)


def decision(ax, x, y, text, w=17.5, h=8.2):
    pts = [(x, y + h / 2), (x + w / 2, y), (x, y - h / 2), (x - w / 2, y)]
    poly = patches.Polygon(
        pts, closed=True, linewidth=1.35, edgecolor=NAVY, facecolor=LIGHT_BG, zorder=4
    )
    ax.add_patch(poly)
    ax.text(
        x,
        y,
        text,
        ha="center",
        va="center",
        fontsize=7.5,
        fontweight="bold",
        color=TEXT,
        zorder=5,
    )


def arrow(ax, x1, y1, x2, y2, label="", lx=None, ly=None):
    ax.annotate(
        "",
        xy=(x2, y2),
        xytext=(x1, y1),
        arrowprops=dict(arrowstyle="-|>", color=NAVY, lw=1.25, mutation_scale=11),
        zorder=4,
    )
    if label:
        tx = lx if lx is not None else (x1 + x2) / 2
        ty = ly if ly is not None else (y1 + y2) / 2 + 1.1
        ax.text(
            tx,
            ty,
            label,
            ha="center",
            va="center",
            fontsize=7.6,
            fontweight="bold",
            color=TEXT,
            bbox=dict(
                boxstyle="square,pad=0.12",
                facecolor=WHITE,
                edgecolor="none",
                alpha=0.92,
            ),
            zorder=6,
        )


def ortho(ax, points, label="", lx=None, ly=None):
    xs = [p[0] for p in points]
    ys = [p[1] for p in points]
    ax.plot(xs[:-1], ys[:-1], color=NAVY, lw=1.25, zorder=3)
    ax.annotate(
        "",
        xy=points[-1],
        xytext=points[-2],
        arrowprops=dict(arrowstyle="-|>", color=NAVY, lw=1.25, mutation_scale=11),
        zorder=4,
    )
    if label:
        ax.text(
            lx,
            ly,
            label,
            ha="center",
            va="center",
            fontsize=7.6,
            fontweight="bold",
            color=TEXT,
            bbox=dict(
                boxstyle="square,pad=0.12",
                facecolor=WHITE,
                edgecolor="none",
                alpha=0.92,
            ),
            zorder=6,
        )


def build_standard_crud(
    filename, title, tag, actor, act_in, val_txt, q_check, dup_err, q_save, act_out
):
    fig, ax = create_canvas(
        title,
        "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
        tag,
        actor,
    )
    start_node(ax, 18.5, 76.5)
    action(ax, 18.5, 67.5, act_in, w=24.5, h=6.8)
    arrow(ax, 18.5, 75.3, 18.5, 71.1)

    action(ax, 50.5, 67.5, val_txt, w=26.5, h=6.8)
    arrow(ax, 30.95, 67.5, 37.05, 67.5)

    decision(ax, 50.5, 55.0, "¿Datos válidos?", w=16.5, h=7.8)
    arrow(ax, 50.5, 63.9, 50.5, 59.0)

    action(ax, 18.5, 55.0, "Mostrar alerta de\nvalidación en formulario", w=23.0, h=6.0)
    arrow(ax, 42.1, 55.0, 30.2, 55.0, "[No]", 36.2, 56.4)
    ortho(ax, [(18.5, 51.8), (18.5, 13.0), (17.0, 13.0)])
    end_node(ax, 18.5, 13.0)

    action(ax, 82.0, 55.0, q_check, w=24.5, h=6.8)
    arrow(ax, 58.9, 55.0, 69.55, 55.0, "[Sí]", 63.8, 56.4)

    decision(ax, 82.0, 41.5, "¿Registro único\nsin duplicado?", w=17.5, h=8.4)
    arrow(ax, 82.0, 51.4, 82.0, 45.8)

    action(ax, 50.5, 41.5, dup_err, w=25.0, h=6.2)
    arrow(ax, 73.1, 41.5, 63.2, 41.5, "[No]", 68.2, 42.9)
    ortho(ax, [(37.8, 41.5), (18.5, 41.5), (18.5, 14.6)])

    action(ax, 82.0, 27.5, q_save, w=24.5, h=6.8)
    arrow(ax, 82.0, 37.2, 82.0, 31.1, "[Sí]", 84.3, 34.4)

    action(ax, 50.5, 27.5, act_out, w=25.5, h=6.4)
    arrow(ax, 69.55, 27.5, 63.45, 27.5)

    action(
        ax, 18.5, 27.5, "Visualizar confirmación\ny listado actualizado", w=23.5, h=6.2
    )
    arrow(ax, 37.55, 27.5, 30.45, 27.5)
    arrow(ax, 18.5, 24.2, 18.5, 14.6)

    fig.savefig(filename, dpi=300, bbox_inches="tight", pad_inches=0.1)
    plt.close(fig)


# DA-01 a DA-04 (CRUD Maestros — Administrador)
build_standard_crud(
    "DA-01_Gestionar_usuarios_y_roles.png",
    "DA-01: Gestionar usuarios y roles (CU-01)",
    "act DA-01",
    "Administrador",
    "Ingresar/editar datos de usuario\n(nombre_completo, cedula,\nusuario_login, id_rol, estado)",
    "Validar campos obligatorios,\nformato de cédula y hash\nde contraseña (contrasena_hash)",
    "Consultar unicidad en BD\n(SELECT usuarios, roles\npor cedula y usuario_login)",
    "Notificar error: cédula o\nusuario_login ya registrado",
    "Guardar registro en BD\n(INSERT / UPDATE usuarios\nvinculado a roles)",
    "Confirmar operación y\nactualizar gestión de accesos",
)

build_standard_crud(
    "DA-02_Gestionar_materiales_y_ubicacion_fisica.png",
    "DA-02: Gestionar materiales y ubicación física (CU-02)",
    "act DA-02",
    "Administrador",
    "Ingresar/editar material y estante\n(codigo_material, nombre,\nunidad_medida, stock_minimo, id_ubicacion)",
    "Validar campos obligatorios,\nstock_minimo >= 0 y código\nde ubicación física",
    "Verificar unicidad en BD\n(SELECT materiales, ubicaciones\npor codigo_material)",
    "Notificar error: código de\nmaterial o ubicación duplicado",
    "Guardar ficha técnica en BD\n(INSERT / UPDATE materiales\ny ubicaciones sin stock_actual)",
    "Confirmar registro de material\ny ubicación asignada",
)

build_standard_crud(
    "DA-03_Gestionar_catalogo_de_herramientas.png",
    "DA-03: Gestionar catálogo de herramientas (CU-03)",
    "act DA-03",
    "Administrador",
    "Ingresar/editar herramienta\n(codigo_herramienta, nombre,\nid_ubicacion, estado_fisico)",
    "Validar datos obligatorios,\nubicacion física y estado\n('Operativa','Mantenimiento','Dañada')",
    "Verificar unicidad en BD\n(SELECT herramientas por\ncodigo_herramienta)",
    "Notificar error: código de\nherramienta ya existente",
    "Guardar en catálogo BD\n(INSERT / UPDATE herramientas\ncon disponibilidad inicial)",
    "Confirmar actualización del\ncatálogo de herramientas",
)

build_standard_crud(
    "DA-04_Gestionar_proveedores.png",
    "DA-04: Gestionar proveedores (CU-04)",
    "act DA-04",
    "Administrador",
    "Ingresar/editar proveedor\n(rif, razon_social, telefono,\ncorreo, direccion)",
    "Validar formato de RIF,\nrazón social, teléfono\ny dirección obligatoria",
    "Verificar unicidad en BD\n(SELECT proveedores por rif)",
    "Notificar error: RIF de\nproveedor ya registrado",
    "Guardar datos del proveedor\n(INSERT / UPDATE proveedores)",
    "Confirmar registro y\nactualizar directorio",
)

# DA-05: Consultar existencias y ubicación en depósito (3FN pura)
fig, ax = create_canvas(
    "DA-05: Consultar existencias y ubicación en depósito (CU-05)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "act DA-05",
    "Administrador o Almacenista",
)
start_node(ax, 18.5, 76.5)
action(
    ax,
    18.5,
    67.5,
    "Ingresar criterio de búsqueda\n(código, nombre o estante)",
    w=24.0,
    h=6.4,
)
arrow(ax, 18.5, 75.3, 18.5, 70.9)

action(
    ax,
    50.5,
    67.5,
    "Sanitizar filtro de búsqueda\ny preparar consulta relacional",
    w=25.5,
    h=6.4,
)
arrow(ax, 30.7, 67.5, 37.55, 67.5)

action(
    ax,
    82.0,
    67.5,
    "Consultar y calcular saldo\n(SELECT materiales, ubicaciones\ny SUM en movimientos_inventario)",
    w=25.5,
    h=7.0,
)
arrow(ax, 63.45, 67.5, 69.05, 67.5)

decision(ax, 82.0, 52.5, "¿Existen\ncoincidencias?", w=16.5, h=8.0)
arrow(ax, 82.0, 63.8, 82.0, 56.6)

action(ax, 50.5, 52.5, "Preparar mensaje:\nsin materiales coincidentes", w=24.5, h=6.0)
arrow(ax, 73.6, 52.5, 62.95, 52.5, "[No]", 68.3, 53.9)

action(
    ax,
    50.5,
    36.0,
    "Formatear tabla con ubicación,\nstock_minimo y saldo_disponible",
    w=25.5,
    h=6.6,
)
arrow(ax, 82.0, 48.3, 50.5, 39.5, "[Sí]", 69.0, 44.8)

action(
    ax,
    18.5,
    36.0,
    "Visualizar existencias reales,\nestante y estado de stock",
    w=24.0,
    h=6.4,
)
arrow(ax, 37.55, 36.0, 30.7, 36.0)
ortho(ax, [(38.0, 52.5), (18.5, 52.5), (18.5, 39.4)])

arrow(ax, 18.5, 32.6, 18.5, 16.0)
end_node(ax, 18.5, 14.5)
fig.savefig(
    "DA-05_Consultar_existencias_y_ubicacion_en_deposito.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

# DA-06: Registrar entradas y mermas de materiales (3FN pura)
fig, ax = create_canvas(
    "DA-06: Registrar entradas y mermas de materiales (CU-06)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "act DA-06",
    "Administrador o Almacenista",
)
start_node(ax, 18.5, 77.0)
action(
    ax,
    18.5,
    68.5,
    "Ingresar movimiento\n(tipo_movimiento, id_material,\nid_proveedor, cantidad, motivo)",
    w=24.5,
    h=6.8,
)
arrow(ax, 18.5, 75.8, 18.5, 72.1)

action(
    ax,
    50.5,
    68.5,
    "Validar campos, cantidad > 0\ny proveedor (Entrada vs Merma)",
    w=25.5,
    h=6.8,
)
arrow(ax, 30.95, 68.5, 37.55, 68.5)

action(
    ax,
    82.0,
    68.5,
    "Calcular saldo disponible\n(SELECT materiales, ubicaciones\ny SUM en movimientos_inventario)",
    w=25.5,
    h=6.8,
)
arrow(ax, 63.45, 68.5, 69.05, 68.5)

decision(ax, 50.5, 53.5, "¿Es Merma con\nsaldo < cantidad?", w=18.5, h=8.4)
ortho(ax, [(82.0, 64.9), (82.0, 53.5), (59.9, 53.5)])

action(
    ax,
    18.5,
    53.5,
    "Mostrar error: saldo disponible\ninsuficiente para merma",
    w=24.0,
    h=6.2,
)
arrow(ax, 41.1, 53.5, 30.7, 53.5, "[Sí]", 36.0, 54.9)
ortho(ax, [(18.5, 50.2), (18.5, 13.5), (17.0, 13.5)])
end_node(ax, 18.5, 13.5)

action(
    ax,
    82.0,
    36.0,
    "Registrar movimiento en BD\n(INSERT movimientos_inventario\nsin modificar tabla materiales)",
    w=25.5,
    h=6.8,
)
ortho(ax, [(50.5, 49.1), (50.5, 36.0), (69.05, 36.0)], "[No]", 52.5, 43.0)

action(
    ax,
    50.5,
    22.5,
    "Calcular nuevo saldo_disponible\ny preparar comprobante",
    w=25.5,
    h=6.2,
)
ortho(ax, [(82.0, 32.4), (82.0, 22.5), (63.45, 22.5)])

action(ax, 18.5, 22.5, "Visualizar confirmación:\nmovimiento registrado", w=23.5, h=6.0)
arrow(ax, 37.55, 22.5, 30.45, 22.5)
arrow(ax, 18.5, 19.3, 18.5, 15.1)
fig.savefig(
    "DA-06_Registrar_entradas_y_mermas_de_materiales.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

# DA-07: Registrar despacho de materiales al taller (3FN pura)
fig, ax = create_canvas(
    "DA-07: Registrar despacho de materiales al taller (CU-07)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "act DA-07",
    "Administrador o Almacenista",
)
start_node(ax, 18.5, 77.0)
action(
    ax,
    18.5,
    68.5,
    "Ingresar solicitud de despacho\n(id_material, cantidad,\nmotivo_observacion, fecha_hora)",
    w=24.5,
    h=6.8,
)
arrow(ax, 18.5, 75.8, 18.5, 72.1)

action(
    ax,
    50.5,
    68.5,
    "Validar campos obligatorios\ny cantidad solicitada > 0",
    w=25.5,
    h=6.8,
)
arrow(ax, 30.95, 68.5, 37.55, 68.5)

action(
    ax,
    82.0,
    68.5,
    "Calcular saldo disponible\n(SELECT materiales, ubicaciones\ny SUM en movimientos_inventario)",
    w=25.5,
    h=6.8,
)
arrow(ax, 63.45, 68.5, 69.05, 68.5)

decision(ax, 50.5, 53.5, "¿saldo_disponible\n>= cantidad?", w=18.5, h=8.4)
ortho(ax, [(82.0, 64.9), (82.0, 53.5), (59.9, 53.5)])

action(
    ax,
    18.5,
    53.5,
    "Mostrar error: existencia\ninsuficiente para despacho",
    w=24.0,
    h=6.2,
)
arrow(ax, 41.1, 53.5, 30.7, 53.5, "[No]", 36.0, 54.9)
ortho(ax, [(18.5, 50.2), (18.5, 13.5), (17.0, 13.5)])
end_node(ax, 18.5, 13.5)

action(
    ax,
    82.0,
    36.0,
    "Registrar despacho en BD\n(INSERT movimientos_inventario\ntipo 'Despacho', id_proveedor NULL)",
    w=25.5,
    h=6.8,
)
ortho(ax, [(50.5, 49.1), (50.5, 36.0), (69.05, 36.0)], "[Sí]", 52.5, 43.0)

action(
    ax, 50.5, 22.5, "Retornar id_movimiento y\nnuevo saldo_disponible", w=25.5, h=6.2
)
ortho(ax, [(82.0, 32.4), (82.0, 22.5), (63.45, 22.5)])

action(
    ax,
    18.5,
    22.5,
    "Visualizar confirmación:\ndespacho al taller registrado",
    w=23.5,
    h=6.0,
)
arrow(ax, 37.55, 22.5, 30.45, 22.5)
arrow(ax, 18.5, 19.3, 18.5, 15.1)
fig.savefig(
    "DA-07_Registrar_despacho_de_materiales_al_taller.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

# DA-08: Registrar asignación y devolución de herramientas
fig, ax = create_canvas(
    "DA-08: Registrar asignación y devolución de herramientas (CU-08)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "act DA-08",
    "Administrador o Almacenista",
)
start_node(ax, 18.5, 77.0)
action(
    ax,
    18.5,
    68.5,
    "Seleccionar operación\n(Asignar o Devolver herramienta)",
    w=24.5,
    h=6.4,
)
arrow(ax, 18.5, 75.8, 18.5, 71.9)

decision(ax, 50.5, 68.5, "¿Tipo de\noperación?", w=16.5, h=8.0)
arrow(ax, 30.95, 68.5, 42.1, 68.5)

action(
    ax,
    82.0,
    73.5,
    "Verificar disponibilidad == 'Disponible'\ny registrar en asignaciones_herramientas\n(UPDATE disponibilidad = 'Asignada')",
    w=26.5,
    h=7.2,
)
ortho(ax, [(50.5, 72.6), (50.5, 73.5), (68.55, 73.5)], "[Asignación]", 59.5, 75.0)

action(
    ax,
    82.0,
    56.5,
    "Registrar fecha_devolucion y\nestado_devolucion en asignaciones\n(UPDATE herramientas estado/disponib.)",
    w=26.5,
    h=7.2,
)
ortho(ax, [(50.5, 64.4), (50.5, 56.5), (68.55, 56.5)], "[Devolución]", 59.5, 58.0)

action(
    ax, 50.5, 37.0, "Consolidar resultado de\nasignación / devolución", w=25.0, h=6.2
)
ortho(ax, [(95.4, 73.5), (96.0, 73.5), (96.0, 37.0), (63.2, 37.0)])
ortho(ax, [(82.0, 52.7), (82.0, 37.0), (63.2, 37.0)])

action(
    ax,
    18.5,
    37.0,
    "Visualizar comprobante y\nestado actualizado de herramienta",
    w=24.0,
    h=6.4,
)
arrow(ax, 37.8, 37.0, 30.7, 37.0)
arrow(ax, 18.5, 33.6, 18.5, 16.0)
end_node(ax, 18.5, 14.5)
fig.savefig(
    "DA-08_Registrar_asignacion_y_devolucion_de_herramientas.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

# DA-09: Consultar alertas de stock mínimo (3FN pura)
fig, ax = create_canvas(
    "DA-09: Consultar alertas de stock mínimo (CU-09)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "act DA-09",
    "Administrador o Almacenista",
)
start_node(ax, 18.5, 76.5)
action(ax, 18.5, 67.5, "Acceder al módulo de\nalertas de stock mínimo", w=24.0, h=6.4)
arrow(ax, 18.5, 75.3, 18.5, 70.9)

action(
    ax,
    50.5,
    67.5,
    "Solicitar evaluación de\numbrales críticos de almacén",
    w=25.5,
    h=6.4,
)
arrow(ax, 30.7, 67.5, 37.55, 67.5)

action(
    ax,
    82.0,
    67.5,
    "Calcular saldos y comparar\n(SELECT materiales, ubicaciones\ny SUM(movimientos) <= stock_minimo)",
    w=26.0,
    h=7.0,
)
arrow(ax, 63.45, 67.5, 68.8, 67.5)

decision(ax, 82.0, 52.0, "¿Existen materiales\ncríticos?", w=17.5, h=8.2)
arrow(ax, 82.0, 63.8, 82.0, 56.2)

action(
    ax, 50.5, 52.0, "Generar aviso: sin alertas\nactivas (stock normal)", w=24.5, h=6.0
)
arrow(ax, 73.1, 52.0, 62.95, 52.0, "[No]", 68.0, 53.4)

action(
    ax,
    50.5,
    35.5,
    "Calcular déficit y ordenar\n(saldo_disponible vs stock_minimo)",
    w=25.5,
    h=6.4,
)
arrow(ax, 82.0, 47.7, 50.5, 38.9, "[Sí]", 69.0, 44.3)

action(
    ax,
    18.5,
    35.5,
    "Visualizar listado crítico,\nestante y déficit a reponer",
    w=24.0,
    h=6.4,
)
arrow(ax, 37.55, 35.5, 30.7, 35.5)
ortho(ax, [(38.0, 52.0), (18.5, 52.0), (18.5, 38.9)])

arrow(ax, 18.5, 32.1, 18.5, 16.0)
end_node(ax, 18.5, 14.5)
fig.savefig(
    "DA-09_Consultar_alertas_de_stock_minimo.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

# DA-10: Generar reportes de inventario y movimientos
fig, ax = create_canvas(
    "DA-10: Generar reportes de inventario y movimientos (CU-10)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "act DA-10",
    "Administrador o Almacenista",
)
start_node(ax, 18.5, 76.5)
action(
    ax,
    18.5,
    67.5,
    "Seleccionar tipo de reporte\n(Inventario, Movimientos,\nHerramientas) y rango de fechas",
    w=24.5,
    h=6.8,
)
arrow(ax, 18.5, 75.3, 18.5, 71.1)

action(
    ax, 50.5, 67.5, "Validar parámetros y\nrango de fechas solicitado", w=25.5, h=6.4
)
arrow(ax, 30.95, 67.5, 37.55, 67.5)

action(
    ax,
    82.0,
    67.5,
    "Ejecutar consulta consolidada\n(SELECT con agregación SUM\nen movimientos_inventario)",
    w=25.5,
    h=6.8,
)
arrow(ax, 63.45, 67.5, 69.05, 67.5)

decision(ax, 82.0, 52.0, "¿Existen datos\nen el rango?", w=16.5, h=8.0)
arrow(ax, 82.0, 63.9, 82.0, 56.1)

action(
    ax,
    50.5,
    52.0,
    "Notificar ausencia de registros\npara los filtros aplicados",
    w=24.5,
    h=6.0,
)
arrow(ax, 73.6, 52.0, 62.95, 52.0, "[No]", 68.3, 53.4)

action(
    ax,
    50.5,
    35.5,
    "Maquetar documento PDF\ncon encabezado institucional",
    w=25.5,
    h=6.4,
)
arrow(ax, 82.0, 47.8, 50.5, 38.9, "[Sí]", 69.0, 44.3)

action(ax, 18.5, 35.5, "Descargar / visualizar\nreporte PDF generado", w=24.0, h=6.2)
arrow(ax, 37.55, 35.5, 30.7, 35.5)
ortho(ax, [(38.0, 52.0), (18.5, 52.0), (18.5, 38.8)])

arrow(ax, 18.5, 32.2, 18.5, 16.0)
end_node(ax, 18.5, 14.5)
fig.savefig(
    "DA-10_Generar_reportes_de_inventario_y_movimientos.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

# DA-11: Gestionar respaldos manuales de base de datos
fig, ax = create_canvas(
    "DA-11: Gestionar respaldos de base de datos (CU-11)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "act DA-11",
    "Administrador",
)
start_node(ax, 18.5, 76.5)
action(
    ax,
    18.5,
    67.5,
    "Solicitar respaldo manual\n.SQL o consultar historial",
    w=24.0,
    h=6.4,
)
arrow(ax, 18.5, 75.3, 18.5, 70.9)

action(
    ax,
    50.5,
    67.5,
    "Verificar permisos de Admin\ny ejecutar volcado mysqldump",
    w=25.5,
    h=6.4,
)
arrow(ax, 30.7, 67.5, 37.55, 67.5)

decision(ax, 50.5, 53.0, "¿Volcado .SQL\nexitoso?", w=16.5, h=8.0)
arrow(ax, 50.5, 64.1, 50.5, 57.1)

action(
    ax,
    82.0,
    53.0,
    "Registrar auditoría en BD\n(INSERT respaldos_bd tipo\n'Manual', estado 'Fallido')",
    w=25.5,
    h=6.8,
)
arrow(ax, 58.9, 53.0, 69.05, 53.0, "[No]", 63.8, 54.4)

action(
    ax,
    82.0,
    35.5,
    "Registrar auditoría en BD\n(INSERT respaldos_bd tipo\n'Manual', estado 'Exitoso')",
    w=25.5,
    h=6.8,
)
ortho(ax, [(50.5, 48.8), (50.5, 35.5), (69.05, 35.5)], "[Sí]", 52.5, 42.5)

action(
    ax,
    50.5,
    22.0,
    "Actualizar tabla de auditoría\ny habilitar descarga .SQL",
    w=25.5,
    h=6.2,
)
ortho(ax, [(82.0, 31.9), (82.0, 22.0), (63.45, 22.0)])
ortho(ax, [(94.9, 53.0), (95.8, 53.0), (95.8, 22.0), (63.45, 22.0)])

action(
    ax,
    18.5,
    22.0,
    "Visualizar estado del respaldo\ny descargar archivo .SQL",
    w=24.0,
    h=6.2,
)
arrow(ax, 37.55, 22.0, 30.7, 22.0)
arrow(ax, 18.5, 18.7, 18.5, 13.5)
end_node(ax, 18.5, 12.0)
fig.savefig(
    "DA-11_Gestionar_respaldos_de_base_de_datos.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

# DA-12: Ejecutar respaldo automático de base de datos (CRON / SGBD)
fig, ax = create_canvas(
    "DA-12: Ejecutar respaldo automático de base de datos (CU-12)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "act DA-12",
    "Temporizador / Cron SO",
    "Script de Respaldo Automático",
    "Base de Datos (MariaDB)",
)
start_node(ax, 18.5, 76.5)
action(
    ax,
    18.5,
    67.5,
    "Disparar tarea programada\nsegún horario configurado",
    w=24.0,
    h=6.4,
)
arrow(ax, 18.5, 75.3, 18.5, 70.9)

action(
    ax,
    50.5,
    67.5,
    "Generar nombre con marca de\ntiempo y ejecutar mysqldump",
    w=25.5,
    h=6.4,
)
arrow(ax, 30.7, 67.5, 37.55, 67.5)

decision(ax, 50.5, 53.0, "¿Archivo .SQL\ngenerado OK?", w=16.5, h=8.0)
arrow(ax, 50.5, 64.1, 50.5, 57.1)

action(
    ax,
    82.0,
    53.0,
    "Registrar fallo en auditoría\n(INSERT respaldos_bd:\ntipo 'Automático', id_usuario NULL)",
    w=26.0,
    h=6.8,
)
arrow(ax, 58.9, 53.0, 68.8, 53.0, "[No]", 63.8, 54.4)

action(
    ax,
    82.0,
    35.5,
    "Registrar éxito en auditoría\n(INSERT respaldos_bd:\ntipo 'Automático', id_usuario NULL)",
    w=26.0,
    h=6.8,
)
ortho(ax, [(50.5, 48.8), (50.5, 35.5), (68.8, 35.5)], "[Sí]", 52.5, 42.5)

action(
    ax,
    50.5,
    22.0,
    "Almacenar archivo en ruta segura\ny cerrar proceso programado",
    w=25.5,
    h=6.2,
)
ortho(ax, [(82.0, 31.9), (82.0, 22.0), (63.45, 22.0)])
ortho(ax, [(95.2, 53.0), (96.0, 53.0), (96.0, 22.0), (63.45, 22.0)])

arrow(ax, 50.5, 18.7, 50.5, 13.5)
end_node(ax, 50.5, 12.0)
fig.savefig(
    "DA-12_Ejecutar_respaldo_automatico_de_base_de_datos.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

print(
    "Listo: Los 12 Diagramas de Actividad (DA-01 a DA-12) fueron generados a 300 DPI en 3FN pura."
)
