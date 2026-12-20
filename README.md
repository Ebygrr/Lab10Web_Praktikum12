# Lab10Web - Pengembangan Praktikum 12

Project ini merupakan pengembangan dari base project Praktikum 10. Struktur CRUD Artikel/Kategori, class `Database`, class `Form`, dan front controller tetap dipakai. Praktikum 12 menambahkan REST API, JSON, Fetch/AJAX, halaman demo, serta autentikasi session untuk melindungi endpoint yang mengubah data.

> Gunakan project yang sama. Jangan membuat database atau aplikasi baru. Fitur Praktikum 10 tetap tersedia.

## 1. Isi pengembangan Praktikum 12

- `api/artikel.php`: endpoint JSON untuk GET, POST, PUT, PATCH, dan DELETE.
- `assets/js/artikel-api.js`: Fetch API untuk mengambil, menambah, mengubah, dan menghapus data tanpa reload halaman.
- `module/artikel/api-demo.php`: halaman demo integrasi API.
- `class/Auth.php` dan `module/auth/`: login/logout berbasis PHP session.
- `database/praktikum12_auth.sql`: tabel akun autentikasi dan akun demo.
- `class/Database.php`: method publik untuk operasi artikel API; koneksi `$conn` tetap `protected`.
- `.htaccess`: URL rewrite ke front controller serta akses langsung ke file API dan asset.

### Catatan tentang autentikasi Praktikum 11

ZIP base yang diberikan belum memiliki `class/Auth.php`, modul login, atau tabel akun dengan password. Karena itu, project ini menambahkan autentikasi session sederhana yang kompatibel dengan pola `$_SESSION['user']` pada modul Praktikum 12. Akun API disimpan di tabel `api_users`, terpisah dari tabel `users` latihan Praktikum 10 agar data latihan sebelumnya tidak berubah.

## 2. Kebutuhan

- PHP 8.0+ dengan ekstensi `mysqli` dan `mbstring` aktif.
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All`.
- MySQL/MariaDB.
- XAMPP atau Laragon, browser, dan VS Code.

## 3. Cara memasang dan menjalankan (XAMPP)

1. Ekstrak ZIP ini ke folder `htdocs` XAMPP. Pastikan hasil akhirnya seperti berikut:

   `C:\xampp\htdocs\Lab10Web\index.php`

2. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, lalu import file `Lab10Web/database/latihan_oop.sql`.
5. Setelah itu, import file `Lab10Web/database/praktikum12_auth.sql`. Urutannya penting karena file kedua memakai database `latihan_oop`.
6. Periksa `config.php`. Pengaturan bawaan untuk XAMPP standar:

   ```php
   return [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "latihan_oop",
       "base_url" => "/Lab10Web",
   ];
   ```

   Sesuaikan username/password MySQL bila konfigurasi lokal berbeda.

7. Pastikan `mod_rewrite` aktif. Pada XAMPP standar, modul ini biasanya sudah aktif. Jika URL `/artikel/index` menghasilkan 404, periksa `httpd.conf` dan pastikan direktori `htdocs` mengizinkan `AllowOverride All`.
8. Buka aplikasi:

   - Halaman utama: `http://localhost/Lab10Web/`
   - Demo API: `http://localhost/Lab10Web/artikel/api-demo`
   - Login: `http://localhost/Lab10Web/auth/login`
   - Endpoint JSON: `http://localhost/Lab10Web/api/artikel.php`

### Jika menggunakan Laragon

Ekstrak folder `Lab10Web` ke `C:\laragon\www\Lab10Web`, jalankan Apache/Nginx dan MySQL sesuai konfigurasi Laragon. Untuk Laragon, gunakan Apache agar aturan `.htaccess` berjalan. Jika memakai alamat virtual host, sesuaikan `base_url` pada `config.php` dan `RewriteBase` pada `.htaccess`.

## 4. Akun demo Praktikum 12

Gunakan akun berikut untuk mencoba request yang mengubah data:

| Field | Nilai |
|---|---|
| Email | `admin@lab10web.test` |
| Password | `praktikum12` |

Login melalui menu **Akun > Login**. Setelah berhasil, buka **Artikel > Demo REST API**. Untuk server publik, segera ganti password demo dan jangan memakai kredensial contoh.

## 5. Cara menguji Praktikum 12

1. Buka halaman **Demo REST API**. Daftar artikel diambil dari endpoint GET menggunakan Fetch.
2. Sebelum login, coba submit form. Server seharusnya menolak operasi POST dengan status **401 Unauthorized** dan menampilkan pesan JSON di halaman.
3. Login menggunakan akun demo.
4. Tambahkan artikel lewat form. Data dikirim sebagai JSON dengan method POST tanpa reload seluruh halaman.
5. Ubah salah satu artikel menggunakan tombol **Ubah (PUT)**.
6. Hapus artikel menggunakan tombol **Hapus (DELETE)**.
7. Untuk memeriksa PATCH, ikuti contoh cURL di bawah atau gunakan Postman/Thunder Client.
8. Periksa tabel `artikel` di phpMyAdmin untuk memastikan perubahan tersimpan.

## 6. Dokumentasi endpoint

Base URL:

`http://localhost/Lab10Web/api/artikel.php`

Semua respons memiliki `Content-Type: application/json; charset=utf-8` dan bentuk umum `success` serta `message`/`data`.

