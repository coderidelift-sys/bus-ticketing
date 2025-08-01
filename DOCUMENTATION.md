## 1\. Pendahuluan

Dokumen ini berfungsi sebagai panduan teknis komprehensif untuk tim pengembangan dalam membangun aplikasi pemesanan tiket bus. Aplikasi ini dirancang untuk memberikan pengalaman pemesanan tiket yang mulus bagi pengguna dan efisiensi operasional yang optimal bagi pengelola, dengan fokus pada pengembangan *server-side* menggunakan **Laravel 10 dan Blade**.

## 2\. Struktur Pengguna (Roles & Hak Akses)

Aplikasi ini akan memiliki tiga *role* utama dengan hak akses yang berbeda:

### 2.1. Pengguna (User)

  * **Target Pengguna:** Masyarakat umum yang ingin memesan tiket bus.
  * **Hak Akses:**
      * Registrasi akun (Email, Kata Sandi, Nama Lengkap, No. Telepon).
      * Login dan Logout.
      * Melihat profil sendiri dan mengubah informasi dasar.
      * Mencari jadwal bus (berdasarkan kota asal, kota tujuan, tanggal, waktu).
      * Melihat detail jadwal bus (harga, waktu tempuh, titik keberangkatan/kedatangan).
      * Memilih kursi yang tersedia.
      * Membuat pemesanan tiket.
      * Melakukan pembayaran (unggah bukti transfer, konfirmasi pembayaran via *e-wallet*/virtual account).
      * Melihat riwayat pemesanan tiket (aktif, selesai, batal, *reschedule*).
      * Mengajukan pembatalan tiket (dengan syarat & ketentuan).
      * Mengajukan *reschedule* tiket (dengan syarat & ketentuan).
      * Menerima notifikasi terkait pemesanan (konfirmasi, pembayaran, pembatalan, *reschedule*).

### 2.2. Admin

  * **Target Pengguna:** Staf yang bertanggung jawab atas operasional harian aplikasi dan manajemen data.
  * **Hak Akses:**
      * Login dan Logout ke *dashboard* admin.
      * **Manajemen Data Master:**
          * Tambah, Edit, Hapus data armada bus (jenis, kapasitas, plat nomor).
          * Tambah, Edit, Hapus data rute (kota asal, kota tujuan, estimasi waktu).
          * Tambah, Edit, Hapus data jadwal keberangkatan (ID bus, rute, tanggal, waktu, harga, kuota kursi).
          * Tambah, Edit, Hapus data terminal / titik keberangkatan/kedatangan.
          * Manajemen akun pengguna (lihat, *block*/aktifkan).
      * **Manajemen Pemesanan:**
          * Melihat daftar semua pemesanan (status: *pending*, terbayar, dibatalkan, *reschedule*).
          * Verifikasi pembayaran (mengunggah bukti transfer).
          * Konfirmasi pemesanan setelah pembayaran terverifikasi.
          * Pembatalan pemesanan oleh admin (misal karena masalah teknis).
      * **Manajemen Pembatalan & Reschedule:**
          * Melihat daftar permintaan pembatalan dari pengguna.
          * Memproses dan menyetujui/menolak permintaan pembatalan.
          * Melihat daftar permintaan *reschedule* dari pengguna.
          * Memproses dan menyetujui/menolak permintaan *reschedule*.
      * **Laporan:**
          * Melihat laporan penjualan harian, mingguan, bulanan.
          * Melihat laporan armada, rute, dan performa jadwal.
          * Melihat laporan aktivitas pengguna.
      * **Pengaturan Sistem:**
          * Manajemen biaya admin/layanan.
          * Manajemen ketentuan pembatalan/reschedule.

### 2.3. Owner

  * **Target Pengguna:** Pemilik atau manajemen tingkat atas yang membutuhkan pandangan strategis.
  * **Hak Akses:**
      * Login dan Logout ke *dashboard* *owner*.
      * Melihat semua laporan yang tersedia untuk admin (penjualan, statistik, performa layanan).
      * Tidak memiliki hak akses untuk mengubah data operasional atau transaksi secara langsung.
      * Fokus pada analisis data dan pengambilan keputusan strategis.

