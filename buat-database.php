<?php
// Dipanggil oleh setup.ps1: membuat database MySQL bila belum ada.
// Argumen: host port user nama-database. Password dibaca dari variabel lingkungan SETUP_DB_PASS.
[$script, $host, $port, $user, $name] = $argv + [null, "127.0.0.1", "3306", "root", ""];
$pass = (string) getenv("SETUP_DB_PASS");

if (! preg_match('/^[A-Za-z0-9_]+$/', (string) $name)) {
    fwrite(STDERR, "Nama database tidak valid.\n");
    exit(1);
}

try {
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database $name siap.\n";
} catch (PDOException $e) {
    fwrite(STDERR, 'Gagal terhubung ke MySQL: '.$e->getMessage()."\n");
    exit(1);
}
