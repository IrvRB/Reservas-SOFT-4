# Sistema web de reservaciones y citas — SOFT-04

Proyecto final de Servicios Cloud (Equipo 3, UAQ). Aplicación Laravel + Laravel Breeze con autenticación, reservas sin conflictos, cancelaciones, panel de administración y comprobantes PDF almacenados en Amazon S3.

## Documentación

- [REQUERIMIENTOS.md](REQUERIMIENTOS.md) — ficha SOFT-04, datos de prueba, demostración y checklist.
- [DESPLIEGUE_AWS.md](DESPLIEGUE_AWS.md) — despliegue desde cero en EC2 + RDS + S3 (AWS Academy Learner Lab).

## Requisitos

- PHP 8.3+, Composer 2, Node 22+ (para compilar los assets de Breeze).
- SQLite (local) o MySQL (despliegue).

## Instalación local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install && npm run build
php artisan serve
```

Abrir `http://127.0.0.1:8000`.

### Credenciales de prueba

| Correo | Contraseña | Perfil |
|---|---|---|
| `admin@reservas.test` | `password` | Administrador |
| `ana.torres@reservas.test` | `password` | Solicitante |
| `luis.ramirez@reservas.test` | `password` | Solicitante |
| `marta.sanchez@reservas.test` | `password` | Solicitante |

El seeder crea 2 recursos, 16 franjas y 3 reservas (una cancelada). Los comprobantes PDF y las imágenes se guardan en `storage/app/private/` cuando `FILESYSTEM_DISK=local`, o en S3 cuando `FILESYSTEM_DISK=s3`.

## Pruebas

```bash
php artisan test
```

Incluye 31 pruebas: autenticación de Breeze, flujo de reserva, bloqueo de doble reserva (HTTP y servicio), cancelación que libera la franja, generación del comprobante y control de acceso al panel de administración.

## Estructura principal

| Ruta | Contenido |
|---|---|
| `app/Services/ReservationService.php` | Transacción, bloqueo de franja, folio y cancelación. |
| `app/Services/ComprobanteService.php` | Generación del PDF con DomPDF. |
| `app/Services/ArchivoService.php` | Abstracción del disco (`local` / `s3`). |
| `database/migrations/` | Esquema de recursos, franjas, reservas y rol de usuario. |
| `database/seeders/` | Datos ficticios de la ficha SOFT-04. |
| `resources/views/` | Vistas Blade (Breeze + Tailwind). |
| `tests/Feature/ReservationFlowTest.php` | Pruebas funcionales y negativas del proyecto. |

## Seguridad

Las credenciales AWS se leen únicamente desde `.env` (ver `.env.example`). No se versionan credenciales ni se crean usuarios IAM personalizados en el Learner Lab.