## 3\. Desain Database (ERD & Skema Relasional)

Berikut adalah gambaran umum Entity-Relationship Diagram (ERD) dan skema relasional yang akan digunakan. Detail atribut dan *constraint* akan dijelaskan lebih lanjut dalam skema *database*.

### 3.1. Entity-Relationship Diagram (ERD) - Konseptual

  * **Entitas Utama:**

      * `Pengguna` (User)
      * `Armada` (Bus)
      * `Rute`
      * `Jadwal`
      * `Pemesanan` (Booking)
      * `Pembayaran`
      * `Tiket`
      * `Pembatalan`
      * `Reschedule`
      * `Admin`
      * `Owner`
      * `Terminal` (Titik Keberangkatan/Kedatangan)

  * **Hubungan:**

      * `Pengguna` melakukan `Pemesanan`.
      * `Pemesanan` terkait dengan `Jadwal`.
      * `Jadwal` terkait dengan `Rute` dan `Armada`.
      * `Pemesanan` memiliki `Pembayaran`.
      * `Pemesanan` menghasilkan `Tiket`.
      * `Tiket` dapat mengalami `Pembatalan` atau `Reschedule`.
      * `Admin` mengelola `Armada`, `Rute`, `Jadwal`, `Pemesanan`, `Pembatalan`, `Reschedule`.
      * `Owner` melihat `Laporan` (yang dihasilkan dari data Pemesanan, Pembayaran, dll.).

### 3.2. Skema Relasional (Contoh Tabel & Kolom Kunci)

Berikut adalah contoh tabel-tabel utama yang akan dibuat dalam *database* MySQL. Kolom kunci (`PK` - *Primary Key*, `FK` - *Foreign Key*) akan ditandai.

  * **`users`**

      * `id` (PK)
      * `nama_lengkap`
      * `email` (Unique)
      * `password` (Hashed)
      * `no_telepon`
      * `role` (Enum: 'user', 'admin', 'owner')
      * `created_at`
      * `updated_at`

  * **`armadas`**

      * `id` (PK)
      * `nama_armada` (misal: "PO Maju Jaya")
      * `jenis_bus` (misal: "Executive", "Ekonomi")
      * `plat_nomor` (Unique)
      * `kapasitas_kursi`
      * `status` (misal: 'aktif', 'nonaktif')

  * **`routes`**

      * `id` (PK)
      * `kota_asal`
      * `kota_tujuan`
      * `estimasi_waktu_tempuh` (dalam jam)
      * `harga_dasar`
      * `status`

  * **`terminals`**

      * `id` (PK)
      * `nama_terminal`
      * `alamat`
      * `kota`

  * **`schedules`**

      * `id` (PK)
      * `armada_id` (FK ke `armadas.id`)
      * `route_id` (FK ke `routes.id`)
      * `tanggal_keberangkatan`
      * `waktu_keberangkatan`
      * `waktu_kedatangan`
      * `harga_tiket` (harga final, bisa berbeda dari harga dasar rute)
      * `terminal_keberangkatan_id` (FK ke `terminals.id`)
      * `terminal_kedatangan_id` (FK ke `terminals.id`)
      * `kuota_kursi` (total kursi yang tersedia untuk jadwal ini)
      * `kursi_terisi` (jumlah kursi yang sudah terisi)
      * `status` (misal: 'tersedia', 'penuh', 'dibatalkan')

  * **`bookings`**

      * `id` (PK)
      * `user_id` (FK ke `users.id`)
      * `schedule_id` (FK ke `schedules.id`)
      * `kode_booking` (Unique, random string)
      * `tanggal_pemesanan`
      * `jumlah_penumpang`
      * `total_harga`
      * `status_pemesanan` (Enum: 'pending\_payment', 'paid', 'canceled', 'rescheduled', 'completed')
      * `catatan_tambahan`

  * **`booked_seats`** (Untuk detail kursi yang dipesan dalam satu booking)

      * `id` (PK)
      * `booking_id` (FK ke `bookings.id`)
      * `nomor_kursi`
      * `nama_penumpang`
      * `gender_penumpang`

  * **`payments`**

      * `id` (PK)
      * `booking_id` (FK ke `bookings.id`)
      * `metode_pembayaran` (Enum: 'transfer\_bank', 'e\_wallet', 'virtual\_account')
      * `jumlah_pembayaran`
      * `tanggal_pembayaran`
      * `bukti_pembayaran_url` (Link ke gambar bukti transfer jika ada)
      * `status_pembayaran` (Enum: 'pending', 'verified', 'rejected')
      * `verified_by_admin_id` (FK ke `users.id` jika admin yang verifikasi)
      * `verified_at`

  * **`tickets`**

      * `id` (PK)
      * `booking_id` (FK ke `bookings.id`)
      * `schedule_id` (FK ke `schedules.id`)
      * `nomor_tiket` (Unique, auto-generated)
      * `qr_code_data` (Data untuk QR Code tiket)
      * `status_tiket` (Enum: 'active', 'used', 'canceled', 'rescheduled')
      * `issued_at`

  * **`cancellations`**

      * `id` (PK)
      * `booking_id` (FK ke `bookings.id`)
      * `request_date`
      * `reason`
      * `status_cancellation` (Enum: 'pending', 'approved', 'rejected')
      * `refund_amount`
      * `processed_by_admin_id` (FK ke `users.id` jika admin yang proses)
      * `processed_at`

  * **`reschedules`**

      * `id` (PK)
      * `booking_id` (FK ke `bookings.id`)
      * `old_schedule_id` (FK ke `schedules.id`)
      * `new_schedule_id` (FK ke `schedules.id`)
      * `request_date`
      * `reason`
      * `status_reschedule` (Enum: 'pending', 'approved', 'rejected')
      * `additional_cost` (jika ada)
      * `processed_by_admin_id` (FK ke `users.id` jika admin yang proses)
      * `processed_at`

