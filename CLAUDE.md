# Notas del proyecto

- Sitio público en inglés; panel Filament (`/admin`) y comentarios en español.
- Marca: "Building Solutions Contractors"; razón social "Building Solutions Contractors Inc". La anterior ("Building Solutions Pro LLC") no debe aparecer, salvo el correo hasta que cambie el dominio.
- Textos y datos generales: `App\Models\Setting` (clave/valor con caché), editados en `App\Filament\Pages\ManageSettings`. En las vistas: `$site('clave')`.
- `Service` es también la categoría de `Project`.
- Cada registro es dueño de sus archivos: `HasManagedImages` los borra al reemplazarlos. No compartir una misma ruta entre registros.
- CSS y JS sin compilación: `public/css/site.css` y `public/js/site.js`.
- Antes de confirmar cambios: `php artisan test` y `vendor/bin/pint`.
