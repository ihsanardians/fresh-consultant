# Fresh Consultant — Custom WordPress Theme

**Fresh Consultant** merupakan tema WordPress custom dan responsif yang dikembangkan untuk **PT Fresh Galang Mandiri (Fresh Consultant)** sebagai bagian dari _Fullstack Developer Technical Test_.

Proyek ini dibuat dengan mengubah desain antarmuka yang diberikan menjadi website WordPress yang dapat digunakan dan dikelola melalui dashboard admin. Selain menampilkan informasi perusahaan dan katalog pelatihan, website ini juga dilengkapi fitur pencarian, filter pelatihan, halaman detail, serta formulir pendaftaran dengan proses pengiriman data menggunakan AJAX.

## Fitur Utama

### 1. Pengelolaan Data Pelatihan

- Menggunakan **Custom Post Type (CPT)** `pelatihan` agar data pelatihan dapat ditambahkan dan dikelola langsung melalui dashboard WordPress.
- Memiliki taxonomy `jenis_pelatihan` untuk membedakan kategori **Sertifikasi** dan **Non Sertifikasi**.
- Menggunakan CPT `pendaftaran` untuk menyimpan data peserta yang masuk.
- Dilengkapi _Custom Meta Box_ untuk menampilkan detail pendaftaran dalam bentuk tabel di halaman admin.

### 2. Katalog Pelatihan (`front-page.php`)

- Menampilkan daftar pelatihan yang tersedia di halaman utama.
- Mendukung pencarian berdasarkan judul pelatihan secara langsung.
- Menyediakan filter berdasarkan metode pelatihan (Online/Offline), lokasi, dan jenis sertifikasi.
- Memiliki data contoh (_fallback data_) agar katalog tetap menampilkan konten meskipun belum ada data pelatihan yang ditambahkan melalui dashboard.

### 3. Halaman Detail Pelatihan (`single-pelatihan.php`)

- Menampilkan informasi lengkap mengenai setiap pelatihan.
- Menggunakan navigasi tab yang tetap terlihat saat halaman digulir (_sticky navigation_) untuk berpindah antarbagian, seperti Deskripsi, Kurikulum, Persyaratan, Fasilitas, Training Method, dan Jadwal.
- Menyediakan accordion untuk menampilkan detail modul kurikulum.
- Menampilkan jadwal pelatihan dalam bentuk tabel.
- Dilengkapi sidebar formulir pendaftaran yang tetap berada di posisi layar saat halaman digulir (_sticky sidebar_).

### 4. Formulir Pendaftaran Multi-Step (`page-pendaftaran.php`)

- Menggunakan formulir pendaftaran dengan tiga tahap:
  1. Informasi Pelatihan
  2. Data PIC
  3. Konfirmasi
- Dilengkapi progress bar untuk menunjukkan tahapan pengisian.
- Memiliki transisi antar langkah agar proses pengisian lebih nyaman.
- Menampilkan ringkasan data sebelum formulir dikirim.

### 5. Pengiriman Formulir dan Validasi (`assets/js/main.js`)

- Memvalidasi data formulir di sisi client dan server.
- Mengirim data secara asynchronous menggunakan AJAX melalui `admin-ajax.php`.
- Menggunakan WordPress Nonce untuk membantu mengamankan proses pengiriman formulir.
- Menampilkan notifikasi (_toast notification_) untuk memberikan informasi ketika pengiriman berhasil atau mengalami kendala.

## Struktur Folder

```text
fresh-consultant/
├── assets/
│   ├── css/
│   │   └── custom.css          # Styling tambahan, warna brand, dan animasi
│   ├── js/
│   │   └── main.js             # Filter katalog, accordion, form, dan AJAX
│   └── images/                 # Aset gambar yang digunakan pada tema
├── template-parts/
│   └── card-pelatihan.php      # Template komponen kartu pelatihan
├── style.css                   # Informasi identitas tema WordPress
├── index.php                   # Template fallback utama
├── functions.php               # Registrasi CPT, Meta Box, enqueue assets, dan AJAX
├── header.php                  # Header dan navigasi website
├── footer.php                  # Footer dan notifikasi
├── front-page.php              # Halaman utama dan katalog pelatihan
├── single-pelatihan.php        # Halaman detail pelatihan
├── page-pendaftaran.php        # Halaman formulir pendaftaran
└── README.md                   # Dokumentasi proyek
```

## Kebutuhan Sistem

Sebelum menjalankan proyek, pastikan lingkungan pengembangan sudah memenuhi kebutuhan berikut:

- **WordPress:** 6.0 atau lebih baru
- **PHP:** 8.0 atau lebih baru
- **Database:** MySQL 5.7+ atau MariaDB 10.3+
- **Local Server:** Laragon, XAMPP, LocalWP, atau aplikasi sejenis
- **Koneksi Internet:** Digunakan untuk memuat Google Fonts (Plus Jakarta Sans) dan Tailwind CSS melalui CDN.

