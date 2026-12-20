param(
    [Parameter(Mandatory = $true)]
    [ValidateSet('Start', 'Stop', 'Status', 'Probe')]
    [string] $Action
)

$listener = 'regalos-stripe-cli'
$image = 'stripe/stripe-cli@sha256:06cd14c5758daa6f7b5155b911a8d7b6c0499d069fdad5f3a05a6e4d11779585' # 1.57.0
$endpoint = 'http://prestashop/index.php?fc=module&module=stripe_official&controller=webhook'
$events = @(
    'charge.refunded', 'charge.captured', 'charge.succeeded',
    'charge.failed', 'charge.expired', 'charge.dispute.created',
    'payment_intent.canceled', 'payment_intent.succeeded', 'payment_intent.payment_failed',
    'checkout.session.expired'
) -join ','

Push-Location (Split-Path -Parent $PSScriptRoot)
try {
    $running = @(docker ps --format '{{.Names}}')
    if ($LASTEXITCODE -ne 0) { throw 'No se puede acceder a Docker.' }

    if ($Action -eq 'Stop') {
        if ($running -contains $listener) { docker stop $listener | Out-Null }
        if ($LASTEXITCODE -ne 0) { throw 'No se ha podido detener el listener.' }
        Write-Output 'Listener de regalos detenido.'
        return
    }

    if ($Action -eq 'Status') {
        if ($running -notcontains $listener) { Write-Output 'Listener detenido.'; return }
        $logs = docker logs $listener 2>&1 | Out-String
        Write-Output ('Listener activo. Conectado a Stripe: ' + ($logs -match 'Ready!'))
        $logs -split "`n" | Where-Object { $_ -match '--> |<-- ' } | ForEach-Object {
            $_ -replace '(?:whsec_|sk_test_|rk_test_)[A-Za-z0-9_]+', '[oculto]'
        }
        return
    }

    # La cuenta de pruebas es compartida. El módulo oficial puede buscar por id_cart.
    if ($running -contains 'prestashop-lab-prestashop-1') {
        throw 'El laboratorio de la farmacia está activo. Detén su tienda antes de utilizar esta cuenta compartida.'
    }

    if ($Action -eq 'Probe') {
        if ($running -notcontains $listener) { throw 'Inicia primero el listener.' }
        docker exec $listener /bin/stripe trigger payment_intent.canceled
        if ($LASTEXITCODE -ne 0) { throw 'No se pudo generar el evento de prueba.' }
        return
    }

    if ($running -contains $listener) { throw 'El listener ya está activo. Usa Status o Stop.' }

    # Recupera la clave de la configuración local únicamente en memoria.
    $readKeyCode = @'
<?php
require '/var/www/html/config/config.inc.php';
$module = Module::getInstanceByName('stripe_official');
$key = (string) Stripe_official::getSecretKey();
if ((int) Configuration::get('STRIPE_MODE') !== 1 || Configuration::get('STRIPE_WEBHOOK_ID') || !preg_match('/^sk_test_[A-Za-z0-9_]+$/D', $key)) {
    exit(2);
}
echo $key;
'@
    $testKey = ($readKeyCode | docker compose exec -T --user www-data prestashop php | Out-String).Trim()
    if ($LASTEXITCODE -ne 0 -or $testKey -notmatch '^sk_test_[A-Za-z0-9_]+$') {
        throw 'La tienda debe estar conectada en modo test y sin un webhook público registrado.'
    }

    $previousKey = $env:STRIPE_API_KEY
    $previousDevice = $env:STRIPE_DEVICE_NAME
    try {
        $env:STRIPE_API_KEY = $testKey
        $env:STRIPE_DEVICE_NAME = 'regalos-lab-webhooks'
        docker run -d --rm --name $listener --network regalos-lab_default `
            --env STRIPE_API_KEY --env STRIPE_DEVICE_NAME $image listen `
            --events $events --forward-to $endpoint --headers 'Host:127.0.0.1:8081' | Out-Null
        if ($LASTEXITCODE -ne 0) { throw 'No se pudo iniciar el listener.' }
    } finally {
        $env:STRIPE_API_KEY = $previousKey
        $env:STRIPE_DEVICE_NAME = $previousDevice
        $testKey = $null
    }

    try {
        $signingSecret = $null
        for ($attempt = 0; $attempt -lt 30; $attempt++) {
            $logs = docker logs $listener 2>&1 | Out-String
            $match = [regex]::Match($logs, 'whsec_[A-Za-z0-9_]+')
            if ($logs -match 'Ready!' -and $match.Success) {
                $signingSecret = $match.Value
                break
            }
            Start-Sleep -Seconds 1
        }
        if (!$signingSecret) { throw 'Stripe CLI no confirmó la conexión.' }

        # Guarda el secreto de firma del listener en el campo que lee el módulo oficial.
        $saveSecretCode = @'
<?php
require '/var/www/html/config/config.inc.php';
$module = Module::getInstanceByName('stripe_official');
$group = Stripe_official::getShopGroupIdContext();
$shop = Stripe_official::getShopIdContext();
$secret = '__SIGNING_SECRET__';
if ((int) Configuration::get('STRIPE_MODE') !== 1 || Configuration::get('STRIPE_WEBHOOK_ID')) { exit(2); }
$ok = Configuration::updateValue('STRIPE_WEBHOOK_SIGNATURE', $secret, false, $group, $shop);
$stored = (string) Configuration::get('STRIPE_WEBHOOK_SIGNATURE', null, $group, $shop);
if (!$ok || !hash_equals($secret, $stored)) { exit(3); }
echo "Secreto de firma guardado.\n";
'@
        $saveSecretCode.Replace('__SIGNING_SECRET__', $signingSecret) | docker compose exec -T --user www-data prestashop php
        if ($LASTEXITCODE -ne 0) { throw 'No se pudo guardar el secreto de firma.' }
        Write-Output 'Listener de pruebas conectado y preparado para los diez tipos de evento.'
    } catch {
        docker stop $listener | Out-Null
        throw
    } finally {
        $signingSecret = $null
        $logs = $null
        $match = $null
    }
} finally {
    Pop-Location
}
