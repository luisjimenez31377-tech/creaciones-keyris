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

    frame = patches.Rectangle(
        (3, 6.8), 94, 83.7, linewidth=1.6, edgecolor=NAVY, facecolor="none", zorder=2
    )
    ax.add_patch(frame)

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
            cx += 3.5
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


def ortho(ax, points, label="", lx=None, ly=None, with_arrow=True):
    xs = [p[0] for p in points]
    ys = [p[1] for p in points]
    if with_arrow:
        ax.plot(xs[:-1], ys[:-1], color=NAVY, lw=1.25, zorder=3)
        ax.annotate(
            "",
            xy=points[-1],
            xytext=points[-2],
            arrowprops=dict(arrowstyle="-|>", color=NAVY, lw=1.25, mutation_scale=11),
            zorder=4,
        )
    else:
        ax.plot(xs, ys, color=NAVY, lw=1.25, zorder=3)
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

    # Error de validación -> rodea por canal izquierdo x=4.8 sin tocar Visualizar confirmación
    action(ax, 18.5, 55.0, "Mostrar alerta de\nvalidación en formulario", w=22.5, h=6.0)
    arrow(ax, 42.1, 55.0, 30.0, 55.0, "[No]", 36.2, 56.4)
    ortho(
        ax,
        [(18.5, 51.8), (18.5, 48.2), (4.8, 48.2), (4.8, 13.0), (16.9, 13.0)],
        with_arrow=True,
    )
    end_node(ax, 18.5, 13.0)

    action(ax, 82.0, 55.0, q_check, w=24.5, h=6.8)
    arrow(ax, 58.9, 55.0, 69.55, 55.0, "[Sí]", 63.8, 56.4)

    decision(ax, 82.0, 41.5, "¿Registro único\nsin duplicado?", w=17.5, h=8.4)
    arrow(ax, 82.0, 51.4, 82.0, 45.8)

    # Error de duplicado -> se une limpiamente al canal izquierdo x=4.8
    action(ax, 50.5, 41.5, dup_err, w=25.0, h=6.2)
    arrow(ax, 73.1, 41.5, 63.2, 41.5, "[No]", 68.2, 42.9)
    ortho(ax, [(37.8, 41.5), (4.8, 41.5)], with_arrow=False)

    action(ax, 82.0, 27.5, q_save, w=24.5, h=6.8)
    arrow(ax, 82.0, 37.2, 82.0, 31.1, "[Sí]", 84.3, 34.4)

    action(ax, 50.5, 27.5, act_out, w=25.5, h=6.4)
    arrow(ax, 69.55, 27.5, 63.45, 27.5)

    action(
        ax, 18.5, 27.5, "Visualizar confirmación\ny listado actualizado", w=23.0, h=6.2
    )
    arrow(ax, 37.55, 27.5, 30.2, 27.5)
    arrow(ax, 18.5, 24.2, 18.5, 14.6)

    fig.savefig(filename, dpi=300, bbox_inches="tight", pad_inches=0.1)
    plt.close(fig)


# DA-01 a DA-04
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
    "Validar datos obligatorios,\nubicacion física y estado\n('Operativa','En mantenimiento','Dañada')",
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
    w=24.0,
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
arrow(ax, 30.7, 68.5, 37.55, 68.5)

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

# Error de saldo insuficiente -> rodea por canal izquierdo x=4.8 sin tocar Visualizar confirmación
action(
    ax,
    18.5,
    53.5,
    "Mostrar error: saldo disponible\ninsuficiente para merma",
    w=23.0,
    h=6.2,
)
arrow(ax, 41.1, 53.5, 30.2, 53.5, "[Sí]", 36.0, 54.9)
ortho(
    ax,
    [(18.5, 50.2), (18.5, 46.5), (4.8, 46.5), (4.8, 13.5), (16.9, 13.5)],
    with_arrow=True,
)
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

action(ax, 18.5, 22.5, "Visualizar confirmación:\nmovimiento registrado", w=23.0, h=6.0)
arrow(ax, 37.55, 22.5, 30.2, 22.5)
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
    w=24.0,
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
arrow(ax, 30.7, 68.5, 37.55, 68.5)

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

# Error de existencia insuficiente -> rodea por canal izquierdo x=4.8 sin tocar Visualizar confirmación
action(
    ax,
    18.5,
    53.5,
    "Mostrar error: existencia\ninsuficiente para despacho",
    w=23.0,
    h=6.2,
)
arrow(ax, 41.1, 53.5, 30.2, 53.5, "[No]", 36.0, 54.9)
ortho(
    ax,
    [(18.5, 50.2), (18.5, 46.5), (4.8, 46.5), (4.8, 13.5), (16.9, 13.5)],
    with_arrow=True,
)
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
    w=23.0,
    h=6.0,
)
arrow(ax, 37.55, 22.5, 30.2, 22.5)
arrow(ax, 18.5, 19.3, 18.5, 15.1)
fig.savefig(
    "DA-07_Registrar_despacho_de_materiales_al_taller.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

print(
    "Listo: DA-01, DA-02, DA-03, DA-04, DA-06 y DA-07 corregidos sin cruces visuales."
)
