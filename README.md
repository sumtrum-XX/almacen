# almacen-local (PHP + MySQL para XAMPP)

Aplicación web de gestión de almacén en red local.

Incluye:
- Productos
- Entradas
- Salidas
- Stock actual
- Historial de movimientos

No incluye:
- Precios
- Stock mínimo
- Alertas de poco stock

## Requisitos

- XAMPP (Apache + MySQL/MariaDB + PHP)
- Navegador web

## Estructura de archivos

Coloca estos archivos dentro de `htdocs/almacen-local/`:

- `database.sql`
- `config.php`
- `index.php`
- `productos.php`
- `producto_form.php`
- `producto_guardar.php`
- `producto_borrar.php`
- `movimientos.php`
- `movimiento_form.php`
- `movimiento_guardar.php`

## Instalación en XAMPP

1. Abre XAMPP Control Panel.
2. Inicia **Apache** y **MySQL**.
3. Copia la carpeta del proyecto a:
   - Windows: `C:\xampp\htdocs\almacen-local`
   - Linux: `/opt/lampp/htdocs/almacen-local`
4. Abre el navegador y entra a `http://localhost/phpmyadmin`.
5. Crea la base de datos importando `database.sql`:
   - Opción rápida: pestaña **Importar** y selecciona `database.sql`.
   - Opción manual: crea una base de datos vacía y ejecuta el contenido SQL.
6. Revisa `config.php` y confirma credenciales:
   - Host: `127.0.0.1`
   - Base de datos: `almacen_local`
   - Usuario: `root`
   - Contraseña: (vacía por defecto en XAMPP)
7. Accede a la app en: `http://localhost/almacen-local`

## Acceso desde otros ordenadores de la red local

1. Obtén la IP local del PC principal (el que ejecuta XAMPP):
   - Windows (CMD): `ipconfig`
   - Linux/macOS (terminal): `ip a` o `ifconfig`
2. En el firewall del PC principal, permite conexiones entrantes al puerto `80` (Apache).
3. Asegúrate de que todos los equipos estén en la misma red local.
4. Desde otro ordenador, abre en navegador:
   - `http://IP_DEL_PC_PRINCIPAL/almacen-local`
   - Ejemplo: `http://192.168.1.50/almacen-local`
5. Si no abre, valida:
   - Apache encendido en el PC principal.
   - IP correcta y sin cambios.
   - Firewall/antivirus sin bloqueo.
   - Router sin aislamiento de clientes Wi‑Fi.

## Uso básico

1. Ve a **Productos** y crea los productos con:
   - Código
   - Nombre
   - Categoría
   - Ubicación
2. Ve a **Movimientos** y registra entradas/salidas con:
   - Producto
   - Tipo (entrada/salida)
   - Cantidad
   - Fecha automática
   - Observaciones
3. En la portada (`index.php`) se muestra:
   - Stock actual por producto
   - Historial reciente de movimientos

## Nota técnica

- Conexión a BD mediante **PDO**.
- Interfaz hecha con **Bootstrap 5 (CDN)**.
- Las salidas se validan para no permitir stock negativo.

## Prueba rápida en entorno virtual (sin XAMPP)

Si quieres probar en un entorno de terminal/virtualización:

1. Debes tener **PHP** y **MySQL/MariaDB** instalados.
2. Importa `database.sql` en tu servidor MySQL.
3. Ajusta `config.php` con host/usuario/contraseña según tu entorno.
4. Levanta servidor PHP dentro de la carpeta del proyecto:
   - `php -S 0.0.0.0:8000`
5. Abre en navegador:
   - `http://localhost:8000`

> Nota: aunque puede ejecutarse así, el destino principal del proyecto sigue siendo XAMPP en red local.
