# My Sweet Love — laboratorio de comercio electrónico

Base funcional de una tienda de regalos románticos personalizables. Las fases 1 a 6 se han validado con productos ficticios, pago con tarjeta en Stripe test y entrega simulada.

## Entorno local

- PrestaShop 9.1.3, MariaDB 10.11 y Mailpit mediante Docker Compose.
- `modules/regalos/`: personalización de regalos, suplemento de fotografía y comprobaciones de Stripe Checkout.
- `modules/regalosenvios/`: calendario de entrega, validación de pedido y control de concurrencia del inventario.
- `scripts/`: configuración del catálogo, personalización, transportistas, direcciones y listener de webhooks de Stripe.
- [CONTEXTO.md](CONTEXTO.md): decisiones técnicas, historial de desarrollo y resultados de pruebas para continuar con Claude o Codex.

## Arrancar el laboratorio

Requiere Docker Desktop con Docker Compose. Desde la raíz del proyecto, en PowerShell:

```powershell
Copy-Item .env.example .env
```

Completa los valores de contraseña del archivo `.env`. En una instalación nueva debe inicializarse PrestaShop una vez (activar `PS_INSTALL_AUTO=1` durante la instalación y configurar `PS_INSTALL_AUTO=0` después). Si ya tienes los volúmenes del laboratorio, conserva tu archivo `.env` y la configuración actual.

```powershell
docker compose config --quiet
docker compose up -d
```

- Tienda: http://127.0.0.1:8081/
- Administración: http://127.0.0.1:8081/admin-dev/
- Correo de prueba: http://127.0.0.1:8025/

En una instalación limpia, tras instalar PrestaShop sin datos de demostración, se puede preparar el catálogo de prueba y los módulos propios mediante los siguientes comandos. Los scripts están destinados únicamente al laboratorio inicial, ya que el catálogo de prueba reinicializa las cantidades.

```powershell
Get-Content -Raw scripts/seed-catalog.php | docker compose exec -T --user www-data prestashop php
Get-Content -Raw scripts/configure-customizations.php | docker compose exec -T --user www-data prestashop php
Get-Content -Raw scripts/configure-addresses.php | docker compose exec -T --user www-data prestashop php
Get-Content -Raw scripts/configure-carriers.php | docker compose exec -T --user www-data prestashop php
docker compose exec -T --user www-data prestashop php bin/console prestashop:module install regalos --env=prod --no-interaction
docker compose exec -T --user www-data prestashop php bin/console prestashop:module install regalosenvios --env=prod --no-interaction
```

Para probar pagos, instala el módulo oficial `stripe_official` 3.7.5 desde su distribución original y configura una cuenta de Stripe en modo test. El procedimiento y las opciones de checkout verificadas se detallan en la fase 5 del documento de contexto. Con Stripe configurado en test, inicia el listener local:

```powershell
.\scripts\stripe-webhooks.ps1 -Action Start
.\scripts\stripe-webhooks.ps1 -Action Status
.\scripts\stripe-webhooks.ps1 -Action Stop
```

## Datos y referencias locales

Los volúmenes de Docker conservan los pedidos, usuarios, imágenes y configuración del laboratorio. El repositorio contiene el código y los archivos de configuración reproducibles. Las credenciales, copias de seguridad y materiales visuales de referencia permanecen en local.

La fase 7 aborda la infraestructura y los servicios comerciales reales. La fase 8 desarrolla el diseño mobile first sobre estas funcionalidades.

## Entorno de staging en Linux

La copia de la tienda está desplegada en Clouding en `/opt/lovemestaging`. Se restauraron los archivos y la base de datos del laboratorio y se generaron nuevas contraseñas de base de datos y administración. La copia contiene los 3 productos, 14 pedidos de prueba y 42 personalizaciones del origen, con los módulos `regalos` 0.2.5, `regalosenvios` 0.2.1 y `stripe_official` 3.7.5 activos. La configuración de acceso se conserva en `/opt/lovemestaging/.env.staging` en el servidor.

La tienda y el panel de administración responden correctamente con HTTP 200 en `https://loveme-staging.nolo.be`. Caddy gestiona el certificado HTTPS y exige autenticación HTTP para acceder a la tienda y al panel. El usuario y la contraseña de acceso web se conservan en `/opt/lovemestaging/.staging-access`, con permisos restringidos. Mailpit sigue accesible únicamente por túnel SSH. Las integraciones de pago y correo deberán validarse en staging antes del lanzamiento.

Para gestionar el despliegue actual desde el servidor, incluye la configuración adicional de HTTPS:

```bash
cd /opt/lovemestaging
docker compose --env-file .env.staging -f compose.yaml -f compose.staging.yaml -f compose.staging-https.yaml ps
```

### Instalación nueva de staging

En el servidor con Docker Engine y Docker Compose, desde la raíz de la copia del proyecto:

```bash
cp .env.staging.example .env.staging
chmod 600 .env.staging
```

Completa `.env.staging` con credenciales propias y seguras para la base de datos y la administración. Conserva `STAGING_DOMAIN=127.0.0.1:8082` mientras se acceda mediante un túnel SSH. El dominio público y HTTPS se configurarán cuando estén definidos.

```bash
docker compose --env-file .env.staging -f compose.yaml -f compose.staging.yaml config --quiet
PS_INSTALL_AUTO=1 docker compose --env-file .env.staging -f compose.yaml -f compose.staging.yaml up -d
```

El segundo comando inicializa una instalación nueva. Una vez completada la instalación, aplica la configuración normal con `PS_INSTALL_AUTO=0` en `.env.staging`:

```bash
docker compose --env-file .env.staging -f compose.yaml -f compose.staging.yaml up -d
docker compose --env-file .env.staging -f compose.yaml -f compose.staging.yaml ps
```

Para acceder desde Windows, establece un túnel SSH, sustituyendo la ruta de la clave y la IP por las correspondientes al servidor:

```powershell
ssh -N -L 8082:127.0.0.1:8082 -L 8026:127.0.0.1:8026 -i RUTA_CLAVE.pem root@IP_SERVIDOR
```

- Tienda de staging: http://127.0.0.1:8082/
- Administración: http://127.0.0.1:8082/admin-dev/ (o el valor de `PS_FOLDER_ADMIN`).
- Correo de prueba: http://127.0.0.1:8026/

Los datos se guardan en volúmenes dedicados a staging. Para una instalación nueva, utiliza los scripts de preparación del catálogo y los módulos descritos en el apartado del laboratorio, aplicando los mismos argumentos `--env-file` y `-f` a cada comando `docker compose`.