> Tema ini menggunakan Tailwind CSS CDN sehingga tidak memerlukan proses instalasi dependency melalui `npm install` maupun build step tambahan.

## Instalasi dan Penggunaan

### 1. Clone Repository

Pastikan WordPress sudah terpasang di komputer. Buka terminal, kemudian masuk ke direktori `wp-content/themes/` dan jalankan perintah berikut:

```bash
cd /path/to/wordpress/wp-content/themes/
git clone https://github.com/ihsanardians/fresh-consultant.git
```

Jika tidak menggunakan Git, repository juga dapat diunduh dalam format ZIP. Ekstrak file tersebut ke direktori `wp-content/themes/` dengan nama folder `fresh-consultant`.

### 2. Aktifkan Tema WordPress

1. Buka dashboard WordPress melalui `http://nama-domain-lokal.test/wp-admin`.
2. Masuk ke menu **Appearance → Themes**.
3. Cari tema **Fresh Consultant Theme**.
4. Klik **Activate** untuk mengaktifkan tema.

### 3. Atur Permalink

Pengaturan permalink diperlukan agar halaman detail pelatihan dan URL Custom Post Type dapat diakses dengan benar.

1. Buka menu **Settings → Permalinks**.
2. Pilih opsi **Post name** (`/%postname%/`).
3. Klik **Save Changes**.

### 4. Buat Halaman Pendaftaran

Agar formulir pendaftaran dapat diakses melalui halaman tersendiri, buat halaman baru di WordPress.

1. Buka menu **Pages → Add New**.
2. Beri judul **Pendaftaran**.
3. Pastikan slug halaman menggunakan `pendaftaran`.
4. Klik **Publish**.

Setelah halaman dibuat, formulir pendaftaran dapat diakses melalui URL `/pendaftaran/` dan tombol navigasi yang mengarah ke halaman tersebut.

### 5. Menambahkan Data Pelatihan

Halaman utama sudah dilengkapi data contoh sehingga katalog tetap dapat ditampilkan meskipun database belum memiliki data pelatihan.

Untuk menambahkan data pelatihan sendiri:

1. Buka menu **Pelatihan → Add New** di dashboard WordPress.
2. Masukkan judul dan deskripsi pelatihan.
3. Tambahkan Featured Image jika diperlukan.
4. Pilih kategori pada bagian **Jenis Pelatihan**, yaitu Sertifikasi atau Non Sertifikasi.
5. Klik **Publish**.

Data yang sudah ditambahkan akan muncul di katalog dan dapat dibuka untuk melihat halaman detail pelatihan.

### 6. Melihat Data Pendaftaran

Untuk memeriksa data peserta yang telah mengirimkan formulir:

1. Buka halaman detail salah satu pelatihan atau halaman Pendaftaran.
2. Isi formulir dan kirimkan data.
3. Jika pengiriman berhasil, buka dashboard WordPress.
4. Masuk ke menu **Data Pendaftaran**.
5. Pilih salah satu data untuk melihat rincian informasi pendaftar melalui tabel yang tersedia.

## Penggunaan AI dalam Pengembangan

Selama pengerjaan proyek ini, AI (Google Gemini) digunakan sebagai alat bantu untuk beberapa bagian implementasi teknis, terutama yang berkaitan dengan fungsionalitas WordPress dan JavaScript.

Bagian yang menggunakan bantuan AI meliputi:

- **Backend WordPress (`functions.php`):** Membantu menyusun struktur awal registrasi Custom Post Type (`pelatihan` dan `pendaftaran`), pembuatan Custom Meta Box, serta handler AJAX untuk menerima dan memproses data formulir.
- **JavaScript (`assets/js/main.js`):** Membantu menyusun logika interaksi pada katalog pelatihan, accordion kurikulum, perpindahan langkah formulir, validasi input, dan pengiriman data menggunakan Fetch API.

Sementara itu, penyusunan struktur folder, pembagian template WordPress, implementasi tampilan, serta penyesuaian styling dan responsivitas dikerjakan secara manual berdasarkan desain yang diberikan.

Kode yang dihasilkan dengan bantuan AI juga tidak langsung digunakan begitu saja. Setiap bagian disesuaikan kembali dengan kebutuhan proyek, kemudian diuji melalui lingkungan lokal menggunakan Laragon. Pengujian dan perbaikan dilakukan terutama pada alur pendaftaran, validasi data, serta routing halaman agar seluruh fitur dapat berjalan sesuai fungsinya.

---

## Usage Notice

This project was developed solely for the Fullstack Developer Technical Test at PT Arena Wisata Mandiri.

The source code and project files are provided for recruitment evaluation purposes only. Any use, modification, distribution, or implementation of this project for commercial or production purposes requires prior approval from the developer.
