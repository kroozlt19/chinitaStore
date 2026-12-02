# Inicia una instancia MySQL aislada para el desarrollo de Chinita Store.
# Uso: powershell -ExecutionPolicy Bypass -File scripts\start-dev-db.ps1
#
# Requiere MySQL (XAMPP) instalado en C:\xampp\mysql y un directorio de datos
# inicializado en C:\chinitaStore-devdb2\data.

param(
    [string]$MysqlBin = 'C:\xampp\mysql\bin\mysqld.exe',
    [string]$DataDir = 'C:\chinitaStore-devdb2\data',
    [int]$Port = 3307
)

if (-not (Test-Path $MysqlBin)) {
    Write-Error "No se encontró mysqld en $MysqlBin"
    exit 1
}

if (-not (Test-Path $DataDir)) {
    Write-Error "No se encontró el directorio de datos en $DataDir"
    exit 1
}

$running = Get-NetTCPConnection -LocalPort $Port -State Listen -ErrorAction SilentlyContinue
if ($running) {
    Write-Host "MySQL ya está escuchando en el puerto $Port."
    exit 0
}

Start-Process $MysqlBin -ArgumentList @(
    '--no-defaults',
    "--datadir=$DataDir",
    "--port=$Port",
    '--bind-address=127.0.0.1',
    '--innodb-use-native-aio=0',
    '--innodb-flush-log-at-trx-commit=0',
    '--innodb-flush-method=normal',
    '--innodb-doublewrite=0',
    '--innodb-buffer-pool-size=64M'
) -WindowStyle Hidden

Write-Host "MySQL iniciado en 127.0.0.1:$Port (datadir: $DataDir)"
