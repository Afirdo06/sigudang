# SiGudang

Sistem pencatatan bahan masuk dan keluar. Dibuat dengan Laravel, MySQL, dan Bootstrap 5 (tampilan responsif untuk HP, tablet, dan desktop).

Repo ini berisi dua aplikasi yang dipakai bersama:

| Folder | Isi | Alamat |
|---|---|---|
| `/` (akar) | **Gudang**, aplikasi utama | http://127.0.0.1:8000 |
| `sso/` | **Portal SSO** untuk login satu pintu | http://localhost:8001 |

## Role
- **Admin**: mengelola pengguna dan bahan, serta melihat log aktivitas.
- **Manajer**: menyetujui atau menolak transaksi, melihat log aktivitas.
- **Staf Gudang**: mencatat bahan masuk dan keluar.

## Aturan
- Stok berubah setelah transaksi disetujui manajer.
- Stok tidak boleh minus.
- Akun tidak bisa didaftarkan sendiri.
- Role diatur di Gudang. SSO hanya mengirim email, dan Gudang mencocokkannya dengan akun yang ada.

## Laporan & Ekspor Transaksi (PDF / Excel)
Menu **Transaksi** (`/transaksi`) dilengkapi filter laporan menyeluruh dan ekspor dokumen sesuai filter aktif:
- **Filter Lengkap**: pencarian kata kunci (ID, kode/nama bahan, supplier/tujuan, nomor batch, keterangan, nama penginput), rentang tanggal (`Dari Tanggal` s/d `Sampai Tanggal`), jenis (`Bahan Masuk` / `Bahan Keluar`), plant, bahan baku, status (`Menunggu` / `Disetujui` / `Ditolak`), serta filter pengguna penginput (untuk Manajer & Admin; Staf otomatis hanya melihat dan mengekspor transaksinya sendiri).
- **Ringkasan Laporan**: kartu ringkasan total transaksi, total kuantitas masuk, total kuantitas keluar, dan jumlah transaksi menunggu yang otomatis mengikuti filter aktif.
- **Export PDF & Excel**:
  - **Export PDF** (`/transaksi/export/pdf`): menghasilkan laporan PDF ukuran A4 Landscape lengkap dengan kop PT Dunia Kimia Jaya, info filter aktif, ringkasan kuantitas, dan rincian persetujuan.
  - **Export Excel** (`/transaksi/export/excel`): menghasilkan file spreadsheet `.xlsx` siap olah dengan header tabel, info filter aktif, format angka, dan lebar kolom otomatis.
  - Setiap aktivitas ekspor laporan otomatis dicatat ke dalam **Log Aktivitas**.

## Menjalankan (Gudang + SSO sekaligus)
Syarat: PHP 8.2 atau lebih baru, Composer, dan MySQL yang menyala (Laragon sudah cukup). Jalankan di PowerShell:

```powershell
git clone https://github.com/Afirdo06/sigudang.git
cd sigudang
git checkout fitur/sso-bootstrap   # sampai branch ini digabung ke main
.\setup.ps1
.\jalankan.ps1
```

`setup.ps1` melakukan semuanya sekali jalan: memasang dependensi Gudang dan SSO, membuat file `.env`, membuat database `gudang` dan `db_sso`, menyambungkan kunci SSO, lalu mengisi data awal. Jika MySQL memakai user atau password lain:

```powershell
.\setup.ps1 -DbUser root -DbPassword rahasia
```

`jalankan.ps1` menyalakan kedua server dan membuka browser. Untuk mematikannya: `.\jalankan.ps1 -Stop`.

## Cara login
1. Buka http://127.0.0.1:8000. Gudang langsung mengarahkan ke halaman login SSO.
2. Login di SSO dengan salah satu akun contoh (password `password123`):
   - `staf@gudang.test`
   - `manajer@gudang.test`
   - `admin@gudang.test` (super admin, melihat semua menu portal)
3. Portal menampilkan menu sesuai hak akses. Staf dan manajer hanya melihat **Gudang**. Klik untuk masuk.

Akun contoh dibuat oleh `database/seeders/DatabaseSeeder.php` (Gudang) dan `sso/database/seeders/LokalSeeder.php` (SSO) dengan email yang sama. Jika ingin menambah pengguna, buat akunnya di kedua tempat dengan email yang sama.

## Pengaturan SSO di `.env` Gudang
`setup.ps1` mengisi ini otomatis:

```
SSO_URL=http://localhost:8001   # alamat portal SSO
SSO_APP_KEY=base64:...          # harus sama dengan APP_KEY di sso/.env
SSO_ONLY=true                   # login email dan password dimatikan
```

- `SSO_ONLY=false`: halaman login Gudang tampil dengan form email dan password, plus tombol SSO.
- `SSO_URL` kosong: tombol SSO tidak muncul.
- `SSO_APP_KEY` kosong: SSO nonaktif.
- Setelah mengubah `.env`, jalankan `php artisan config:clear`.

Token SSO dienkripsi, berlaku singkat, dan hanya bisa dipakai sekali. Role dari token diabaikan.

## Menjalankan manual (tanpa skrip)
Gudang saja, tanpa SSO:

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Portal SSO ada di `sso/` dengan langkah yang sama (`cd sso`, lalu `php artisan serve --port=8001`). Aplikasi **Gudang** di portal SSO diarahkan ke `http://127.0.0.1:8000/sso-login`, jadi jalankan Gudang di port 8000.

## Tes
```
php artisan test
```

## Catatan
Data di `sso/` hanya akun contoh. Portal SSO ini untuk demo lokal, bukan salinan data karyawan yang sebenarnya.
