# Tugas: membuat role Admin

Aplikasi saat ini hanya punya role **Staf Gudang** dan **Manajer**.

## Yang perlu dibuat
1. **Kelola data bahan** (`/bahan`): lihat, tambah, ubah kode, nama, satuan, stok minimum. Tabel `materials`.
2. **Kelola pengguna** (`/pengguna`): ubah role dan status aktif saja. Akun tidak dibuat dari aplikasi.
   Admin tidak boleh menonaktifkan atau mengubah role akunnya sendiri.
3. **Log aktivitas** (`/log`): admin juga boleh membukanya.
4. Catat setiap perubahan dengan `ActivityLog::record(...)`.

## Titik sambung
| Bagian | File |
|---|---|
| Daftar role | `config/gudang.php` (tambahkan `'admin' => 'Admin'`) |
| Rute | `routes/web.php` (pakai middleware `role:admin`) |
| Menu | `resources/views/layout.blade.php` |
| Akun percobaan | `database/seeders/DatabaseSeeder.php` |
| Impor akun asli | `app/Console/Commands/ImportAccounts.php` (dulu super admin SSO menjadi admin) |
| Tes | `tests/Feature` |

Kolom `users.role` di database **sudah** menerima nilai `admin`, jadi tidak perlu migrasi.

## Cek hasil
```
php artisan test
```

## Cara menjalankan (pertama kali)
Buat database MySQL bernama `gudang`, lalu:

```
git clone <alamat-repo>
cd <folder-repo>
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Cara kerja dengan branch
```
git checkout -b fitur-admin
git add .
git commit -m "Tambah role admin"
git push -u origin fitur-admin
```
Setelah itu buat Pull Request ke `main` di GitHub.
