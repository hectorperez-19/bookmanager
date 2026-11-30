# BookManager

Proyecto Final de Laboratorio de Lenguaje de Programación III (INF5170, UASD).
Hector Perez Marte, matrícula 100297639.

CRUD de tiendas y títulos para una librería, hecho en PHP 8 con POO, PDO y MySQL, y con la plantilla AdminLTE 4 (Bootstrap 5).

- **Portal:** http://dominicanbookssell.rf.gd
- **Base de datos:** `dblibreria`, entregada por el profesor (`sql/dblibreria.sql`)

## Estructura

```
config/     Clase Database (conexión PDO)
models/     Modelo (base abstracta), Tienda y Titulo
views/      Pantallas de tiendas y títulos
includes/   Encabezado, menú lateral y pie
assets/     CSS, JS e íconos de la plantilla
sql/        Script de la base de datos
index.php   Panel de inicio
```

## Instalación

1. Importa `sql/dblibreria.sql` en phpMyAdmin.
2. Copia `config/credenciales.example.php` como `config/credenciales.php` y pon tus datos de conexión.
3. Sube los archivos al servidor (en InfinityFree, a la carpeta `htdocs`).
