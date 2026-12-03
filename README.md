# BookManager

Aplicación académica de gestión de librería con PHP, PDO y MySQL. El panel permite consultar, crear, editar y eliminar tiendas y títulos. Los formularios de títulos consultan sus editoriales en la tabla `publicadores`.

## Puesta en marcha local

1. Configura PHP 8.1 o superior con la extensión `pdo_mysql` y un servidor MySQL.
2. Crea una base de datos vacía llamada `dblibreria` y selecciónala en phpMyAdmin o en el cliente MySQL. Importa el archivo `Base Datos Libreria.sql` proporcionado en la asignación para obtener las 11 tablas originales. También puedes importar [`database/bookmanager-infinityfree.sql`](database/bookmanager-infinityfree.sql), que incluye las tres tablas de la aplicación. El conteo inicial es de 3 editoriales, 7 tiendas y 18 títulos con cualquiera de las dos opciones. Importa solo una opción en cada base vacía.
3. Si tu conexión difiere de `127.0.0.1:3306`, base `dblibreria`, usuario `root` y contraseña vacía, copia `bookmanager/config/database.example.php` a `bookmanager/config/database.local.php` y ajusta sus valores. El archivo local está excluido de Git. También puedes definir `BOOKMANAGER_DB_HOST`, `BOOKMANAGER_DB_PORT`, `BOOKMANAGER_DB_NAME`, `BOOKMANAGER_DB_USER` y `BOOKMANAGER_DB_PASSWORD`. Cada variable, cuando existe, tiene prioridad sobre su valor en el archivo local.
4. Desde la raíz del repositorio, ejecuta `php -S 127.0.0.1:8080 -t bookmanager` y abre `http://127.0.0.1:8080/`. En Apache también puedes publicar `bookmanager/` como subcarpeta del directorio web.

Para verificar el conteo después de la importación, ejecuta en la base seleccionada:

```sql
SELECT 'publicadores' AS tabla, COUNT(*) AS registros FROM publicadores
UNION ALL SELECT 'tiendas', COUNT(*) FROM tiendas
UNION ALL SELECT 'titulos', COUNT(*) FROM titulos;
```

## Arquitectura

- `config/database.php` crea una instancia de PDO con excepciones, resultados asociativos, conexión `utf8mb4` y sentencias preparadas nativas.
- `models/Tienda.php` y `models/Titulo.php` reciben PDO por constructor y encapsulan las consultas. `Titulo` también consulta las editoriales para el listado y los formularios.
- `views/` valida las solicitudes, llama a los modelos y genera el HTML. Las escrituras usan POST con token de sesión. Después de guardar, una redirección 303 vuelve al listado para que recargar la página no repita la operación.
- `includes/` comparte la navegación, la presentación y las funciones HTTP entre las pantallas. `assets/` incorpora [SB Admin 7.0.7](https://startbootstrap.com/template/sb-admin), basado en Bootstrap 5.2.3, y sus licencias.

Las [capturas locales](docs/capturas-locales/) documentan el inicio, ambos CRUD y el cambio de editorial de un título de prueba.

## Publicación en InfinityFree

1. Crea el sitio y su base de datos desde el panel de InfinityFree. En phpMyAdmin, selecciona esa base e importa [`database/bookmanager-infinityfree.sql`](database/bookmanager-infinityfree.sql), que contiene las tres tablas del proyecto con el esquema y los datos originales.
2. Sube **el contenido** de `bookmanager/` a `htdocs/`, con `index.php` directamente dentro de `htdocs/`. En `htdocs/config/`, configura `database.local.php` con el host, el nombre completo de la base y el usuario asignados por InfinityFree, junto con la contraseña correspondiente. Crea el archivo a partir del ejemplo y guárdalo únicamente en el entorno de despliegue.
3. Abre el subdominio asignado y navega por Inicio, Tiendas y Títulos. Crea, edita y elimina un registro de prueba nuevo por módulo. En Títulos cambia la editorial y verifica que el cambio persiste al recargar.
