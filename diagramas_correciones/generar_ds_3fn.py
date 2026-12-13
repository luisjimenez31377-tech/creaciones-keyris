import matplotlib.pyplot as plt
import matplotlib.patches as patches

NAVY = "#1e293b"
TEXT = "#0f172a"
LIGHT_BG = "#f1f5f9"
ACT_FILL = "#e2e8f0"
WHITE = "#ffffff"


def draw_base(title, subtitle, tag):
    fig, ax = plt.subplots(figsize=(16, 9), dpi=300)
    fig.patch.set_facecolor(WHITE)
    ax.set_facecolor(WHITE)
    ax.set_xlim(0, 100)
    ax.set_ylim(0, 100)
    ax.axis("off")

    # Título y subtítulo institucional
    ax.text(
        50,
        96.5,
        title,
        ha="center",
        va="center",
        fontsize=14,
        fontweight="bold",
        color=TEXT,
    )
    ax.text(
        50, 93.2, subtitle, ha="center", va="center", fontsize=10.5, color="#334155"
    )

    # Marco exterior UML 2.5
    frame = patches.Rectangle(
        (3, 6.8), 94, 83.7, linewidth=1.6, edgecolor=NAVY, facecolor="none"
    )
    ax.add_patch(frame)

    # Pestaña superior izquierda (sd DS-XX)
    tab = patches.Polygon(
        [(3, 90.5), (15.5, 90.5), (15.5, 87.8), (14.2, 86.5), (3, 86.5)],
        closed=True,
        linewidth=1.6,
        edgecolor=NAVY,
        facecolor=LIGHT_BG,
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


def draw_lifelines(ax, x_actor=17, x_ui=52, x_bd=85, y_bottom=10.5):
    # Muñeco Actor
    head = patches.Circle(
        (x_actor, 84.3), 1.1, linewidth=1.5, edgecolor=NAVY, facecolor=WHITE, zorder=4
    )
    ax.add_patch(head)
    ax.plot([x_actor, x_actor], [81.4, 83.2], color=NAVY, lw=1.5, zorder=4)
    ax.plot([x_actor - 1.5, x_actor + 1.5], [82.5, 82.5], color=NAVY, lw=1.5, zorder=4)
    ax.plot([x_actor, x_actor - 1.2], [81.4, 80.3], color=NAVY, lw=1.5, zorder=4)
    ax.plot([x_actor, x_actor + 1.2], [81.4, 80.3], color=NAVY, lw=1.5, zorder=4)

    # Caja redondeada del Actor
    actor_box = patches.FancyBboxPatch(
        (x_actor - 9.5, 75.5),
        19,
        4.3,
        boxstyle="round,pad=0.2,rounding_size=0.8",
        linewidth=1.5,
        edgecolor=NAVY,
        facecolor=WHITE,
        zorder=4,
    )
    ax.add_patch(actor_box)
    ax.text(
        x_actor,
        77.65,
        "Administrador o Almacenista",
        ha="center",
        va="center",
        fontsize=9,
        fontweight="bold",
        color=TEXT,
        zorder=5,
    )

    # Cajas Interfaz y BD
    for x, stereo, name in [
        (x_ui, "«interfaz»", "Interfaz"),
        (x_bd, "«base de datos»", "BD (Base de Datos)"),
    ]:
        box = patches.FancyBboxPatch(
            (x - 10, 75.5),
            20,
            7.8,
            boxstyle="round,pad=0.2,rounding_size=0.8",
            linewidth=1.5,
            edgecolor=NAVY,
            facecolor=WHITE,
            zorder=4,
        )
        ax.add_patch(box)
        ax.text(
            x,
            80.7,
            stereo,
            ha="center",
            va="center",
            fontsize=8.5,
            color="#475569",
            zorder=5,
        )
        ax.text(
            x,
            78.0,
            name,
            ha="center",
            va="center",
            fontsize=9.5,
            fontweight="bold",
            color=TEXT,
            zorder=5,
        )

    # Líneas de vida punteadas
    for x in [x_actor, x_ui, x_bd]:
        ax.plot([x, x], [75.5, y_bottom], color=NAVY, lw=1.1, linestyle="--", zorder=1)


def add_activation(ax, x, y_top, y_bot):
    rect = patches.Rectangle(
        (x - 0.65, y_bot),
        1.3,
        y_top - y_bot,
        linewidth=1.2,
        edgecolor=NAVY,
        facecolor=ACT_FILL,
        zorder=3,
    )
    ax.add_patch(rect)


def msg(ax, x1, x2, y, text, dashed=False):
    style = "--" if dashed else "-"
    ax.annotate(
        "",
        xy=(x2, y),
        xytext=(x1, y),
        arrowprops=dict(
            arrowstyle="-|>", color=NAVY, lw=1.3, ls=style, mutation_scale=12
        ),
        zorder=4,
    )
    xm = (x1 + x2) / 2
    ax.text(
        xm,
        y + 0.7,
        text,
        ha="center",
        va="bottom",
        fontsize=8.0,
        color=TEXT,
        bbox=dict(
            boxstyle="square,pad=0.15", facecolor=WHITE, edgecolor="none", alpha=0.94
        ),
        zorder=5,
    )


def self_msg(ax, x, y, text):
    ax.plot(
        [x + 0.65, x + 4.5, x + 4.5, x + 0.65],
        [y, y, y - 2.6, y - 2.6],
        color=NAVY,
        lw=1.2,
        zorder=4,
    )
    ax.annotate(
        "",
        xy=(x + 0.65, y - 2.6),
        xytext=(x + 1.5, y - 2.6),
        arrowprops=dict(arrowstyle="-|>", color=NAVY, lw=1.2, mutation_scale=11),
        zorder=4,
    )
    ax.text(
        x + 5.2,
        y - 1.3,
        text,
        ha="left",
        va="center",
        fontsize=8.0,
        color=TEXT,
        bbox=dict(
            boxstyle="square,pad=0.15", facecolor=WHITE, edgecolor="none", alpha=0.94
        ),
        zorder=5,
    )


def draw_alt(ax, y_top, y_mid, y_bot, guard1, guard2):
    box = patches.Rectangle(
        (6, y_bot),
        88,
        y_top - y_bot,
        linewidth=1.3,
        edgecolor=NAVY,
        facecolor="none",
        zorder=2,
    )
    ax.add_patch(box)
    tab = patches.Polygon(
        [
            (6, y_top),
            (11.5, y_top),
            (11.5, y_top - 2.1),
            (10.5, y_top - 3.0),
            (6, y_top - 3.0),
        ],
        closed=True,
        linewidth=1.3,
        edgecolor=NAVY,
        facecolor=LIGHT_BG,
        zorder=3,
    )
    ax.add_patch(tab)
    ax.text(
        8.7,
        y_top - 1.5,
        "alt",
        ha="center",
        va="center",
        fontsize=8.5,
        fontweight="bold",
        color=TEXT,
        zorder=4,
    )
    ax.plot([6, 94], [y_mid, y_mid], color=NAVY, lw=1.1, linestyle="--", zorder=2)
    ax.text(
        12.5,
        y_top - 1.6,
        guard1,
        ha="left",
        va="center",
        fontsize=8.1,
        fontweight="bold",
        color=TEXT,
        bbox=dict(boxstyle="square,pad=0.15", facecolor=WHITE, edgecolor="none"),
        zorder=5,
    )
    ax.text(
        7.5,
        y_mid - 1.7,
        guard2,
        ha="left",
        va="center",
        fontsize=8.1,
        fontweight="bold",
        color=TEXT,
        bbox=dict(boxstyle="square,pad=0.15", facecolor=WHITE, edgecolor="none"),
        zorder=5,
    )


# --- DS-06 ---
fig, ax = draw_base(
    "DS-06: Registrar entradas y mermas de materiales (CU-06)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "sd DS-06",
)
draw_lifelines(ax)
add_activation(ax, 17, 71, 13.5)
add_activation(ax, 52, 71, 13.5)
add_activation(ax, 85, 57, 49.5)
add_activation(ax, 85, 29, 21.5)

msg(
    ax,
    17.65,
    51.35,
    68.8,
    "1. Ingresar datos de entrada o merma (tipo_movimiento,\nid_material, id_usuario, id_proveedor, cantidad, motivo_observacion, fecha_hora)",
)
self_msg(
    ax,
    52,
    64.0,
    "2. Validar campos, coherencia (proveedor en Entrada / NULL en Merma)\ny cantidad > 0",
)
msg(
    ax,
    52.65,
    84.35,
    56.0,
    "3a. Consultar saldo calculado y ubicación\n(SELECT materiales, ubicaciones y SUM en movimientos_inventario)",
)
msg(
    ax,
    84.35,
    52.65,
    49.5,
    "3b. Retornar saldo disponible calculado y ubicación\n(saldo_disponible, codigo_ubicacion)",
    dashed=True,
)

draw_alt(
    ax,
    45.0,
    34.0,
    12.5,
    "[Merma con saldo insuficiente: tipo_movimiento == 'Merma' y saldo_disponible < cantidad]",
    "[Entrada válida o Merma con saldo suficiente: saldo_disponible >= cantidad]",
)
msg(
    ax,
    51.35,
    17.65,
    37.5,
    "4. Mostrar error: saldo disponible insuficiente (saldo_disponible)",
    dashed=True,
)
msg(
    ax,
    52.65,
    84.35,
    28.0,
    "5a. Registrar movimiento en inventario (INSERT movimientos_inventario)",
)
msg(
    ax,
    84.35,
    52.65,
    21.5,
    "5b. Confirmar registro y saldo actualizado calculado (id_movimiento, saldo_disponible)",
    dashed=True,
)
msg(
    ax,
    51.35,
    17.65,
    14.8,
    "6. Mostrar confirmación: movimiento registrado (id_movimiento, tipo_movimiento, saldo_disponible)",
    dashed=True,
)

fig.savefig(
    "DS-06_Registrar_entradas_y_mermas_de_materiales.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)


# --- DS-07 ---
fig, ax = draw_base(
    "DS-07: Registrar despacho de materiales al taller (CU-07)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "sd DS-07",
)
draw_lifelines(ax)
add_activation(ax, 17, 71, 13.5)
add_activation(ax, 52, 71, 13.5)
add_activation(ax, 85, 57, 49.5)
add_activation(ax, 85, 29, 21.5)

msg(
    ax,
    17.65,
    51.35,
    68.8,
    "1. Ingresar datos de despacho al taller\n(id_material, id_usuario, cantidad, motivo_observacion, fecha_hora)",
)
self_msg(ax, 52, 64.0, "2. Validar campos obligatorios y cantidad > 0")
msg(
    ax,
    52.65,
    84.35,
    56.0,
    "3a. Consultar saldo calculado y ubicación\n(SELECT materiales, ubicaciones y SUM en movimientos_inventario)",
)
msg(
    ax,
    84.35,
    52.65,
    49.5,
    "3b. Retornar saldo disponible calculado y ubicación\n(saldo_disponible, codigo_ubicacion)",
    dashed=True,
)

draw_alt(
    ax,
    45.0,
    34.0,
    12.5,
    "[Saldo disponible insuficiente: saldo_disponible < cantidad]",
    "[Saldo disponible suficiente: saldo_disponible >= cantidad]",
)
msg(
    ax,
    51.35,
    17.65,
    37.5,
    "4. Mostrar error: existencia insuficiente para despacho (saldo_disponible)",
    dashed=True,
)
msg(
    ax,
    52.65,
    84.35,
    28.0,
    "5a. Registrar despacho en inventario (INSERT movimientos_inventario tipo 'Despacho')",
)
msg(
    ax,
    84.35,
    52.65,
    21.5,
    "5b. Confirmar registro y nuevo saldo calculado (id_movimiento, saldo_disponible)",
    dashed=True,
)
msg(
    ax,
    51.35,
    17.65,
    14.8,
    "6. Mostrar confirmación: despacho registrado (id_movimiento, saldo_disponible)",
    dashed=True,
)

fig.savefig(
    "DS-07_Registrar_despacho_de_materiales_al_taller.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)


# --- DS-09 ---
fig, ax = draw_base(
    "DS-09: Consultar alertas de stock mínimo (CU-09)",
    "Sistema Automatizado de Gestión de Inventario de Almacén — Creaciones Keyris C.A.",
    "sd DS-09",
)
draw_lifelines(ax)
add_activation(ax, 17, 71, 20)
add_activation(ax, 52, 71, 20)
add_activation(ax, 85, 62, 53)

msg(
    ax,
    17.65,
    51.35,
    69.2,
    "1. Acceder al módulo de alertas de stock mínimo (id_usuario)",
)
msg(
    ax,
    52.65,
    84.35,
    61.0,
    "2a. Consultar materiales en umbral crítico\n(SELECT materiales, ubicaciones y SUM(movimientos_inventario) <= stock_minimo)",
)
msg(
    ax,
    84.35,
    52.65,
    53.0,
    "2b. Retornar listado crítico\n(codigo_material, nombre, unidad_medida, saldo_disponible, stock_minimo, codigo_ubicacion)",
    dashed=True,
)

draw_alt(
    ax,
    47.5,
    35.5,
    17.5,
    "[Existen materiales críticos: total_alertas > 0]",
    "[Sin alertas activas: total_alertas == 0]",
)
msg(
    ax,
    51.35,
    17.65,
    40.0,
    "3a. Mostrar tabla de alertas críticas y déficit (saldo_disponible vs. stock_minimo)",
    dashed=True,
)
msg(
    ax,
    51.35,
    17.65,
    24.5,
    "3b. Mostrar estado normal: todos los materiales sobre el stock mínimo",
    dashed=True,
)

fig.savefig(
    "DS-09_Consultar_alertas_de_stock_minimo.png",
    dpi=300,
    bbox_inches="tight",
    pad_inches=0.1,
)
plt.close(fig)

print(
    "Listo: DS-06, DS-07 y DS-09 generados con márgenes ajustados y nombres definitivos."
)
