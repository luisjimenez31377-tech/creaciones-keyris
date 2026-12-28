# Sistema Automatizado de Gestión de Inventario — Creaciones Keyris C.A.

Proyecto socio-tecnológico universitario (UPTPC) desarrollado por Luis Jiménez, Félix Bracho y Rusbel Medina.

## Stack Tecnológico

- **Backend:** PHP 8.x nativo (PDO con consultas preparadas)
- **Base de datos:** MariaDB (esquema en Tercera Forma Normal — 3FN)
- **Frontend:** HTML5 semántico, Tailwind CSS compilado localmente (`assets/css/app.css`) y JavaScript Vanilla modular
- **Servidor local:** Apache (`httpd` / XAMPP / Laragon)

## Puesta en marcha local

1. **Clonar el repositorio:**
   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd creaciones-keyris
   ```

2. **Configurar credenciales de base de datos:**
   Copia la plantilla `config/conexion.example.php` como `config/conexion.php` y coloca tu usuario y contraseña local de MariaDB:
   ```bash
   cp config/conexion.example.php config/conexion.php
   ```
   > `config/conexion.php` está incluido en `.gitignore` para no subir credenciales personales al repositorio.

3. **Crear e importar la base de datos:**
   Crea una base de datos llamada `creaciones_keyris_db` (cotejamiento `utf8mb4_unicode_ci`) e importa el esquema limpio:
   ```bash
   mariadb -u TU_USUARIO -p creaciones_keyris_db < sql/schema_3fn.sql
   ```
   El esquema incluye únicamente la estructura en 3FN, los roles (`Administrador`, `Almacenista`) y el usuario inicial de prueba. Los datos operativos (materiales, proveedores, movimientos, herramientas) se cargan manualmente desde el sistema o con tus propios scripts semilla.

4. **Permisos de la carpeta de respaldos (`CU-11` / `CU-12`):**
   Asegúrate de que el servidor web (ej. `http` o `www-data`) tenga permisos de escritura en `backups/`.

5. **Acceder al sistema:**
   Abre `http://127.0.0.1/creaciones-keyris/` (o la ruta configurada en tu Apache).

   - **Usuario inicial:** `admin`
   - **Contraseña inicial:** `Admin2026*`

   *(Cambiar o crear nuevos usuarios desde el módulo de Usuarios una vez dentro del sistema.)*

## Notas de seguridad

- No subas `config/conexion.php`, archivos `.env` ni respaldos `.sql` de `backups/`.
- Los costos y valorizaciones se manejan exclusivamente en Bolívares (`Bs.`).
- El saldo disponible de cada material se calcula dinámicamente en 3FN a partir de `movimientos_inventario`.
