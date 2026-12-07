# Fresh Consultant - Tema WordPress

Tema WordPress kustom untuk katalog dan pendaftaran program pelatihan **PT Fresh Galang Mandiri (Fresh Consultant)**, dikerjakan sebagai bagian dari tes tahap pertama Fullstack Website Developer PT Arena Wisata Mandiri.

Tema ini mencakup halaman utama perusahaan dan tiga halaman inti sesuai desain referensi serta seluruh template standar WordPress:

1. **Halaman Beranda (`front-page.php`)**
   Hero banner perusahaan 4:2 dengan header transparan di puncak halaman, ringkasan layanan *Program Sertifikasi* dan *Program Non Sertifikasi*, 6 program pelatihan terbaru, artikel terbaru, serta CTA pendaftaran.
2. **Halaman Daftar Pelatihan (`archive-pelatihan.php`, `taxonomy.php`, `template-parts/training-listing.php`)**
   Dapat diakses melalui dropdown **Pelatihan** (*Semua Pelatihan*, *Sertifikasi*, *Non Sertifikasi*) di `/pelatihan/`. Dilengkapi hero 4:2, pencarian kata kunci, 5 filter dropdown kustom (Kategori, Metode, Sertifikasi, Lokasi, Urutan), bagian *Sertifikasi* dan *Non Sertifikasi*, paginasi per bagian, serta pembaruan hasil berbasis `fetch()` dengan status loading, kosong, dan error.
3. **Halaman Detail Pelatihan (`single-pelatihan.php`)**
   Ringkasan pelatihan, meta strip rata kiri sejajar horizontal (penyelenggara, tanggal/durasi, lokasi), tab navigasi sticky dengan scrollspy, akordeon modul kurikulum, daftar persyaratan, fasilitas, metode pelatihan, tabel jadwal tersedia (reflow menjadi kartu di layar sempit), formulir pendaftaran di sidebar, dan daftar 3 pelatihan terkait.
4. **Halaman Pendaftaran Bertahap (`page-templates/pendaftaran.php`)**
   Formulir 3 langkah (*Kebutuhan Pelatihan*, *Data Kontak*, *Detail Pelaksanaan*) dengan progress bar, validasi `on-blur` + *real-time* + saat submit di sisi klien dan server, notifikasi sukses/gagal (inline alert berikon + toast notification animasi), serta dukungan fallback tanpa JavaScript lewat `admin-post.php`.
5. **Halaman Tentang Kami, Artikel, Aktivitas, dan Kontak (`page.php`, `index.php`)**
   Dilengkapi hero banner 4:2 (`1600×800`), header transparan di top halaman, dan layout responsif.

## Struktur Proyek

```text
.
├── docker-compose.yml            # Lingkungan lokal WordPress 6 + PHP 8.3 + MariaDB 11 + WP-CLI
├── README.md
└── fresh-consultant/             # Folder tema WordPress
    ├── style.css
    ├── functions.php
    ├── header.php
    ├── footer.php
    ├── front-page.php
    ├── archive-pelatihan.php
    ├── taxonomy.php
    ├── single-pelatihan.php
    ├── index.php / page.php / single.php / search.php / 404.php
    ├── page-templates/
    │   └── pendaftaran.php
    ├── template-parts/
    │   ├── training-listing.php
    │   └── training-card.php
    ├── inc/
    │   ├── setup.php             # Theme support, menu, enqueue CSS/JS
    │   ├── icons.php             # Ikon SVG inline
    │   ├── post-types.php        # CPT pelatihan, taksonomi, CPT privat fc_pendaftaran
    │   ├── meta-boxes.php        # Meta box detail pelatihan (modul, jadwal, dll.)
    │   ├── customizer.php        # Pengaturan hero, kontak, media sosial, logo footer
    │   ├── template-tags.php     # Helper logo, menu fallback, tanggal, paginasi
    │   ├── training-query.php    # Parsing filter GET dan query pelatihan
    │   ├── registration.php      # Validasi, rate limit, honeypot, simpan DB, email
    │   └── demo-content.php      # Seeder otomatis 20 contoh pelatihan & halaman inti
    └── assets/
        ├── css/main.css
        ├── images/               # Logo, lencana ALPK3/ISO, foto pelatihan, banner hero 4:2
        └── js/main.js
```

## Cara Instalasi

### Opsi 1: Menjalankan Secara Lokal dengan Docker (Disarankan)

Prasyarat: Docker Desktop terpasang dan berjalan.

1. Clone repository ini lalu masuk ke direktori proyek:
   ```bash
   git clone <URL-REPO-ANDA>
   cd tes-tema-wordpress
   ```
2. Jalankan container WordPress dan MariaDB:
   ```bash
   docker compose up -d
   ```
3. Instal WordPress, aktifkan tema `fresh-consultant`, dan atur permalink lewat WP-CLI:
   ```bash
   docker compose --profile tools run --rm wpcli wp core install --url=http://localhost:8080 --title="Fresh Consultant" --admin_user=admin --admin_password=admin --admin_email=admin@example.com --skip-email
   docker compose --profile tools run --rm wpcli wp theme activate fresh-consultant
   docker compose --profile tools run --rm wpcli wp rewrite structure '/%postname%/' --hard
   ```
4. Buka `http://localhost:8080` di browser. Saat tema diaktifkan pertama kali, 20 contoh program pelatihan (14 Sertifikasi, 6 Non Sertifikasi) dan halaman inti (`Pendaftaran`, `Tentang Kami`, `Artikel`, `Kontak`) otomatis dibuat agar semua fitur bisa langsung diuji.
5. Untuk masuk ke WP Admin, buka `http://localhost:8080/wp-admin` (username `admin`, password `admin`).

