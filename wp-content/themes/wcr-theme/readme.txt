=== WCR - Wardrobe Costume Rental Theme ===
Versi: 1.0.0
Dibutuhkan WordPress: 5.9 atau lebih baru
Diuji hingga: 6.5
Lisensi: GPLv2 atau lebih baru

== Deskripsi ==
Tema WordPress khusus untuk WCR (Wardrobe Costume Rental) — "Where Imagination Meets Craft".
Tema ini meniru desain landing page high-fidelity yang terdiri dari:
- Header dengan search bar, menu navigasi, dan avatar akun
- Hero section dengan judul, kutipan, dan dua gambar kostum
- Section "New Collection" (3 kartu produk)
- Section "Kategori Baju" (4 kategori: Baju MC/Penyanyi, Baju Wisuda, Baju Adat, Cosplay)
- Section "Artikel" (3 artikel terbaru dengan border bulat)
- Footer biru dengan brand, social media, link shop/company, dan form newsletter

== Cara Instalasi ==

1. KOMPRES FOLDER TEMA
   Kompres seluruh folder "wcr-theme" menjadi file .zip
   (Pastikan file style.css dan functions.php berada langsung di root zip, bukan di dalam sub-folder lagi)

2. UPLOAD VIA WP-ADMIN
   - Masuk ke wp-admin > Appearance > Themes > Add New > Upload Theme
   - Pilih file wcr-theme.zip lalu klik Install Now
   - Klik Activate

   ATAU VIA FTP:
   - Upload folder "wcr-theme" ke /wp-content/themes/
   - Aktifkan tema di Appearance > Themes

3. SET HALAMAN DEPAN (FRONT PAGE)
   Tema ini menggunakan file front-page.php sehingga akan otomatis tampil
   sebagai halaman utama tanpa perlu setting tambahan
   (selama Settings > Reading > "Your homepage displays" diset ke "Your latest posts"
   ATAU pilih halaman statis apapun — front-page.php akan override otomatis oleh WordPress).

4. ATUR MENU NAVIGASI
   - Buka Appearance > Menus
   - Buat menu baru, tambahkan halaman: Home, Katalog, Artikel, Login
   - Set "Menu Utama" sebagai lokasi tampilan
   - (Opsional) Buat menu terpisah untuk "Footer Shop" dan "Footer Company"

5. UPLOAD GAMBAR HERO
   - Buka Appearance > Customize > Hero Section
   - Upload "Hero Image 1" dan "Hero Image 2" (foto model berkostum adat)
   - Edit judul & kutipan hero sesuai kebutuhan

6. TAMBAH KATEGORI BAJU
   - Buka Koleksi > Kategori Baju (taxonomy wcr_kategori)
   - Tambahkan 4 kategori: "Baju MC / Penyanyi", "Baju Wisuda", "Baju Adat", "Cosplay"
   - Upload thumbnail kategori via custom field "kategori_thumbnail" (meta) atau lewat plugin ACF jika diinstal

7. TAMBAH KOLEKSI BARU (NEW COLLECTION)
   - Buka menu "Koleksi" (custom post type wcr_koleksi) > Add New
   - Upload Featured Image
   - Tambahkan custom field meta_key "is_new_collection" dengan value "1"
     agar produk tampil di section "New Collection" pada homepage

8. TULIS ARTIKEL
   - Gunakan Posts > Add New seperti biasa
   - 3 artikel terbaru akan otomatis tampil di section "Artikel" pada homepage
   - Pasang Featured Image agar gambar artikel tampil

== Struktur File ==
wcr-theme/
├── style.css              (stylesheet utama + theme header)
├── functions.php          (setup tema, CPT, taxonomy, customizer, AJAX)
├── header.php             (navbar)
├── footer.php             (footer biru)
├── front-page.php         (homepage - HERO, New Collection, Kategori, Artikel)
├── index.php              (fallback template)
├── single.php             (halaman artikel tunggal)
├── page.php               (halaman statis)
├── archive.php            (halaman kategori/koleksi)
├── search.php             (hasil pencarian)
├── 404.php                (halaman tidak ditemukan)
├── comments.php           (form komentar)
└── assets/
    └── js/
        └── main.js         (hamburger menu mobile + AJAX newsletter)

== Catatan ==
- Tema ini TANPA plugin builder (Elementor dll), 100% native PHP WordPress (Classic Theme).
- Warna utama: Biru (#1A7FD4) sesuai mockup.
- Font: Playfair Display (judul hero) + Poppins (body & UI), dimuat dari Google Fonts.
- Custom Post Type "Koleksi" dan Taxonomy "Kategori Baju" sudah otomatis terdaftar saat tema diaktifkan.
- Newsletter form terhubung ke AJAX handler (wcr_newsletter) yang menyimpan email ke wp_options
  (silakan integrasikan ke Mailchimp/SendGrid/dll sesuai kebutuhan produksi).
