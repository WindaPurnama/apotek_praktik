# apotek_praktik
Berikut adalah rangkuman lengkap yang menggabungkan penjelasan menyeluruh tentang **Apotek Sehat** beserta rincian poin-poin dari setiap teknologi yang digunakan:

### 1. Deskripsi Aplikasi

Sistem informasi berbasis web (*web-based management system*) untuk membantu pengelolaan operasional harian apotek secara terkomputerisasi.

### 2. Teknologi yang Digunakan

* **PHP (Native):**
* Bahasa pemrograman utama yang bertindak sebagai "otak" di balik layar untuk memproses logika aplikasi.
* Berfungsi menangani input data, menghubungkan aplikasi dengan database, serta menjalankan perintah CRUD secara aman menggunakan *Prepared Statements*.


* **MySQL (via phpMyAdmin):**
* Sistem manajemen database relasional yang berfungsi sebagai "gudang penyimpanan" data utama.
* Menyimpan seluruh informasi tabel, seperti data kategori obat dan detail obat, lengkap dengan aturan relasi (*Foreign Key*) untuk menjaga integritas data.


* **HTML5:**
* Standar bahasa markup untuk menyusun kerangka dan struktur dasar halaman web.
* Berfungsi menampilkan elemen seperti teks, judul, tabel data, formulir input, dan tombol navigasi agar dapat dibaca oleh browser.


* **CSS3 Kustom:**
* Bahasa *styling* untuk memperindah tampilan visual dan mengatur tata letak halaman web.
* Dirancang sendiri dari awal tanpa *framework* instan guna memberikan ciri khas warna hijau medis yang bersih, merapikan tabel, serta mempercantik kartu statistik dashboard.



### 3. Fitur Utama

* **Dashboard Interaktif:** Menampilkan ringkasan total kategori dan total jenis obat secara *real-time*.
* **Manajemen Kategori Obat:** Tambah, lihat, edit, dan hapus kategori dengan pengaman relasi data (*ON DELETE RESTRICT*).
* **Manajemen Data Obat:** Kelola data obat (kode, nama, kategori, harga Rupiah, dan stok) yang terhubung langsung dengan tabel kategori.

### 4. Struktur Folder Proyek

```text
apotek-sehat/
│
├── assets/
│   └── style.css            # Berisi seluruh kode styling CSS antarmuka
│
├── config/
│   └── koneksi.php          # Skrip koneksi penghubung PHP ke database MySQL
│
├── kategori/
│   ├── index.php            # Halaman daftar kategori obat
│   ├── tambah.php           # Formulir tambah kategori
│   ├── edit.php             # Formulir edit kategori
│   └── hapus.php            # Skrip pemrosesan hapus kategori
│
├── obat/
│   ├── index.php            # Halaman daftar data obat
│   ├── tambah.php           # Formulir tambah obat
│   ├── edit.php             # Formulir edit obat
│   └── hapus.php            # Skrip pemrosesan hapus obat
│
└── index.php                # Halaman utama / Dashboard aplikasi

```

### 5. Cara Menjalankan Proyek

1. Nyalakan layanan **Apache** dan **MySQL** di XAMPP/Laragon.
2. Buat database baru di **phpMyAdmin**, lalu impor tabel dan data dummy.
3. Simpan folder proyek ke dalam direktori `htdocs`.
4. Buka browser dan akses melalui URL: `http://localhost/apotek-sehat/`.

### 6. Tujuan Pembuatan

* Sebagai media pembelajaran praktikum pemrograman web PHP Native dan MySQL.
* Menerapkan keamanan dasar web seperti pencegahan *SQL Injection* (*Prepared Statements*).
* Memahami implementasi relasi antar tabel database (*Foreign Key*).
