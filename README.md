# Praktikum 12 — INTEGRASI	API	DAN	WEB	DINAMIS

## Identitas Praktikum

| Keterangan | Informasi |
|---|---|
| Nama | Mu’ammar Kadafi |
| NIM | 312510192 |
| Program Studi / Semester | Teknik Informatika / 3 |
| Mata Kuliah | Pemrograman Web |
| Dosen Pengampu | Agung Nugroho, S.Kom., M.Kom. |
| Kelas | I253C |
| Hari / Tanggal | Sabtu, 19 Desember 2026 |
| Pertemuan | 14 (Offline) |

---

## 1. Deskripsi Project

Praktikum 12 merupakan pengembangan dari project Praktikum 10 dan Praktikum 11 menggunakan konsep Object-Oriented Programming (OOP), sistem modular PHP, autentikasi pengguna, serta integrasi REST API.

Project ini mengimplementasikan komunikasi antara frontend dan backend menggunakan REST API dengan format pertukaran data JSON. Proses pengambilan dan pengiriman data dilakukan menggunakan JavaScript Fetch API sehingga halaman dapat berinteraksi dengan server tanpa perlu memuat ulang seluruh halaman.

Fitur yang dikembangkan pada praktikum ini meliputi endpoint GET untuk mengambil data artikel, endpoint POST untuk menambahkan artikel, validasi input, pembatasan akses berdasarkan status login, serta perlindungan token CSRF pada permintaan POST.

Aplikasi menggunakan database MySQL dengan MySQLi sebagai penghubung database. Project tetap mempertahankan fitur CRUD barang, autentikasi, manajemen sesi, profil pengguna, dan pembatasan hak akses berdasarkan role dari praktikum sebelumnya.

## 2. Tujuan Praktikum

1. Menjelaskan API, REST, endpoint, request, response, dan JSON.
2. Mengidentifikasi HTTP method GET, POST, PUT/PATCH, dan DELETE.
3. Membangun endpoint API sederhana pada project PHP modular. 
4. Menghasilkan respons JSON dengan status HTTP yang sesuai. 
5. Mengakses API menggunakan Fetch dan mengolah respons JSON.
6. Mengirim data browser ke server menggunakan Fetch.
7. Menerapkan validasi dan autentikasi pada endpoint yang memerlukan akses.

## 3. Kebutuhan Perangkat

### Perangkat Lunak

| Perangkat | Keterangan |
|---|---|
| Sistem Operasi | Windows |
| Code Editor | Visual Studio Code |
| Web Server | Apache |
| Bahasa Pemrograman | PHP 8.2 |
| Database | MySQL / MariaDB |
| Database Management | phpMyAdmin |
| Local Server | XAMPP |
| Browser | Google Chrome |

### Kebutuhan Project

- PHP dengan ekstensi MySQLi.
- Apache dengan modul `mod_rewrite` aktif.
- MySQL atau MariaDB.
- JavaScript dengan dukungan Fetch API.
- Browser untuk menjalankan dan menguji aplikasi.

## 4. Instalasi dan Konfigurasi

### 4.1 Persiapan Project

1. Pastikan XAMPP sudah terinstal.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Letakkan folder project `lab10_php_oop` di dalam direktori:

```text
C:\xampp\htdocs\projek-mrkadafi\projek\pemrograman_web\
```

4. Buka folder project menggunakan Visual Studio Code.

### 4.2 Membuat Database

1. Buka phpMyAdmin melalui browser:

```text
http://localhost/phpmyadmin/
```

2. Gunakan database `latihan1` yang telah dibuat pada Praktikum 10.
3. Pastikan tabel `data_barang` dan `users` tetap tersedia.
4. Buat tabel `artikel` melalui tab SQL menggunakan perintah berikut:

```sql
CREATE TABLE artikel (
    id INT(11) NOT NULL AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
```

### 4.3 Struktur Tabel Database

Project menggunakan database `latihan1` dengan tiga tabel utama.

**Tabel `data_barang`**

