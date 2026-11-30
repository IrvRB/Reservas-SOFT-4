# Guía de despliegue en AWS Academy Learner Lab (desde cero)

Esta guía describe cómo poner en marcha el sistema en EC2 + RDS + S3. Primero se prueba en local (sección 0) y después se replica en el laboratorio.

---

## 0. Prueba local previa

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install && npm run build
php artisan serve
```

- URL: `http://127.0.0.1:8000`
- Pruebas: `php artisan test`
- En local `FILESYSTEM_DISK=local`: los comprobantes e imágenes se guardan en `storage/app/private/`.
- Usuarios de prueba: ver `REQUERIMIENTOS.md`.

---

## 1. Iniciar el laboratorio y obtener credenciales

1. En AWS Academy, iniciar el **Learner Lab** y esperar a que el estado sea *Running*.
2. Abrir **AWS Details → Show** y copiar:
   - `AWS_ACCESS_KEY_ID`
   - `AWS_SECRET_ACCESS_KEY`
   - `AWS_SESSION_TOKEN`
   - Región: `us-east-1` (o la que indique el laboratorio).
3. Estas credenciales son temporales: al reiniciar el laboratorio hay que actualizarlas en el `.env` y ejecutar `php artisan config:clear`.

> Nunca pegar estas credenciales en el repositorio ni en capturas públicas.

## 2. Crear el bucket S3

1. Consola AWS → **S3 → Create bucket**.
2. Nombre único global, por ejemplo `reservas-soft04-<tus-iniciales>`.
3. Región `us-east-1`.
4. Dejar activado **Block all public access** (los archivos se sirven por la app mediante URLs firmadas).
5. Crear el bucket. No es necesario crear políticas ni roles IAM adicionales.

**Verificación:** en el bucket deben aparecer las carpetas `imagenes/` y `comprobantes/` después de desplegar y ejecutar el seeder.

## 3. Crear el grupo de seguridad de RDS

1. Consola AWS → **EC2 → Security Groups → Create security group**.
2. Nombre: `rds-reservas`. VPC: la predeterminada del laboratorio. **No empieces el nombre con `sg-`**: AWS reserva ese prefijo para los IDs (`sg-0abc...`) y rechaza el nombre.
3. Reglas de entrada:
   - Type `MySQL/Aurora`, Port `3306`, Source: `Custom` → el **ID** del security group de EC2 (`sg-0abc...`, se crea en el paso 4; si aún no existe, crear primero EC2 y volver a editar esta regla). No selecciones el grupo `default`: no permite MySQL desde EC2.
4. Reglas de salida: las predeterminadas.

## 4. Crear la instancia EC2

1. Consola AWS → **EC2 → Launch instance**.
2. Nombre: `reservas-soft04`.
3. AMI: **Ubuntu Server 24.04 LTS (HVM)** (trae PHP 8.3).
4. Tipo de instancia: `t2.micro` o `t3.micro` (free tier).
5. Key pair: crear una nueva y descargar el archivo `.pem`; guardarlo en una carpeta segura.
6. Network settings:
   - VPC: predeterminada.
   - Subnet: pública. Si aparece **No preference**, déjalo así; si hay que elegir, selecciona una subnet con ruta `0.0.0.0/0` a un Internet Gateway.
   - Auto-assign public IP: **Enable**.
   - Security group: crear `ec2-reservas` con:
     - SSH (`22`) → Source: **My IP**.
     - HTTP (`80`) → Source: `0.0.0.0/0`.
     - HTTPS (`443`) → opcional.
7. Lanzar la instancia y copiar su **Public IPv4 address**.

Volver al security group `rds-reservas` y agregar el inbound `3306` desde el **ID** del grupo `ec2-reservas` (`sg-0abc...`).

## 5. Crear la base de datos RDS

1. Consola AWS → **RDS → Create database**.
2. Engine: **MySQL 8.4.x (LTS)**. MySQL 8.0.46 salió de soporte estándar el 31/07/2026; si el desplegable solo muestra 8.0, desmarca el filtro *Only show versions eligible for Free Tier* o usa *Standard create*. No actives `open-source-rds-extended-support` (genera cargo extra).
3. DB instance identifier: `reservas-soft04`.
4. Credentials: usuario `admin`, contraseña propia (sin caracteres especiales problemáticos). Guardarla solo en `.env`.
5. Instance class: `db.t2.micro` / `db.t3.micro`.
6. Storage: 20 GB, **Storage autoscaling desactivado**.
7. Connectivity:
   - VPC: predeterminada.
   - **Public access: No**.
   - VPC security group: `rds-reservas` (desmarca el grupo `default`).
8. Database name: `reservas`.
9. Multi-AZ: **No** (ahorra costo). Backup retention: el mínimo permitido.
10. Crear. Copiar el **Endpoint** (sin el puerto) una vez disponible.

