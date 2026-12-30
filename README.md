# Caja Rural Esfuerzo y Trabajo

Base de la aplicación para una cooperativa de ahorro y crédito rural enfocada en productores agrícolas, ganaderos y pequeños emprendimientos.

## Tecnologías

- Laravel 12 y PHP 8.2+
- Livewire 4 para interacciones reactivas y el formulario de acceso
- Tailwind CSS 4 con Vite
- Lucide para iconografía
- Laravel Excel (`maatwebsite/excel`) para hojas de cálculo
- DomPDF (`barryvdh/laravel-dompdf`) para documentos PDF
- SQLite para desarrollo local; configurable a MySQL en `.env`

## Inicio local

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Abre `http://127.0.0.1:8000`. Para preparar los recursos de producción, ejecuta `npm run build`.

El acceso se encuentra en `/acceso` y autentica mediante `username` y contraseña. Hay dos grupos principales y tres perfiles: `gerente` y `tesorero` pertenecen a administración; `socio` tiene su portal propio. Los permisos se aplican también en las rutas, no solo en la interfaz. No se crea una cuenta administrativa con credenciales predeterminadas. Para registrar una cuenta desde Tinker:

```bash
php artisan tinker
```

```php
App\Models\User::create([
    'name' => 'Nombre del socio',
    'username' => 'usuario',
    'role' => 'socio', // gerente | tesorero | socio
    'email' => 'socio@example.com',
    'password' => Illuminate\Support\Facades\Hash::make('cambia-esta-clave'),
]);
```

Las opciones de Laravel Excel y DomPDF están publicadas en `config/excel.php` y `config/dompdf.php`. `App\Services\ReportExporter` ofrece métodos para descargar reportes Excel desde filas/encabezados y PDF desde una vista Blade. Las vistas se agrupan en `resources/views`, los componentes Livewire en `app/Livewire` y las rutas web en `routes/web.php`.