| Method | URL | Fungsi | Login |
|---|---|---|---|
| GET | `/api/artikel.php` | Mengambil semua artikel | Tidak |
| GET | `/api/artikel.php?id=1` | Mengambil satu artikel | Tidak |
| POST | `/api/artikel.php` | Menambahkan artikel | Ya |
| PUT | `/api/artikel.php?id=1` | Mengganti judul dan isi artikel | Ya |
| PATCH | `/api/artikel.php?id=1` | Mengubah judul atau isi artikel | Ya |
| DELETE | `/api/artikel.php?id=1` | Menghapus artikel | Ya |

### Contoh body JSON

POST atau PUT (kedua field wajib):

```json
{
  "judul": "Belajar REST API",
  "isi": "Mencoba Fetch API dan JSON pada PHP."
}
```

PATCH (cukup kirim bagian yang ingin diubah):

```json
{
  "judul": "Judul artikel yang diperbarui"
}
```

### Contoh respons

GET berhasil:

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "judul": "Pengenalan PHP OOP",
      "isi": "Class adalah cetak biru dari object."
    }
  ]
}
```

POST berhasil menggunakan status HTTP `201 Created`:

```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan.",
  "id": 3
}
```

### Header untuk request yang mengubah data

Request POST/PUT/PATCH/DELETE wajib membawa:

- `Content-Type: application/json` (untuk method dengan body JSON).
- `X-CSRF-Token: <token-session>`.
- Cookie session dari login.

Token CSRF dibuat di halaman demo dan dikirim otomatis oleh JavaScript Fetch. Saat menguji lewat Postman/cURL, login terlebih dahulu dan kirim cookie session serta token CSRF dari halaman demo. Jangan menghapus perlindungan ini hanya untuk membuat request berhasil.

### Contoh uji PATCH dengan cURL

Contoh berikut adalah pola request. Ganti `COOKIE_SESSION` dan `TOKEN_CSRF` dengan nilai session/token dari browser setelah login:

```bash
curl -X PATCH "http://localhost/Lab10Web/api/artikel.php?id=1" \
  -H "Content-Type: application/json" \
  -H "X-CSRF-Token: TOKEN_CSRF" \
  -b "PHPSESSID=COOKIE_SESSION" \
  -d '{"judul":"Judul hasil PATCH"}'
```

## 7. Status HTTP yang digunakan

| Status | Keterangan |
|---|---|
| 200 | GET/PUT/PATCH/DELETE berhasil |
| 201 | Artikel berhasil dibuat melalui POST |
| 400 | JSON, ID, atau input tidak valid |
| 401 | Pengguna belum login |
| 403 | Token CSRF tidak valid |
| 404 | Artikel tidak ditemukan |
| 405 | HTTP method tidak didukung |
| 500 | Kesalahan server/database; detail teknis dicatat di error log |

## 8. Struktur project

```text
Lab10Web/
├── .htaccess
├── README.md
├── config.php
├── index.php
├── api/
│   └── artikel.php
├── assets/
│   ├── style.css
│   └── js/
│       └── artikel-api.js
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── database/
│   ├── latihan_oop.sql
│   └── praktikum12_auth.sql
├── module/
│   ├── artikel/
│   │   ├── api-demo.php
│   │   ├── _form.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/
│   │   ├── login.php
│   │   └── logout.php
│   └── kategori/
│       ├── _form.php
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

File latihan Praktikum 10 lainnya (`mobil.php`, `mahasiswa.php`, `produk.php`, `form_input.php`, `db_test.php`, dan `simpan_user.php`) tetap disertakan.

## 9. Pengujian dan debugging

- **Browser > DevTools > Network**: periksa URL, method, status, request payload, response JSON, dan waktu request.
- **Browser > DevTools > Console**: periksa error JavaScript.
- **phpMyAdmin**: periksa tabel `artikel` dan `api_users`.
- **PHP/Apache error log**: periksa detail error server; API hanya mengirim pesan umum ke browser.
- Pastikan URL tidak mengarah ke `/Lab10Web-main`. Nama folder project yang dipakai adalah `Lab10Web`.

### Jika terjadi kendala

- `404` untuk route seperti `/artikel/api-demo`: cek Apache `mod_rewrite`, `AllowOverride All`, dan `RewriteBase`.
- `Access denied`/koneksi gagal: cek service MySQL dan kredensial di `config.php`.
- Tabel `api_users` tidak ditemukan: import `database/praktikum12_auth.sql` setelah `latihan_oop.sql`.
- `401 Unauthorized`: login terlebih dahulu untuk operasi tulis.
- `403 CSRF`: refresh halaman demo dan coba ulang; token akan dibuat kembali oleh server.
- JavaScript tidak termuat: cek request `assets/js/artikel-api.js` pada tab Network.

## 10. Keamanan dasar yang diterapkan

- Validasi input pada server; validasi JavaScript hanya membantu pengguna.
- Prepared statement untuk input database.
- Respons JSON dengan status HTTP yang sesuai.
- Akses operasi tulis dibatasi oleh session login.
- Request yang mengubah data wajib menyertakan token CSRF.
- Konten artikel ditampilkan menggunakan `textContent`, bukan HTML mentah.
- Password akun demo disimpan dalam bentuk hash.
- Detail exception/database tidak dikirim ke browser.

## 11. Catatan untuk laporan

Sertakan screenshot:

1. Endpoint GET yang menampilkan JSON.
2. Halaman demo saat data dimuat dengan Fetch.
3. Tab Network untuk request GET dan POST.
4. Penolakan POST saat belum login (401).
5. POST berhasil setelah login (201) dan data terlihat pada database.
6. Uji input kosong (400), serta uji PUT/PATCH/DELETE jika dilakukan.

Jelaskan juga kendala yang benar-benar dialami dan langkah debugging yang dilakukan.