Digunakan untuk menyimpan data barang yang dikelola melalui fitur CRUD pada Praktikum 10.

**Tabel `users`**

Digunakan untuk menyimpan informasi pengguna dan autentikasi aplikasi.

```sql
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    PRIMARY KEY (id),
    UNIQUE KEY unique_email (email)
);
```

**Tabel `artikel`**

Digunakan untuk menyimpan data artikel yang diambil dan ditambahkan melalui REST API.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT(11) | Primary key, auto increment |
| judul | VARCHAR(255) | Judul artikel |
| isi | TEXT | Isi artikel |

### 4.4 Konfigurasi Database

Buka file `config.php`, kemudian sesuaikan konfigurasi database dengan pengaturan MySQL lokal.

```php
<?php

$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan1"
];

?>
```

### 4.5 Menjalankan Aplikasi

Buka browser dan akses alamat berikut:

```text
http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/
```

Halaman login dan registrasi dapat diakses melalui:

```text
http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/index.php/auth/login

http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/index.php/auth/register
```

## 5. Struktur Folder Project

```text
lab10_php_oop/
│
├── api/
│   └── artikel.php
│
├── assets/
│   └── css/
│       └── style.css
│
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
│
├── module/
│   ├── admin/
│   │   └── kelola.php
│   │
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   │
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   └── logout.php
│   │
│   ├── barang/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   └── profil/
│       └── index.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── config.php
├── index.php
├── .htaccess
└── README.md
```

Catatan: Struktur di atas merupakan gambaran file utama project. Folder atau file tambahan yang sudah ada pada project tetap dipertahankan.

## 6. Penjelasan File Utama

| File / Folder | Fungsi |
|---|---|
| `api/artikel.php` | Menyediakan endpoint REST API untuk mengambil dan menambahkan artikel. |
| `config.php` | Menyimpan konfigurasi koneksi database. |
| `index.php` | Front controller dan pengaturan routing aplikasi. |
| `.htaccess` | Mengatur URL agar diteruskan ke front controller. |
| `class/Database.php` | Mengelola koneksi dan operasi database menggunakan MySQLi. |
| `class/Form.php` | Menyediakan class untuk membantu pengolahan formulir. |
| `class/Auth.php` | Mengelola registrasi, login, pemeriksaan sesi, dan logout. |
| `module/auth/` | Menyediakan halaman registrasi, login, dan logout. |
| `module/profil/` | Menampilkan informasi pengguna yang sedang login. |
| `module/admin/` | Menampilkan halaman manajemen pengguna khusus admin. |
| `module/barang/` | Mengelola data barang. |
| `module/artikel/` | Menampilkan daftar dan formulir penambahan artikel. |
| `template/` | Menyediakan template header, sidebar, dan footer. |
| `assets/css/style.css` | Mengatur tampilan antarmuka aplikasi. |

## 7. Fitur Aplikasi

### 7.1 Pengelolaan Data Barang

- Menampilkan daftar barang.
- Menambahkan data barang.
- Mengubah data barang.
- Menghapus data barang.
- Menampilkan gambar barang jika tersedia.

### 7.2 Autentikasi Pengguna

- Registrasi akun pengguna baru.
- Validasi kolom registrasi.
- Validasi format email.
- Validasi panjang password minimal 8 karakter.
- Validasi konfirmasi password.
- Pencegahan penggunaan email yang sudah terdaftar.
- Penyimpanan password dalam bentuk hash.
- Login menggunakan email dan password.
- Logout untuk menghapus sesi pengguna.

### 7.3 Manajemen Sesi dan Hak Akses

- Memulai session menggunakan `session_start()`.
- Menyimpan informasi pengguna setelah login berhasil.
- Memperbarui session ID menggunakan `session_regenerate_id(true)`.
- Menghapus informasi session saat logout.
- Mengarahkan pengguna yang belum login ke halaman login ketika mengakses halaman yang dilindungi.
- Membatasi halaman manajemen pengguna berdasarkan role.

Aplikasi menggunakan dua jenis role pengguna:

