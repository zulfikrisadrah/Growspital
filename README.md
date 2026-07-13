# Growspital - Hospital Management System

**Growspital** adalah platform manajemen rumah sakit berbasis web yang dirancang untuk mendigitalisasi proses pendaftaran pasien, pemeriksaan medis, pencatatan rekam medis, dan manajemen stok obat secara efisien. Proyek ini mendukung otorisasi multi-level untuk 4 peran pengguna utama: Admin, Dokter, Apoteker, dan Pasien.

---

## 🛠️ Tech Stack

Sistem ini dikembangkan menggunakan teknologi modern berikut:
*   **Backend Framework**: PHP & Laravel (v10)
*   **Database**: MySQL
*   **Role & Authorization**: Spatie Laravel-Permission (v6)
*   **Frontend Template**: AdminLTE (v3.2.0)
*   **UI Framework & Styling**: Bootstrap (v4/v5) & Tailwind CSS (v3)
*   **Reactivity & Scripting**: jQuery & Alpine.js
*   **Asset Bundler**: Vite (v4)
*   **Authentication Scaffold**: Laravel Breeze (Blade/Session)

---

## 👥 Sistem Otorisasi & Fitur Pengguna

### 1. Admin
*   **User Management**: Melakukan operasi CRUD (Create, Read, Update, Delete) data seluruh pengguna sistem (Dokter, Apoteker, Pasien).
*   **Jadwal Pemeriksaan**: Menjadwalkan pemeriksaan pasien baru ke dokter yang sedang bertugas berdasarkan keluhan awal mereka.
*   **Dashboard**: Memantau daftar dokter yang sedang bertugas pada hari itu.

### 2. Dokter
*   **Medical Records Management**: Melakukan operasi CRUD pada modul Rekam Medis (pemeriksaan tindakan dan resep obat).
*   **Aturan Otorisasi Khusus**: Hanya dapat mengubah (*update*) dan menghapus (*delete*) data rekam medis yang pernah ia buat sendiri (tidak bisa mengutak-atik rekam medis buatan dokter lain).
*   **Dashboard**: Menampilkan daftar 5 pasien terbaru yang telah ia periksa.

### 3. Apoteker
*   **Medicine Management**: Melakukan operasi CRUD obat di apotek rumah sakit (nama obat, deskripsi, tipe obat keras/biasa, dan stok obat).
*   **Dashboard**: Menampilkan data statistik 5 obat yang paling sering diresepkan/dibeli.

### 4. Pasien
*   **Medical Records View**: Melihat daftar riwayat pemeriksaan medisnya sendiri.
*   **Aturan Otorisasi Khusus**: Hanya diizinkan melihat rekam medis milik pribadinya sendiri (tidak dapat melihat rekam medis pasien lain).
*   **Dashboard**: Menampilkan tindakan medis dan daftar obat yang diberikan oleh dokter padanya secara instan.

---

## 🔄 Alur & Flow Proyek

```mermaid
sequenceDiagram
    autonumber
    actor Pasien
    actor Admin
    actor Dokter
    actor Apoteker

    Apoteker->>Sistem: Menginput data obat & stok ke dalam sistem
    Pasien->>Admin: Datang ke RS untuk melakukan pendaftaran
    alt Belum punya akun
        Admin->>Sistem: Membuatkan akun Pasien baru
    end
    Admin->>Sistem: Memasukkan keluhan & menjadwalkan pemeriksaan ke Dokter on-duty
    Sistem->>Dokter: Menampilkan pasien di daftar antrean "Menunggu Pemeriksaan"
    Dokter->>Pasien: Melakukan pemeriksaan fisik & diagnosis
    Dokter->>Sistem: Memasukkan data Tindakan & Resep Obat (bisa > 1 obat)
    Dokter->>Pasien: Memberikan nomor antrean apotek
    Sistem->>Apoteker: Mengirimkan pesanan resep obat melalui sistem
    Pasien->>Apoteker: Menyerahkan nomor antrean di loket obat
    Apoteker->>Pasien: Menyerahkan obat sesuai resep & stok otomatis terpotong
```

---

## 🚀 Cara Menjalankan Proyek di Localhost

### Langkah 1: Clone Repositori & Instalasi Dependensi
1. Buka terminal/git bash Anda, jalankan perintah clone:
   ```bash
   git clone <url_repositori_anda>
   cd FinalProject
   ```
2. Instal dependensi PHP (Composer):
   ```bash
   composer install
   ```
3. Instal dependensi JavaScript (NPM):
   ```bash
   npm install
   ```
4. Salin file konfigurasi environment `.env`:
   ```bash
   cp .env.example .env
   ```
   *(Untuk Windows CMD: `copy .env.example .env`)*
5. Generate application key Laravel:
   ```bash
   php artisan key:generate
   ```

### Langkah 2: Persiapan Database & Server Lokal
1. Buka **XAMPP Control Panel** dan klik **Start** pada modul **Apache** dan **MySQL**.
2. Buka browser dan buka `http://localhost/phpmyadmin`.
3. Buat database baru dengan nama **`final_project`**.
4. Pastikan konfigurasi database di file `.env` bagian `DB_DATABASE` sudah sesuai (`final_project`).

### Langkah 3: Migrasi & Seeding Database
1. Jalankan perintah migrasi tabel:
   ```bash
   php artisan migrate
   ```
2. Jalankan perintah seeder untuk mengisi data peran (*roles*) dan akun-akun default:
   ```bash
   php artisan db:seed
   ```
3. Masukkan data awal obat menggunakan ExtraSeeder:
   ```bash
   php artisan db:seed --class=ExtraSeeder
   ```

### Langkah 4: Menjalankan Aplikasi
Buka dua jendela terminal/tab terpisah pada direktori proyek Anda:

*   **Terminal 1 (Laravel Server):**
    ```bash
    php artisan serve
    ```
    *(Aplikasi akan berjalan di `http://127.0.0.1:8000`)*

*   **Terminal 2 (Vite Assets Compiler):**
    ```bash
    npm run dev
    ```

---

## 🔐 Kredensial Login Default

| Level Pengguna | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `12345678` |
| **Dokter** | `adnan123@gmail.com` | `12345678` |
| **Apoteker** | `fikry123@gmail.com` | `12345678` |
| **Pasien** | `mayko123@gmail.com` | `12345678` |
