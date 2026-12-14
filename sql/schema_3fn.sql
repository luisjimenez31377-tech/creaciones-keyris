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

-- Datos base indispensables: roles del sistema y cuenta inicial Administrador.

INSERT INTO roles (nombre_rol, descripcion) VALUES
('Administrador', 'Control total del sistema, catalogos maestros, usuarios y respaldos.'),
('Almacenista', 'Operacion diaria de existencias, entradas, mermas, despachos y herramientas.');

-- Clave de prueba bcrypt: admin -> Admin2026*
INSERT INTO usuarios (id_rol, nombre_completo, cedula, usuario_login, contrasena_hash, estado) VALUES
(1, 'Luis Jiménez', 'V-28456123', 'admin', '$2y$10$zZldArHdWCgr/emQjTQHo.Nh9wKeyrA86oCcbcPrPYCB.Hq4sf6x6', 'Activo');