### Opsi 2: Memasang di WordPress yang Sudah Ada

1. Salin folder `fresh-consultant/` ke direktori `wp-content/themes/` pada instalasi WordPress Anda (PHP 7.4+, WordPress 6.2+).
2. Masuk ke **WP Admin > Appearance > Themes**, lalu aktifkan **Fresh Consultant**.
3. Buka **Settings > Permalinks**, pilih **Post name**, lalu klik **Save Changes** agar URL `/pelatihan/` dan `/pendaftaran/` terbaca.

## Pengelolaan Konten di WP Admin

- **Pelatihan**: Tambah atau ubah program di menu **Pelatihan**. Gunakan meta box *Detail Pelatihan* untuk mengisi penyelenggara, tanggal mulai, durasi, info singkat, modul (`# Judul Kelompok` diikuti baris materi), persyaratan, fasilitas, metode, dan jadwal (`Tanggal | Waktu | Lokasi`).
- **Pendaftaran Masuk**: Semua kiriman dari formulir halaman detail maupun formulir 3 langkah tersimpan sebagai entri privat di menu **Pendaftaran** (tidak dapat diakses publik maupun lewat REST API).
- **Tampilan & Aset Gambar**: Logo, foto latar hero, foto ilustrasi pendaftaran, logo legalitas footer (ALPK3/ISO), informasi kontak, dan tautan media sosial (LinkedIn, Instagram, Facebook, YouTube, TikTok) dapat diubah di **Appearance > Customize > Pengaturan Fresh Consultant** (serta **Site Identity** untuk logo utama). Tema sudah menyertakan aset bawaan di `assets/images/` agar langsung tampil rapi setelah aktivasi.

## Penjelasan Penggunaan AI

Sesuai ketentuan tes, berikut rincian bagian yang dibantu AI dan bagian yang diperiksa, diperbaiki, serta diverifikasi sendiri:

### Bagian yang dibantu AI
- Penyusunan kerangka awal file tema WordPress (`functions.php`, `inc/setup.php`, registrasi CPT `pelatihan` dan 4 taksonomi, serta template standar `index.php`, `page.php`, `single.php`, `search.php`, `404.php`).
- Pembuatan draf awal CSS responsif (`assets/css/main.css`), ikon SVG inline (`inc/icons.php`), dan skrip interaksi (`assets/js/main.js`) untuk modal pencarian, drawer menu seluler, akordeon kurikulum, serta formulir pendaftaran 3 langkah.
- Pembuatan data contoh pelatihan di `inc/demo-content.php` berdasarkan daftar pelatihan K3 umum agar paginasi dan filter bisa diuji langsung.

### Bagian yang diperbaiki dan diverifikasi sendiri
- **Perataan hero di halaman daftar**: Pada hasil render pertama di desktop 1440px, teks hero sempat ikut terpusat karena kelas `.fc-container` dan `.fc-hero__content` (`max-width: 680px`) digabung pada elemen yang sama. Diperbaiki dengan memisahkan wrapper `.fc-hero__content` di dalam `.fc-container` agar sejajar kiri mengikuti logo dan kolom pencarian seperti pada desain.
- **Keamanan DOM XSS pada error fallback filter (`assets/js/main.js`)**: Draf awal menyusun tautan *Muat ulang halaman* memakai `innerHTML` dengan string `url`. Diperbaiki menggunakan `document.createElement()` dan `replaceChildren()` agar URL dari `window.location` tidak pernah dievaluasi sebagai HTML.
- **Keamanan header email & privasi pendaftar (`inc/registration.php`, `inc/post-types.php`)**: Memastikan CPT `fc_pendaftaran` berstatus `private` dan `show_in_rest => false` (diverifikasi `/wp-json/wp/v2/fc_pendaftaran` mengembalikan HTTP 404), membersihkan karakter khusus RFC 5322 pada header `Reply-To`, serta menambahkan rate limiting per IP berbasis `REMOTE_ADDR` dan honeypot anti-spam.
- **Format tautan WhatsApp di admin**: Memperbaiki konversi nomor lokal `08xx` menjadi `628xx` saat membuat tautan `wa.me` di tampilan detail pendaftar WP Admin.
- **Kontras warna WCAG AA dan aksesibilitas**: Menguji seluruh pasangan warna teks terhadap latar belakang menggunakan skrip pemeriksa rasio kontras WCAG 2.x (seluruh teks normal > 4.5:1, batas kontrol input 3.5:1), mengganti teks abu-abu terlalu tipis dengan `#4B5563` (7.56:1 di atas putih), menambahkan tombol menu berlabel *Menu* untuk layar kecil, serta memastikan fokus keyboard dan penutupan dialog dengan tombol `Escape`.
- **Perbaikan bug double-encoding paginasi & optimasi query**: Menghapus `rawurlencode()` ganda sebelum `add_query_arg()` di `inc/training-query.php`, menambahkan `static` cache pada `fc_menu_fallback()` / `fc_cta_url()` agar tidak mengulang query yang sama 3 kali per halaman, serta menambahkan `no_found_rows => true` pada query non-paginasi.
- **Penyesuaian desain, responsivitas gambar, dan interaksi**: Memastikan hero 4:2 `width: 100%` (full-bleed pada layar `1920px+`), menyamakan font **Plus Jakarta Sans** dan warna panel detail sesuai desain, membatasi ukuran gambar di tablet/mobile agar tidak mendominasi layar, menambahkan reflow kartu tabel jadwal di mobile, efek transisi halaman & scroll-reveal (menghormati `prefers-reduced-motion`), serta validasi `on-blur` + notifikasi sukses/gagal berikon.
