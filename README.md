# SiGudang

Sistem pencatatan bahan masuk dan keluar. Dibuat dengan Laravel dan MySQL.

## Role
- **Staf Gudang**: mencatat bahan masuk dan keluar.
- **Manajer**: menyetujui atau menolak transaksi, melihat log aktivitas.
- **Admin**: belum dibuat, lihat [TUGAS-ADMIN.md](TUGAS-ADMIN.md).

## Aturan
- Stok berubah setelah transaksi disetujui manajer.
- Stok tidak boleh minus.
- Akun tidak bisa didaftarkan sendiri.

## Menjalankan
Cara menjalankan dan cara kerja dengan branch ada di [TUGAS-ADMIN.md](TUGAS-ADMIN.md).
Akun percobaan ada di `database/seeders/DatabaseSeeder.php`.