## 6. Instalar dependencias en EC2

Conectar por SSH (en Windows se puede usar `ssh -i llave.pem ubuntu@<IP-publica>` desde PowerShell o WSL):

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y apache2 php8.3 php8.3-cli php8.3-mysql php8.3-mbstring \
    php8.3-xml php8.3-curl php8.3-zip php8.3-intl php8.3-gd \
    composer git unzip curl
sudo a2enmod rewrite
sudo systemctl enable --now apache2
```

Si el laboratorio ofrece Amazon Linux 2023 en vez de Ubuntu, instalar los paquetes PHP equivalente con `dnf` y ajustar el usuario de Apache (`apache` en vez de `www-data`).

## 7. Desplegar el código

```bash
sudo mkdir -p /var/www/reservas
sudo chown -R ubuntu:ubuntu /var/www/reservas
git clone <URL-DEL-REPOSITORIO> /var/www/reservas
cd /var/www/reservas

mkdir -p bootstrap/cache \
         storage/app/private \
         storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/testing \
         storage/framework/views \
         storage/logs

composer install --optimize-autoloader
```

> No uses `--no-dev`: los seeders necesitan `fakerphp/faker` para `fake()`. El `mkdir -p` es necesario porque `Compress-Archive` de PowerShell no incluye los `.gitignore` ocultos y esas carpetas pueden no existir.

Si aún no hay repositorio Git, sube el proyecto por ZIP desde Windows (excluyendo `vendor`, `node_modules` y tu `.env` local, pero **incluyendo `public/build`**):

```powershell
cd C:\Users\Alant\Documents\Temporal\estevez\sistema-reservaciones
$items = @('app','bootstrap','config','database','public','resources','routes','storage',
           '.env.example','artisan','composer.json','composer.lock','package.json',
           'phpunit.xml','vite.config.js','README.md','DESPLIEGUE_AWS.md','REQUERIMIENTOS.md')
Compress-Archive -Path $items -DestinationPath C:\Users\Alant\Downloads\reservas.zip -Force
scp -i "C:\Users\Alant\Downloads\cactus123.pem" C:\Users\Alant\Downloads\reservas.zip ubuntu@<IP-PUBLICA-EC2>:/home/ubuntu/reservas.zip
```

```bash
unzip /home/ubuntu/reservas.zip -d /var/www/reservas
cd /var/www/reservas
```

Escribir `.env` directamente (no hace falta `cp` ni `nano`):

```bash
cat > .env <<'EOF'
APP_NAME="Reservas SOFT-04"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://<IP-PUBLICA-EC2>
APP_LOCALE=es
APP_KEY=

DB_CONNECTION=mysql
DB_HOST=<ENDPOINT-RDS>
DB_PORT=3306
DB_DATABASE=reservas
DB_USERNAME=admin
DB_PASSWORD="<PASSWORD-RDS>"

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID="<DEL-LAB>"
AWS_SECRET_ACCESS_KEY="<DEL-LAB>"
AWS_SESSION_TOKEN="<DEL-LAB>"
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET="<NOMBRE-DEL-BUCKET>"
EOF

php artisan key:generate
```

> `APP_KEY=` debe existir: `key:generate` la rellena, no la crea. Copia el `AWS_SESSION_TOKEN` completo (con `/`, `+` y `=`) en una sola línea; no lo cortes en los `/////`.

Finalizar:

```bash
cd /var/www/reservas
php artisan config:clear && php artisan cache:clear
php artisan migrate:fresh --seed --force
php artisan storage:link
php artisan config:cache
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

> Ejecuta todos los comandos Artisan como `ubuntu` y deja el `chown` a `www-data` al final; si cambias el dueño antes, `config:cache` no podrá escribir `storage/logs/laravel.log`. El aviso *The [public/storage] link already exists* es inofensivo. `migrate:fresh --seed` crea las tablas, sube las imágenes de los recursos y genera tres comprobantes PDF al bucket S3. Es la primera prueba integrada EC2 → RDS → S3.

## 8. Configurar Apache

```bash
sudo tee /etc/apache2/sites-available/reservas.conf > /dev/null <<'EOF'
<VirtualHost *:80>
    ServerName <IP-PUBLICA-EC2>
    DocumentRoot /var/www/reservas/public

    <Directory /var/www/reservas/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/reservas-error.log
    CustomLog ${APACHE_LOG_DIR}/reservas-access.log combined
</VirtualHost>
EOF

sudo a2ensite reservas.conf
sudo a2dissite 000-default.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
```

Abrir `http://<IP-PUBLICA-EC2>` desde el navegador.

## 9. Verificación de los tres servicios

