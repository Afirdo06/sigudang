<#
  Menyalakan Gudang (port 8000) dan portal SSO (port 8001).
  Pemakaian:  .\jalankan.ps1          menyalakan dan membuka browser
              .\jalankan.ps1 -Stop    mematikan keduanya
#>
param([switch]$Stop)

$ErrorActionPreference = 'Stop'
$root = $PSScriptRoot

if ($Stop) {
    foreach ($port in 8000, 8001) {
        Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction SilentlyContinue |
            ForEach-Object { Stop-Process -Id $_.OwningProcess -Force -ErrorAction SilentlyContinue }
    }
    Write-Host 'Server Gudang dan SSO dimatikan.'
    return
}

if (-not (Test-Path (Join-Path $root '.env'))) { throw 'Belum ada .env. Jalankan dulu: .\setup.ps1' }

Start-Process php -ArgumentList 'artisan', 'serve', '--host=127.0.0.1', '--port=8000' -WorkingDirectory $root -WindowStyle Hidden
Start-Process php -ArgumentList 'artisan', 'serve', '--port=8001' -WorkingDirectory (Join-Path $root 'sso') -WindowStyle Hidden
Start-Sleep -Seconds 3

Write-Host 'Gudang : http://127.0.0.1:8000  (buka ini, nanti diarahkan ke SSO)'
Write-Host 'SSO    : http://localhost:8001'
Write-Host 'Akun   : staf@gudang.test / manajer@gudang.test / admin@gudang.test, password: password123'
Write-Host 'Matikan: .\jalankan.ps1 -Stop'
Start-Process 'http://127.0.0.1:8000'
