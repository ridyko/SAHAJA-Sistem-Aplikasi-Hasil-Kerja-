# 📄 PANDUAN INSTALASI & AKTIVASI SAHAJA
### Sistem Aplikasi Hasil Kerja - SMK Negeri 2 Konoha

---

## 📑 Daftar Isi
1. [Prasyarat Sistem](#-prasyarat-sistem)
2. [Instalasi Lokal (XAMPP)](#-instalasi-lokal-xampp)
3. [Instalasi di Hosting (cPanel)](#-instalasi-di-hosting-cpanel)
4. [Sistem Aktivasi (License Key)](#-sistem-aktivasi-license-key)
5. [Kredensial Default](#-kredensial-default)

---

## 🛠️ Prasyarat Sistem
Sebelum memulai, pastikan perangkat atau server Anda memenuhi spesifikasi berikut:
*   **PHP:** Versi 8.2 atau lebih tinggi.
*   **Database:** MySQL atau MariaDB.
*   **Web Server:** Apache (XAMPP) atau Nginx.
*   **Ekstensi PHP:** BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML, GD (untuk pemrosesan gambar).

---

## 💻 Instalasi Lokal (XAMPP)
Langkah-langkah untuk menjalankan aplikasi di lingkungan pengembangan lokal:

1.  **Persiapan Folder:**
    Pindahkan folder project ke dalam direktori `C:\xampp\htdocs\` (Windows) atau `/Applications/XAMPP/xamppfiles/htdocs/` (macOS).
2.  **Konfigurasi `.env`:**
    *   Salin file `.env.example` menjadi `.env`.
    *   Buka file `.env` dan sesuaikan pengaturan database:
        ```env
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=rekapitulasi_db
        DB_USERNAME=root
        DB_PASSWORD=
        ```
3.  **Generate App Key:**
    Buka terminal/CMD di folder project, lalu jalankan:
    ```bash
    php artisan key:generate
    ```
4.  **Migrasi Database:**
    Jalankan perintah berikut untuk membuat tabel dan mengisi data awal (dummy):
    ```bash
    php artisan migrate:fresh --seed
    ```
5.  **Akses Aplikasi:**
    Buka browser dan akses: `http://localhost/sahaja/public` (atau folder tujuan Anda).

---

## 🌐 Instalasi di Hosting (cPanel)
Langkah-langkah untuk mempublikasikan aplikasi ke server hosting:

1.  **Upload File:**
    *   Compress seluruh folder project menjadi file `.zip`.
    *   Upload ke File Manager di cPanel (biasanya di dalam `public_html`).
    *   Ekstrak file tersebut.
2.  **Konfigurasi Database:**
    *   Buat Database, User Database, dan Password di menu **MySQL® Databases** cPanel.
    *   Hubungkan User ke Database dengan hak akses penuh (*All Privileges*).
3.  **Gunakan Web Installer:**
    Akses URL berikut di browser untuk mengatur database secara otomatis:
    ```text
    https://domain-anda.com/install
    ```
4.  **Perbaikan Struktur (Jika Diperlukan):**
    Jika terdapat error kolom database saat pembaruan, akses:
    ```text
    https://domain-anda.com/fix-database-hosting
    ```
5.  **Storage Link:**
    Jika gambar tidak muncul, pastikan symlink storage sudah dibuat:
    ```bash
    php artisan storage:link
    ```

---

## 🔐 Sistem Aktivasi (License Key)
Aplikasi ini dilengkapi dengan sistem keamanan domain. Aplikasi hanya akan berjalan jika `APP_LICENSE_KEY` di file `.env` sesuai dengan domain yang diakses.

### Data Rahasia (Secret Key)
> [!IMPORTANT]
> **Secret Salt:** Atur melalui variabel `APP_LICENSE_SALT` di file `.env`.
> 
> Jangan membagikan salt ini atau menyimpannya di repositori publik (Git).

### Rumus Aktivasi
Aplikasi mendukung dua jenis key:
1.  **MD5 (Standar):** `md5(DOMAIN + APP_LICENSE_SALT)`
2.  **Bcrypt (Rekomendasi):** Gunakan `Hash::make()` untuk domain + salt.

### Daftar Key Siap Pakai (Localhost):
| Komponen | Nilai Default |
| :--- | :--- |
| **APP_LICENSE_SALT** | `GANTI_DENGAN_SALT_RAHASIA` |
| **APP_LICENSE_KEY** | `c149cc0cc8710bb645b3992443a1bb08` |


---

## 🔑 Kredensial Default
Gunakan akun berikut untuk login pertama kali setelah instalasi:

*   **Login Page:** `https://domain.com/login`
*   **Email:** `admin@example.com`
*   **Password:** `password`

> [!TIP]
> Segera ubah password Administrator dan tambahkan data User TENDIK melalui menu **Manajemen User** di Dashboard Admin.

---
**Dikembangkan oleh Ridyko untuk SMK Negeri 2 Konoha.**