| Role | Hak Akses |
|---|---|
| User | Mengakses fitur aplikasi sesuai hak akses pengguna biasa. |
| Admin | Memiliki akses ke halaman manajemen pengguna. |

### 7.4 Integrasi REST API dan JSON

- Menyediakan endpoint GET untuk mengambil data artikel.
- Menyediakan endpoint POST untuk menambahkan artikel.
- Menggunakan JSON sebagai format pertukaran data.
- Menggunakan Fetch API untuk komunikasi frontend dan backend.
- Menampilkan data artikel secara dinamis tanpa memuat ulang seluruh halaman.
- Melakukan validasi data sebelum disimpan ke database.
- Menerapkan pemeriksaan autentikasi dan token CSRF pada permintaan POST.

## 8. Pengaturan Role Administrator

Secara default, pengguna yang melakukan registrasi mendapatkan role `user`.

Untuk memberikan hak akses administrator, jalankan perintah SQL berikut melalui phpMyAdmin:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'email_admin@example.com';
```

Ganti `email_admin@example.com` dengan alamat email akun yang akan dijadikan administrator.

Untuk memeriksa role pengguna:

```sql
SELECT id, nama, email, role
FROM users;
```

## 9. Daftar Route Aplikasi

| Route | Fungsi | Hak Akses |
|---|---|---|
| `auth/register` | Registrasi pengguna | Publik |
| `auth/login` | Login pengguna | Publik |
| `auth/logout` | Logout pengguna | Pengguna login |
| `barang/index` | Daftar barang | Login |
| `barang/tambah` | Tambah barang | Login |
| `barang/ubah` | Ubah barang | Login |
| `barang/hapus` | Hapus barang | Login |
| `artikel/index` | Daftar artikel | Publik |
| `artikel/tambah` | Tambah artikel | Login |
| `artikel/ubah` | Ubah artikel | Login |
| `profil/index` | Profil pengguna | Login |
| `admin/kelola` | Manajemen pengguna | Admin |

Route yang tidak terdaftar dalam whitelist akan menampilkan halaman 404.

## 10. Dokumentasi REST API

### 10.1 Endpoint API

Endpoint API artikel tersedia melalui alamat:

```text
http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/api/artikel.php
```

Endpoint ini menggunakan file `api/artikel.php` untuk menangani permintaan dan mengembalikan respons dalam format JSON.

### 10.2 Method GET

Method GET digunakan untuk mengambil seluruh data artikel dari database.

**Request:**

```http
GET /api/artikel.php
```

**Response berhasil (HTTP 200 OK):**

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "judul": "Judul Artikel",
            "isi": "Isi artikel."
        }
    ]
}
```

Jika belum terdapat data artikel, API mengembalikan array kosong:

```json
{
    "success": true,
    "data": []
}
```

### 10.3 Method POST

Method POST digunakan untuk menambahkan artikel baru ke database.

Permintaan POST memerlukan autentikasi pengguna dan token CSRF yang valid.

**Request:**

```http
POST /api/artikel.php
Content-Type: application/json
```

**Request Body:**

```json
{
    "judul": "Judul Artikel Baru",
    "isi": "Isi artikel baru."
}
```

**Response berhasil (HTTP 201 Created):**

```json
{
    "success": true,
    "message": "Artikel berhasil ditambahkan.",
    "data": {
        "id": 1,
        "judul": "Judul Artikel Baru",
        "isi": "Isi artikel baru."
    }
}
```

### 10.4 HTTP Status Code

API menggunakan status code HTTP untuk menunjukkan hasil pemrosesan permintaan.

| Status Code | Keterangan |
|---|---|
| 200 OK | Permintaan GET berhasil. |
| 201 Created | Artikel berhasil ditambahkan. |
| 400 Bad Request | Data yang dikirim tidak valid atau wajib diisi. |
| 401 Unauthorized | Pengguna belum login. |
| 403 Forbidden | Token CSRF tidak valid. |
| 405 Method Not Allowed | Method HTTP tidak didukung. |
| 500 Internal Server Error | Terjadi kesalahan pada server. |