## 4\. Alur Proses (Flow)

Berikut adalah *flow* proses kunci dalam aplikasi:

### 4.1. Alur Pemesanan Tiket (User)

1.  **Cari Jadwal:** Pengguna mengakses halaman pencarian, memasukkan kota asal, tujuan, dan tanggal. Form disubmit ke *backend*.
2.  **Tampilkan Hasil (Blade):** *Backend* memproses *request*, mengambil data jadwal dari DB, dan me-*render* halaman hasil pencarian menggunakan Blade.
3.  **Pilih Jadwal & Kursi:** Pengguna memilih jadwal dan dialihkan ke halaman pemilihan kursi. Data kursi yang tersedia diambil dari *backend* dan ditampilkan dengan Blade.
4.  **Isi Data Penumpang:** Pengguna mengisi formulir data penumpang. Form disubmit.
5.  **Konfirmasi Pemesanan:** Ringkasan pemesanan ditampilkan di halaman Blade. Pengguna mengkonfirmasi.
6.  **Pilih Metode Pembayaran:** Pengguna diarahkan ke halaman pembayaran, memilih metode pembayaran.
7.  **Lakukan Pembayaran:** Pengguna melakukan pembayaran. Jika transfer, instruksi transfer dan form *upload* bukti pembayaran ditampilkan.
8.  **Unggah Bukti Pembayaran (Jika Transfer Bank):** Pengguna mengunggah *file* gambar bukti transfer. *File* disimpan di *storage* server, *path* disimpan di DB.
9.  **Pemesanan Pending:** Status pemesanan di *database* menjadi "Pending Payment". Pengguna melihat halaman konfirmasi pending.
10. **Verifikasi Pembayaran (Admin):** Admin mengakses *dashboard* verifikasi pembayaran, melihat bukti, dan mengubah status pembayaran menjadi "Verified" atau "Rejected".
11. **Penerbitan Tiket & Notifikasi:** Setelah pembayaran terverifikasi oleh admin, sistem secara otomatis menerbitkan tiket digital (dengan QR Code yang dihasilkan *server-side*) dan menyimpannya di *database*. Pengguna menerima notifikasi (melalui email atau notifikasi *in-app*) dan dapat melihat tiket di riwayat pemesanan. Status pemesanan menjadi "Paid" / "Completed".