| Servicio | Prueba | Evidencia |
|---|---|---|
| EC2 | La página carga y permite iniciar sesión. | Captura del navegador con la IP pública. |
| RDS | Al reservar, el folio aparece en la tabla; al recargar persiste. | Consulta en RDS o captura de "Mis reservas" desde otra sesión. |
| S3 | El enlace "Descargar comprobante (PDF en S3)" abre el PDF. | Captura del objeto `comprobantes/RES-....pdf` en el bucket y del PDF descargado. |

Comandos útiles en EC2:

```bash
php artisan tinker --execute 'print_r([App\Models\Reservation::count(), App\Models\Resource::count()]);'
tail -f storage/logs/laravel.log
```

> Si ya cambiaste el dueño a `www-data`, ejecuta estos comandos con `sudo -u www-data ...` o devuelve temporalmente `storage` a `ubuntu:ubuntu`.

También se puede verificar el bucket desde la consola AWS o con AWS CLI (`aws s3 ls s3://<bucket>/ --recursive`).

## 10. Guion de demostración (idéntico al local)

1. Iniciar sesión como `ana.torres@reservas.test`.
2. **Recursos → Disponibilidad**, filtrar por recurso y fecha; elegir una franja "Disponible".
3. Confirmar la reserva y copiar el folio.
4. Abrir una ventana de incógnita, iniciar sesión como `luis.ramirez@reservas.test` e intentar reservar la misma franja → mensaje *"Ese horario ya está reservado"*.
5. Volver a la primera sesión y cancelar la reserva.
6. En la segunda sesión reservar la misma franja → ahora se permite.
7. Recargar ambas páginas y mostrar que los estados persisten.
8. Descargar el comprobante PDF y mostrar el objeto en S3.
9. Entrar con `admin@reservas.test` a `/admin/reservas`, filtrar por estado/recurso/fecha.

## 11. Solución de problemas

| Síntoma | Causa probable | Acción |
|---|---|---|
| Error 500 al abrir | Permisos de `storage/` o `.env` sin `APP_KEY` | Repetir `chown`/`chmod` y `php artisan key:generate`. |
| Error de conexión a BD | Security group de RDS sin regla desde EC2, o endpoint incorrecto | Revisar `rds-reservas` y `DB_HOST`. |
| `AccessDenied` en S3 | Token de sesión vencido o bucket incorrecto | Actualizar credenciales del lab y `php artisan config:clear`. |
| "Vite manifest not found" | Assets no compilados | En EC2 no hace falta si se desplegó `public/build`; en local ejecutar `npm run build`. |
| La página queda en blanco | `APP_DEBUG=false` y error oculto | Revisar `storage/logs/laravel.log`. |
| `Group names may not be in the format sg-*` | El nombre del security group empieza con `sg-` | Renómbralo `ec2-reservas` / `rds-reservas`; `sg-...` es solo el ID. |
| `mysql-8.0.46 reached RDS end of standard support` | Motor 8.0 fuera de soporte | Crear RDS con MySQL 8.4.x; no activar `open-source-rds-extended-support`. |
| `Call to undefined function fake()` | Instalaste con `--no-dev` | `composer install --optimize-autoloader` (sin `--no-dev`). |
| `No APP_KEY variable was found` | Falta la línea en `.env` | Agregar `APP_KEY=` y ejecutar `php artisan key:generate`. |
| `bootstrap/cache directory must be present and writable` / `laravel.log Permission denied` | Carpetas faltantes o dueño equivocado | `mkdir -p` de `storage`/`bootstrap/cache`, `chown ubuntu:ubuntu` durante Artisan y `chown www-data` al final. |
| `You may not specify an IPv4 CIDR for an existing IPv6 CIDR rule` | Regla SSH creada como IPv6 | Borrar la regla IPv6 y crear una IPv4 con **My IP** / `<ip>/32`. |
| `Connection timed out` al hacer SSH | SG con IP vieja o subnet privada | Actualizar **My IP**, verificar IP pública y subnet con Internet Gateway. |
| Prompt de *authenticity of host* | Primera conexión SSH | Escribir `yes` si la huella coincide con la vista antes. |
| `Identity file ... not accessible` | Ruta relativa del `.pem` | Usar la ruta absoluta o hacer `cd` a la carpeta del key. |
| `The [public/storage] link already exists` | Enlace previo | Ignorar, o `rm -f public/storage && php artisan storage:link`. |

## 12. Control de costos y cierre

- Apagar (stop) la instancia EC2 y la instancia RDS al terminar la sesión de trabajo.
- No usar Multi-AZ ni read replicas.
- Mantener el bucket S3 con pocos objetos; si se generan muchos comprobantes de prueba, crear una regla de ciclo de vida para eliminarlos.
- Revisar el saldo del laboratorio (50 USD) en **AWS Details** antes de cerrar.
- Borrar credenciales del `.env` local si el equipo trabaja en una máquina compartida.