### 10.5 Implementasi Fetch API

**Halaman Daftar Artikel**

File `module/artikel/index.php` menggunakan Fetch API dengan method GET untuk mengambil data dari endpoint.

Data yang diterima dalam format JSON kemudian ditampilkan secara dinamis pada halaman. Proses ini juga menangani kondisi loading, data kosong, dan kesalahan permintaan.

**Halaman Tambah Artikel**

File `module/artikel/tambah.php` menggunakan Fetch API dengan method POST untuk mengirim data artikel ke server.

Data judul dan isi artikel dikirim dalam format JSON menggunakan `JSON.stringify()`. Server memvalidasi data, memeriksa autentikasi dan token CSRF, kemudian menyimpan artikel ke database.

Setelah proses berhasil, halaman menampilkan pesan keberhasilan tanpa perlu melakukan pemuatan ulang seluruh halaman.

## 11. Pengujian Sistem

Pengujian dilakukan untuk memastikan fitur REST API dan Fetch API pada pengelolaan artikel berjalan sesuai kebutuhan. Pengujian mencakup pengambilan data, penambahan artikel, validasi input, pembatasan akses, serta keamanan tampilan.

### 11.1 Pengujian Endpoint REST API

1. **Endpoint GET berhasil mengambil data artikel.**

   Memastikan endpoint API dapat mengambil data artikel dari database dan mengembalikannya dalam format JSON dengan status HTTP 200 OK.

   ![Pengujian endpoint GET](screenshots/api_get.png)

2. **Endpoint POST berhasil menambahkan artikel.**

   Memastikan endpoint API dapat menerima data artikel menggunakan method POST dan menyimpannya ke database dengan status HTTP 201 Created.

   ![Pengujian endpoint POST](screenshots/api_post_network.png)

   ![Pengujian endpoint POST](screenshots/api_post_network_payload.png)

4. **POST tanpa login ditolak.**

   Memastikan endpoint menolak permintaan POST dari pengguna yang belum login dengan status HTTP 401 Unauthorized.

   ![Pengujian POST tanpa login](screenshots/api_401_console.png)

   ![Pengujian POST tanpa login](screenshots/api_401_headers.png)

   ![Pengujian POST tanpa login](screenshots/tersimpan_phpmyadmin.png)

6. **Validasi input artikel kosong.**

   Memastikan endpoint menolak data artikel yang tidak memenuhi persyaratan, seperti judul atau isi yang kosong, dengan status HTTP 400 Bad Request.

   ![Pengujian validasi input](screenshots/api_400.png)

7. **Method HTTP yang tidak didukung ditolak.**

   Memastikan endpoint menolak penggunaan method HTTP yang tidak didukung, seperti PUT, dengan status HTTP 405 Method Not Allowed.

   ![Pengujian method HTTP](screenshots/api_405.png)

8. **Pengujian keamanan tampilan terhadap XSS.**

   Memastikan tag HTML dan JavaScript yang dimasukkan sebagai konten artikel ditampilkan sebagai teks biasa dan tidak dieksekusi oleh browser.

   ![Pengujian keamanan tampilan XSS](screenshots/api_xss_1.png)

   ![Pengujian keamanan tampilan XSS](screenshots/api_xss_2.png)

1. Endpoint GET berhasil mengambil data artikel dari database.
2. Endpoint POST berhasil menerima dan menyimpan data artikel.
3. Fetch API dapat menampilkan daftar artikel secara dinamis.
4. Fetch API dapat mengirimkan data artikel tanpa memuat ulang halaman.
5. Validasi input dan pembatasan akses API berjalan sesuai ketentuan.
6. Data artikel berhasil tersimpan dan ditampilkan kembali dari database.

Hasil pengujian menunjukkan bahwa integrasi REST API dan Fetch API pada pengelolaan artikel telah berjalan sesuai kebutuhan. Fitur yang dikembangkan dapat mengambil, mengirim, dan menampilkan data artikel melalui komunikasi JSON antara frontend dan backend.
