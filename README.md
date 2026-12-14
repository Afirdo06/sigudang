# SiGudang

Sistem pencatatan bahan masuk dan keluar. Dibuat dengan Laravel dan MySQL.

## Role
- **Staf Gudang**: mencatat bahan masuk dan keluar.
- **Manajer**: menyetujui atau menolak transaksi, melihat log aktivitas.

## Aturan
- Stok berubah setelah transaksi disetujui manajer.
- Stok tidak boleh minus.
- Akun tidak bisa didaftarkan sendiri.

## Menjalankan
Buat database MySQL bernama `gudang`, lalu:

```
git clone https://github.com/Afirdo06/sigudang.git
cd sigudang
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Akun percobaan ada di `database/seeders/DatabaseSeeder.php`.
