-- Esquema relacional en Tercera Forma Normal (3FN) y datos semilla para Creaciones Keyris C.A.
-- Alineado al 100% con el Modelo Relacional 3FN y Diagrama de Clases (9 tablas, CU-01 a CU-12).

CREATE DATABASE IF NOT EXISTS creaciones_keyris_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE creaciones_keyris_db;

-- Catalogo de perfiles de acceso del sistema (Administrador y Almacenista).
CREATE TABLE IF NOT EXISTS roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(30) NOT NULL UNIQUE,
    descripcion VARCHAR(120) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cuentas de usuario vinculadas a un rol para autenticacion y auditoria (CU-01).
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    cedula VARCHAR(15) NOT NULL UNIQUE,
    usuario_login VARCHAR(40) NOT NULL UNIQUE,
    contrasena_hash VARCHAR(255) NOT NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    CONSTRAINT fk_usuarios_rol
        FOREIGN KEY (id_rol) REFERENCES roles (id_rol)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Estantes y posiciones fisicas dentro del deposito de almacen (CU-02).
CREATE TABLE IF NOT EXISTS ubicaciones (
    id_ubicacion INT AUTO_INCREMENT PRIMARY KEY,
    codigo_ubicacion VARCHAR(20) NOT NULL UNIQUE,
    descripcion VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Directorio de proveedores textiles y de merceria para el registro de entradas (CU-04).
CREATE TABLE IF NOT EXISTS proveedores (
    id_proveedor INT AUTO_INCREMENT PRIMARY KEY,
    rif VARCHAR(20) NOT NULL UNIQUE,
    razon_social VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(80) NULL UNIQUE,
    direccion VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Catalogo de materiales en 3FN; omite stock_actual porque el saldo se calcula desde movimientos_inventario (CU-02).
CREATE TABLE IF NOT EXISTS materiales (
    id_material INT AUTO_INCREMENT PRIMARY KEY,
    id_ubicacion INT NOT NULL,
    codigo_material VARCHAR(25) NOT NULL UNIQUE,
    nombre VARCHAR(80) NOT NULL,
    unidad_medida VARCHAR(20) NOT NULL,
    stock_minimo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT fk_materiales_ubicacion
        FOREIGN KEY (id_ubicacion) REFERENCES ubicaciones (id_ubicacion)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Catalogo de herramientas de corte, medicion y confeccion ubicadas en almacen (CU-03).
CREATE TABLE IF NOT EXISTS herramientas (
    id_herramienta INT AUTO_INCREMENT PRIMARY KEY,
    id_ubicacion INT NOT NULL,
    codigo_herramienta VARCHAR(25) NOT NULL UNIQUE,
    nombre VARCHAR(80) NOT NULL,
    estado_fisico ENUM('Operativa', 'En mantenimiento', 'Dañada') NOT NULL DEFAULT 'Operativa',
    disponibilidad ENUM('Disponible', 'Asignada') NOT NULL DEFAULT 'Disponible',
    CONSTRAINT fk_herramientas_ubicacion
        FOREIGN KEY (id_ubicacion) REFERENCES ubicaciones (id_ubicacion)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kardex historico de entradas, despachos y mermas para calculo dinamico de existencias (CU-06 y CU-07).
CREATE TABLE IF NOT EXISTS movimientos_inventario (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_material INT NOT NULL,
    id_usuario INT NOT NULL,
    -- En mermas y despachos el proveedor va NULL porque no corresponde a una compra.
    id_proveedor INT NULL,
    tipo_movimiento ENUM('Entrada', 'Despacho', 'Merma') NOT NULL,
    cantidad DECIMAL(10,2) NOT NULL,
    fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    motivo_observacion VARCHAR(200) NOT NULL,
    CONSTRAINT chk_movimiento_cantidad CHECK (cantidad > 0),
    CONSTRAINT fk_movimientos_material
        FOREIGN KEY (id_material) REFERENCES materiales (id_material)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_movimientos_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_movimientos_proveedor
        FOREIGN KEY (id_proveedor) REFERENCES proveedores (id_proveedor)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Control de prestamos y devoluciones de herramientas entregadas al taller (CU-08).
CREATE TABLE IF NOT EXISTS asignaciones_herramientas (
    id_asignacion INT AUTO_INCREMENT PRIMARY KEY,
    id_herramienta INT NOT NULL,
    id_usuario INT NOT NULL,
    nombre_receptor VARCHAR(100) NOT NULL,
    fecha_asignacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_devolucion DATETIME NULL DEFAULT NULL,
    estado_devolucion ENUM('Operativa', 'En mantenimiento', 'Dañada') NULL DEFAULT NULL,
    CONSTRAINT fk_asignaciones_herramienta
        FOREIGN KEY (id_herramienta) REFERENCES herramientas (id_herramienta)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_asignaciones_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bitacora de auditoria de respaldos manuales y automaticos de la base de datos (CU-11 y CU-12).
CREATE TABLE IF NOT EXISTS respaldos_bd (
    id_respaldo INT AUTO_INCREMENT PRIMARY KEY,
    -- En ejecuciones automaticas del sistema el usuario se registra como NULL.
    id_usuario INT NULL,
    tipo_ejecucion ENUM('Manual', 'Automático') NOT NULL,
    nombre_archivo VARCHAR(120) NOT NULL,
    fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Exitoso', 'Fallido') NOT NULL,
    CONSTRAINT fk_respaldos_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos semilla iniciales para pruebas operativas de Creaciones Keyris C.A. (Moron, Carabobo).

INSERT INTO roles (nombre_rol, descripcion) VALUES
('Administrador', 'Control total del sistema, catalogos maestros, usuarios y respaldos.'),
('Almacenista', 'Operacion diaria de existencias, entradas, mermas, despachos y herramientas.');

-- Claves de prueba bcrypt: admin -> Admin2026* | almacen -> Almacen2026*
INSERT INTO usuarios (id_rol, nombre_completo, cedula, usuario_login, contrasena_hash, estado) VALUES
(1, 'Luis Jiménez', 'V-28456123', 'admin', '$2y$10$zZldArHdWCgr/emQjTQHo.Nh9wKeyrA86oCcbcPrPYCB.Hq4sf6x6', 'Activo'),
(2, 'Félix Bracho', 'V-29123789', 'almacen', '$2y$10$/nyujr1w/D/rkl4BYR.22OgquCZH/3BDm9jrMKCCCJPUadgnuWUSC', 'Activo');

INSERT INTO ubicaciones (codigo_ubicacion, descripcion) VALUES
('EST-A1', 'Estante A1 - Telas de Alta Costura (Seda, Saten y Crepe)'),
('EST-A2', 'Estante A2 - Telas Estructurales y Forros (Lino y Gabardina)'),
('EST-B1', 'Estante B1 - Hilos de Confeccion y Entretelas'),
('EST-B2', 'Estante B2 - Cierres, Botones y Avios'),
('EST-C1', 'Estante C1 - Herramientas de Corte, Medicion y Patronaje');

INSERT INTO proveedores (rif, razon_social, telefono, correo, direccion) VALUES
('J-40512890-1', 'Textiles Carabobo C.A.', '0241-8574120', 'ventas@textilescarabobo.com.ve', 'Zona Industrial Sur, Valencia, Edo. Carabobo'),
('J-31289450-7', 'Distribuidora Merceria del Centro C.A.', '0242-3612045', 'pedidos@merceriacentro.com.ve', 'Calle Bolivar, Puerto Cabello, Edo. Carabobo'),
('J-50198340-4', 'Insumos de Confeccion Moron S.R.L.', '0242-3721890', 'contacto@insumosmoron.com.ve', 'Av. Yaracuy, Moron, Edo. Carabobo');

INSERT INTO materiales (id_ubicacion, codigo_material, nombre, unidad_medida, stock_minimo) VALUES
(1, 'TEL-001', 'Seda Charmeuse Marfil', 'Metro', 15.00),
(1, 'TEL-002', 'Crepe Frances Negro', 'Metro', 20.00),
(2, 'TEL-003', 'Lino Italiano Blanco', 'Metro', 12.00),
(3, 'HIL-001', 'Hilo Poliester Cono 5000m Negro', 'Cono', 10.00),
(3, 'HIL-002', 'Hilo Poliester Cono 5000m Marfil', 'Cono', 10.00),
(4, 'CIE-001', 'Cierre Invisible 40cm Negro', 'Unidad', 25.00),
(3, 'ENT-001', 'Entretela Termoadhesiva Fina Blanca', 'Metro', 15.00);

INSERT INTO herramientas (id_ubicacion, codigo_herramienta, nombre, estado_fisico, disponibilidad) VALUES
(5, 'HER-001', 'Tijera de Sastre Acero Inoxidable 10 Pulgadas', 'Operativa', 'Disponible'),
(5, 'HER-002', 'Regla Curva Francesa de Patronaje', 'Operativa', 'Disponible'),
(5, 'HER-003', 'Plancha Industrial a Vapor 2200W', 'Operativa', 'Disponible');

-- Entradas iniciales para generar saldo disponible dinamico desde el arranque (TEL-003 inicia bajo minimo para probar CU-09).
INSERT INTO movimientos_inventario (id_material, id_usuario, id_proveedor, tipo_movimiento, cantidad, motivo_observacion) VALUES
(1, 1, 1, 'Entrada', 40.00, 'Carga inicial de inventario - Factura F-00101'),
(2, 1, 1, 'Entrada', 50.00, 'Carga inicial de inventario - Factura F-00101'),
(3, 1, 1, 'Entrada', 10.00, 'Carga inicial de inventario - Lote reducido para alerta de stock'),
(4, 2, 2, 'Entrada', 24.00, 'Reposicion inicial de hilos - Factura F-00214'),
(5, 2, 2, 'Entrada', 18.00, 'Reposicion inicial de hilos - Factura F-00214'),
(6, 2, 3, 'Entrada', 60.00, 'Compra inicial de avios - Factura F-00089'),
(7, 2, 3, 'Entrada', 30.00, 'Compra inicial de entretelas - Factura F-00089');
