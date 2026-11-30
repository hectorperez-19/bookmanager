# BookManager — Sistema de Gestión de Librería

Proyecto Final de **Laboratorio de Lenguaje de Programación III (INF5170, UASD)**.
CRUD de **Tiendas** y **Títulos** hecho en PHP 8 con Programación Orientada a Objetos,
PDO con sentencias preparadas, MySQL y la plantilla **AdminLTE 4 (Bootstrap 5)**.

- **Demo pública:** `http://TU-SUBDOMINIO.rf.gd` *(cámbialo por tu URL de InfinityFree)*
- **Base de datos:** `dblibreria`, el script oficial entregado por el profesor (`sql/dblibreria.sql`).
  El CRUD trabaja sobre `tiendas` y `titulos`; `publicadores` alimenta el select de editoriales
  y `ventas` / `detalle_venta` se usan en el panel y para proteger las eliminaciones.

## Funcionalidades

- **Tiendas:** listar, crear, editar y eliminar (con pantalla de confirmación).
- **Títulos:** listar, crear, editar y eliminar. La editorial (`id_pub`) se elige en un
  `<select>` que se llena desde la tabla `publicadores` con `Titulo::getPublicadores()`.
- **Panel de inicio:** totales de tiendas, títulos y editoriales, precio promedio,
  títulos más vendidos y unidades vendidas por tienda (desde `detalle_venta`).
- **Integridad de datos:** no se puede eliminar una tienda con ventas registradas ni un
  título con ventas, autores o derechos asociados (las tablas son MyISAM, sin llaves
  foráneas, así que el modelo hace esa comprobación).
- **Validaciones en PHP:** nombre de tienda obligatorio, precio y avance no negativos,
  códigos con formato correcto y sin repetir, editorial existente, fecha válida,
  términos de pago válidos, longitudes según las columnas de la base, etc.
- **Seguridad:** solo sentencias preparadas (sin concatenar variables en el SQL),
  salida escapada con `htmlspecialchars`, token CSRF en todos los formularios y
  eliminación únicamente por POST.

## Estructura

```
bookmanager/
├── assets/                 CSS, JS y fuentes de la plantilla (AdminLTE 4, Bootstrap Icons)
├── config/
│   ├── database.php        Clase Database: crea la conexión PDO
│   └── credenciales.example.php   Plantilla de credenciales (copiar como credenciales.php)
├── models/
│   ├── Modelo.php          Clase base abstracta (conexión + errores de validación)
│   ├── Tienda.php          CRUD de tiendas
│   └── Titulo.php          CRUD de títulos + editoriales para el <select>
├── views/
│   ├── tiendas/            index.php, crear.php, editar.php, eliminar.php
│   └── titulos/            index.php, crear.php, editar.php, eliminar.php
├── includes/
│   ├── header.php          <head>, barra superior y menú lateral
│   ├── footer.php          Pie de página y scripts
│   └── helpers.php         Escape HTML, mensajes, CSRF, redirecciones
├── sql/dblibreria.sql      Script oficial de la base de datos (estructura + datos)
└── index.php               Panel de inicio (dashboard)
```

## Arquitectura POO

- **`Database`** guarda host, base, usuario y contraseña como propiedades privadas y
  expone `getConnection()`, que devuelve una sola instancia de `PDO` (configurada con
  excepciones y sin emulación de sentencias preparadas).
- **`Modelo`** (abstracta) recibe el `PDO` en el constructor y centraliza el manejo de
  errores (`getErrores()`, `agregarError()`, traducción de errores de MySQL). Obliga a
  cada hijo a implementar `validar()`.
- **`Tienda`** y **`Titulo`** heredan de `Modelo`. Tienen propiedades privadas por cada
  columna y los métodos `getAll()`, `getById($id)`, `create($datos)`,
  `update($id, $datos)` y `delete($id)`. Antes de escribir, `validar()` limpia y
  comprueba los datos (lógica de negocio separada de las vistas).
- **Las vistas** solo instancian el modelo, llaman sus métodos y pintan el resultado
  con la plantilla.

## Ejecutar en local (Laragon / XAMPP)

1. Copia la carpeta `bookmanager` dentro de `www` (Laragon) o `htdocs` (XAMPP).
2. En phpMyAdmin crea la base `dblibreria` (cotejamiento `utf8mb4_general_ci`),
   selecciónala y en **Importar** sube `sql/dblibreria.sql`.
3. Copia `config/credenciales.example.php` como `config/credenciales.php`
   (en Laragon: usuario `root`, sin contraseña).
4. Abre `http://localhost/bookmanager`.

## Publicar en InfinityFree

1. Crea una cuenta en <https://www.infinityfree.net> y un sitio con subdominio gratis.
2. En el panel (**MySQL Databases**) crea una base y anota *MySQL Host Name*,
   *Database Name*, *Username* y la contraseña (la de vPanel).
3. Abre **phpMyAdmin** desde el panel, entra a tu base e importa `sql/dblibreria.sql`.
4. En tu copia local edita `config/credenciales.php` con los datos remotos.
5. En **Online File Manager** entra a `htdocs` y sube todo el contenido del proyecto
   (incluido `config/credenciales.php`; ese archivo no va a GitHub).
6. Visita tu URL, entra a Tiendas y Títulos y crea un registro para comprobar que
   escribe en la base remota.

## Tecnologías

PHP 8 · PDO · MySQL/MariaDB · AdminLTE 4 · Bootstrap 5 · Bootstrap Icons
