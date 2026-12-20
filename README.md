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