### 4.2. Alur Pembatalan Tiket (User & Admin)

1.  **Ajukan Pembatalan (User):** Pengguna masuk ke halaman riwayat pemesanan, pilih tiket aktif, klik tombol "Batalkan", dan isi form alasan pembatalan. Form disubmit ke *backend*.
2.  **Permintaan Terkirim:** Sistem mencatat permintaan pembatalan di tabel `cancellations` dengan status "Pending". Pengguna melihat status "Permintaan Pembatalan Dikirim".
3.  **Verifikasi & Proses (Admin):** Admin mengakses *dashboard* pembatalan, melihat daftar permintaan, meninjau alasan dan detail tiket, serta memeriksa syarat & ketentuan pembatalan. Admin kemudian mengubah status permintaan menjadi "Approved" atau "Rejected".
      * **Jika Disetujui:** Sistem mengupdate status tiket dan pemesanan menjadi "Canceled" dan mencatat jumlah *refund* di tabel `cancellations`.
      * **Jika Ditolak:** Sistem mencatat alasan penolakan.
4.  **Notifikasi Pengguna:** Sistem mengirim notifikasi kepada pengguna mengenai status permintaan pembatalan (disetujui/ditolak) melalui email atau notifikasi *in-app*.

### 4.3. Alur Reschedule Tiket (User & Admin)

1.  **Ajukan Reschedule (User):** Pengguna masuk ke halaman riwayat pemesanan, pilih tiket aktif, klik tombol "Reschedule", pilih jadwal baru yang diinginkan, dan isi form alasan. Form disubmit ke *backend*.
2.  **Permintaan Terkirim:** Sistem mencatat permintaan *reschedule* di tabel `reschedules` dengan status "Pending". Pengguna melihat status "Permintaan Reschedule Dikirim".
3.  **Verifikasi & Proses (Admin):** Admin mengakses *dashboard* *reschedule*, melihat daftar permintaan, meninjau detail, dan ketersediaan kursi di jadwal baru. Admin kemudian memutuskan:
      * **Setuju:** Jika ada biaya tambahan (perbedaan harga tiket), sistem mencatat `additional_cost`. Pengguna diarahkan untuk membayar biaya tambahan tersebut. Setelah pembayaran biaya tambahan terkonfirmasi, sistem mengupdate `old_schedule_id` ke `new_schedule_id` di tabel `bookings`/`tickets` dan status pemesanan menjadi "Rescheduled". Tiket baru diterbitkan.
      * **Tolak:** Sistem mencatat alasan penolakan.
4.  **Notifikasi Pengguna:** Sistem mengirim notifikasi kepada pengguna mengenai status permintaan *reschedule* (disetujui/ditolak) melalui email atau notifikasi *in-app*.

### 4.4. Alur Manajemen Data Master (Admin)

1.  **Login Admin:** Admin mengakses URL *dashboard* admin dan login. Autentikasi Laravel menangani sesi.
2.  **Pilih Modul:** Admin menavigasi menu di *dashboard* (misal: "Manajemen Armada", "Manajemen Jadwal"). Setiap halaman di-*render* oleh Blade.
3.  **Operasi CRUD:** Pada setiap modul, admin dapat:
      * **Create:** Mengisi form dan submit data baru ke *backend*.
      * **Read:** Data ditampilkan dalam tabel yang di-*render* Blade. Paginasi dan *sorting* diimplementasikan di *backend*.
      * **Update:** Mengklik tombol "Edit", form terisi dengan data yang ada, admin mengubah data dan submit.
      * **Delete:** Mengklik tombol "Delete" (dengan konfirmasi).
