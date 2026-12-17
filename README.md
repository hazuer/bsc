# Building Solutions Contractors — sitio web

Sitio público en inglés con panel de administración en español. Laravel 13 + Filament 5. No usa npm: el CSS y el JavaScript están en `public/`.

## Instalar en local

Requiere PHP 8.3 o superior (extensiones intl y zip), Composer 2 y MySQL 8.

```bash
composer install
cp .env.example .env          # completar DB_* y ADMIN_EMAIL / ADMIN_PASSWORD
php artisan key:generate
php artisan migrate --seed    # crea tablas, contenido inicial y primer usuario
php artisan storage:link
php artisan serve --port=8010
```

- Sitio: http://localhost:8010
- Panel: http://localhost:8010/admin

## Dónde se administra cada cosa

| Panel | Sitio |
|---|---|
| Carrusel de inicio | Fotos de la portada |
| Servicios | Inicio, /services y pie de página |
| Proyectos | Inicio y /projects. La categoría es un servicio |
| Mensajes | Lo recibido por el formulario |
| Textos y datos del sitio | Marca, contacto, mapa, redes, textos de inicio y nosotros |

## Traer contenido del WordPress anterior

```bash
php artisan site:import-wordpress remodeling
php artisan site:import-wordpress other-services
```

Cada comando lee su archivo de `database/import/` (textos y fotos elegidas, máximo 12 por proyecto), descarga las fotos, las reduce y publica los proyectos. Se puede repetir: no toca los proyectos que ya tienen fotos. `--force` los vuelve a importar y reemplaza lo editado en el panel.

## Publicar

En `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` con el dominio real y los datos `MAIL_*` del servidor de correo (en local, los correos solo se escriben en `storage/logs/laravel.log`). La raíz web debe ser la carpeta `public/`.

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan optimize && php artisan filament:optimize
```

Respaldar la base de datos y `storage/app/public` (fotos subidas): no están en Git.

## Pruebas

```bash
php artisan test
```
