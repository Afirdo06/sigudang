<#
  Setup satu kali untuk Gudang + portal SSO (folder sso/).
  Pemakaian:  .\setup.ps1
  Opsi:       .\setup.ps1 -DbUser root -DbPassword rahasia -DbGudang gudang -DbSso db_sso
  Syarat:     PHP 8.2+, Composer, dan MySQL yang sedang menyala (Laragon sudah cukup).
#>
param(
    [string]$DbGudang = 'gudang',
    [string]$DbSso = 'db_sso',
    [string]$DbUser = 'root',
    [string]$DbPassword = '',
    [string]$DbHost = '127.0.0.1',
    [int]$DbPort = 3306
)

$ErrorActionPreference = 'Stop'
$root = $PSScriptRoot
$sso = Join-Path $root 'sso'

function Need([string]$cmd, [string]$hint) {
    if (-not (Get-Command $cmd -ErrorAction SilentlyContinue)) { throw "$cmd tidak ditemukan. $hint" }
}
function Set-EnvValue([string]$file, [string]$key, [string]$value) {
    $text = [System.IO.File]::ReadAllText($file)
    $line = "$key=$value"
    if ($text -match "(?m)^$([regex]::Escape($key))=.*$") {
        $text = [regex]::Replace($text, "(?m)^$([regex]::Escape($key))=.*$", { param($m) $line })
    } else {
        $text = $text.TrimEnd() + "`r`n$line`r`n"
    }
    [System.IO.File]::WriteAllText($file, $text)
}
function Get-EnvValue([string]$file, [string]$key) {
    $m = Select-String -Path $file -Pattern "^$([regex]::Escape($key))=(.*)$" | Select-Object -First 1
    if ($m) { return $m.Matches[0].Groups[1].Value.Trim() } else { return '' }
}
function Step([string]$text) { Write-Host "`n==> $text" -ForegroundColor Cyan }
function Invoke-In([string]$dir, [scriptblock]$cmd, [string]$err) {
    Push-Location $dir
    try { & $cmd; if ($LASTEXITCODE -ne 0) { throw $err } } finally { Pop-Location }
}

Need php 'Pasang PHP 8.2+ atau pakai terminal Laragon.'
Need composer 'Pasang Composer dari getcomposer.org.'

foreach ($app in @($root, $sso)) {
    foreach ($d in 'storage\framework\cache\data', 'storage\framework\sessions', 'storage\framework\views', 'storage\logs', 'bootstrap\cache') {
        New-Item -ItemType Directory -Force -Path (Join-Path $app $d) | Out-Null
    }
}

Step 'Memasang dependensi Gudang'
Invoke-In $root { composer install --no-interaction --no-progress --prefer-dist --ignore-platform-req=ext-zip } "composer install Gudang gagal"
Step 'Memasang dependensi SSO'
Invoke-In $sso { composer install --no-interaction --no-progress --prefer-dist } "composer install SSO gagal"

Step 'Menyiapkan file .env'
foreach ($app in @($root, $sso)) {
    $env = Join-Path $app '.env'
    if (-not (Test-Path $env)) { Copy-Item (Join-Path $app '.env.example') $env }
    if (-not (Get-EnvValue $env 'APP_KEY')) { Push-Location $app; php artisan key:generate --force | Out-Null; Pop-Location }
    Set-EnvValue $env 'DB_HOST' $DbHost
    Set-EnvValue $env 'DB_PORT' "$DbPort"
    Set-EnvValue $env 'DB_USERNAME' $DbUser
    Set-EnvValue $env 'DB_PASSWORD' $DbPassword
}
$envG = Join-Path $root '.env'
$envS = Join-Path $sso '.env'
Set-EnvValue $envG 'DB_DATABASE' $DbGudang
Set-EnvValue $envS 'DB_DATABASE' $DbSso
# Gudang memakai kunci yang sama dengan SSO untuk membuka token login
Set-EnvValue $envG 'SSO_APP_KEY' (Get-EnvValue $envS 'APP_KEY')
Set-EnvValue $envG 'SSO_URL' 'http://localhost:8001'
Set-EnvValue $envG 'SSO_ONLY' 'true'

Step 'Membuat database'
foreach ($name in $DbGudang, $DbSso) {
    $env:SETUP_DB_PASS = $DbPassword
    php (Join-Path $root "buat-database.php") $DbHost "$DbPort" $DbUser $name
    if ($LASTEXITCODE -ne 0) { throw "Gagal membuat database $name. Pastikan MySQL menyala dan user/password benar." }
}


Step 'Migrasi dan data awal Gudang'
Invoke-In $root { php artisan config:clear | Out-Null; php artisan migrate --seed --force } "Migrasi Gudang gagal"
Step 'Migrasi dan data awal SSO'
Invoke-In $sso { php artisan config:clear | Out-Null; php artisan migrate --seed --force } "Migrasi SSO gagal"

Write-Host "`nSelesai. Jalankan semuanya dengan:  .\jalankan.ps1" -ForegroundColor Green
Write-Host 'Akun contoh (password: password123): admin@gudang.test, manajer@gudang.test, staf@gudang.test'