4.  **Simpan Perubahan:** *Controller* Laravel memproses *request* CRUD dan berinteraksi dengan model Eloquent untuk menyimpan perubahan ke *database*. Pesan sukses/gagal ditampilkan di Blade.

## 5\. Implementasi Teknis & Lingkungan Pengembangan

### 5.1. Teknologi yang Digunakan

  * **Backend & Frontend Rendering:** **Laravel 10** (PHP 8.2+)
      * Menggunakan arsitektur MVC (Model-View-Controller).
      * **Blade Templating Engine** untuk semua *rendering* tampilan HTML.
      * Eloquent ORM untuk interaksi *database*.
      * Laravel Fortify atau Laravel Breeze untuk *scaffolding* autentikasi.
      * Validasi form *server-side* Laravel.
      * Laravel Mix / Vite untuk kompilasi aset CSS/JS.
      * PHP (untuk logika bisnis, konektivitas database, validasi, dll.).
      * Sedikit JavaScript (Vanilla JS atau jQuery) mungkin digunakan untuk interaksi UI minor (misalnya, *toggle* menu, *form validation* sisi klien yang sederhana) yang tidak memerlukan *framework* JS besar.
  * **Database:** MySQL (Versi terbaru yang kompatibel dengan Laravel).
  * **Web Server:** Apache (bagian dari XAMPP).
  * **Control Version:** Git (dengan repository di GitHub/GitLab/Bitbucket).

### 5.2. Lingkungan Pengembangan

  * **Sistem Operasi:** Windows 10.
  * **IDE/Code Editor:** Visual Studio Code.
  * **XAMPP:** Sebagai *local development environment* (Apache, MySQL, PHP).
  * **Composer:** Untuk manajemen dependensi PHP.
  * **Node.js:** Untuk menjalankan NPM/Yarn (dibutuhkan Laravel Mix/Vite untuk kompilasi aset CSS/JS).

### 5.3. Struktur Proyek (Standar Laravel)

```
bus-ticket-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/ (Logika bisnis dan render Blade)
│   │   ├── Middleware/
│   │   ├── Requests/ (Validasi form)
│   ├── Models/ (Interaksi Database - Eloquent)
│   ├── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/ (Definisi skema database)
│   ├── seeders/ (Data dummy)
├── public/ (Aset publik: CSS, JS, Gambar)
├── resources/
│   ├── css/
│   ├── js/ (JavaScript kustom / Vanilla JS)
│   ├── views/ (File .blade.php untuk tampilan)
│   │   ├── layouts/ (Layout dasar)
│   │   ├── auth/ (Login, Register)
│   │   ├── user/ (Halaman user)
│   │   ├── admin/ (Dashboard admin)
│   │   └── owner/ (Dashboard owner)
│   └── sass/
├── routes/
│   ├── web.php (Semua routing aplikasi)
│   └── api.php (Opsional, jika ada API khusus untuk integrasi eksternal)
├── storage/ (Upload file, logs, dll)
├── tests/
├── vendor/
├── .env
├── package.json
├── composer.json
└── README.md
```

## 6\. Penyimpanan Data dan File

### 6.1. Database (MySQL)

  * Semua data terstruktur (informasi pengguna, jadwal, pemesanan, dll.) akan disimpan dalam *database* MySQL.
  * **Penting:** Data sensitif seperti kata sandi akan disimpan dalam format *hashed*.

### 6.2. Penyimpanan File (Laravel Storage)

  * **Bukti Pembayaran:** Gambar bukti pembayaran yang diunggah pengguna akan disimpan di *disk* server (lokal) atau *cloud storage* (misal: AWS S3, Google Cloud Storage, jika skala besar). Laravel Filesystem akan digunakan untuk manajemen *file* ini. *Path* ke *file* akan disimpan di kolom `bukti_pembayaran_url` pada tabel `payments`.
  * **QR Code Tiket:** Gambar QR Code yang dihasilkan untuk setiap tiket akan disimpan di *disk* server dan *path*-nya disimpan di `qr_code_data` pada tabel `tickets` atau langsung di-*generate* *on-the-fly* saat diakses.

