# Starts FoodBridge's own MySQL on port 3307, separate from any other MySQL on this PC.
$base = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64'
$data = "$env:LOCALAPPDATA\FoodBridge\mysql-data"

if (Get-NetTCPConnection -LocalPort 3307 -State Listen -ErrorAction SilentlyContinue) {
    Write-Host 'FoodBridge database is already running on port 3307.'
    exit 0
}
if (-not (Test-Path "$data\mysql")) {
    New-Item -ItemType Directory -Force (Split-Path $data) | Out-Null
    & "$base\bin\mysqld.exe" --no-defaults --initialize-insecure "--basedir=$base" "--datadir=$data"
}
Start-Process "$base\bin\mysqld.exe" -WindowStyle Hidden -ArgumentList '--no-defaults', "--basedir=$base", "`"--datadir=$data`"", '--port=3307', '--bind-address=127.0.0.1', '--mysqlx=OFF'
for ($i = 0; $i -lt 60; $i++) {
    if (Get-NetTCPConnection -LocalPort 3307 -State Listen -ErrorAction SilentlyContinue) {
        Write-Host 'FoodBridge database started on port 3307.'
        exit 0
    }
    Start-Sleep -Milliseconds 500
}
Write-Host "Database did not start. Check the .err file in $data"
exit 1