## 7\. Integrasi Eksternal (Opsional)

  * **Payment Gateway:** Jika tidak hanya mengandalkan transfer bank manual, integrasi dengan penyedia *payment gateway* (misal: Midtrans, DOKU, Xendit) akan sangat disarankan untuk otomatisasi verifikasi pembayaran. Integrasi ini akan dilakukan melalui paket Laravel atau HTTP *client* Guzzle.
  * **SMS Gateway/Email Service:** Untuk notifikasi transaksi kepada pengguna (konfirmasi pemesanan, tiket, pembatalan, *reschedule*). Laravel Notification atau Mail akan digunakan.

## 8\. Pengujian (Testing)

  * **Unit Testing:** Menguji fungsi-fungsi individual di *backend* (misalnya, validasi *controller*, logika model Eloquent, utilitas).
  * **Feature Testing:** Menguji alur fitur secara end-to-end dari sisi *backend* (misalnya, simulasi *request* HTTP ke *endpoint* dan memverifikasi respons serta perubahan *database*).
  * **Browser Testing (Opsional):** Menggunakan Laravel Dusk (berbasis Selenium) untuk menguji interaksi UI dan alur pengguna langsung di browser, untuk memastikan Blade *rendering* dan interaksi JavaScript minor bekerja dengan benar.
  * **Uji Kinerja:** Memastikan aplikasi dapat menangani jumlah pengguna dan transaksi yang diharapkan.
  * **Uji Keamanan:** Mengidentifikasi dan memperbaiki potensi kerentanan keamanan (misalnya, XSS, CSRF - Laravel memiliki perlindungan built-in yang perlu dipastikan aktif).

## 9\. Deployment

  * **Lingkungan Produksi:** Server Linux (Ubuntu/CentOS) dengan Nginx/Apache dan PHP-FPM.
  * **Database Server:** MySQL terpisah atau pada server yang sama.
  * **CI/CD (Continuous Integration/Continuous Deployment):** Disarankan untuk otomatisasi *deployment* (misal: GitHub Actions, GitLab CI/CD, Jenkins) untuk memastikan kode yang stabil selalu di-*deploy*.
  * **Monitoring:** Alat *monitoring* untuk kinerja server, *database*, dan aplikasi (misal: Laravel Telescope untuk *monitoring* internal).

## 10\. Jadwal Proyek (Contoh, Perkiraan Kasar)

  * **Fase 1: Perencanaan & Desain (2-3 Minggu)**
      * Finalisasi detail persyaratan.
      * Finalisasi ERD dan skema *database*.
      * Desain UI/UX (wireframe, mockup) khusus untuk Blade.
      * Perencanaan arsitektur modul Laravel.
  * **Fase 2: Pengembangan Backend & Blade Views (12-18 Minggu)**
      * Setup proyek Laravel 10.
      * Implementasi struktur *database* (migrations).
      * Implementasi autentikasi & otorisasi.
      * Pengembangan *controller* dan *model* untuk semua modul (Manajemen Master, Pemesanan, Pembayaran, Tiket, Pembatalan, Reschedule).
      * Pengembangan semua *view* Blade (form, tabel, detail, *dashboard* admin/owner).
      * Integrasi *frontend* Blade dengan *backend* Laravel (form submission, data display).
      * Implementasi validasi *server-side*.
      * Unit Testing & Feature Testing.
  * **Fase 3: Pengujian & Perbaikan Bug (3-4 Minggu)**
      * Pengujian Integrasi.
      * Pengujian End-to-End secara manual dan/atau menggunakan Laravel Dusk.
      * Uji Kinerja dan Keamanan.
      * Perbaikan *bug* dan optimasi kode.
  * **Fase 4: Deployment & Pelatihan (1-2 Minggu)**
      * Penyebaran aplikasi ke server produksi.
      * Konfigurasi server (Web server, PHP, Database).
      * Pelatihan Admin dan Owner dalam penggunaan sistem.
