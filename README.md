# Website E-Commerce CV Karunia Abadi

## Deskripsi Proyek

Website E-Commerce CV Karunia Abadi merupakan aplikasi berbasis web yang dikembangkan untuk mendukung penjualan produk baut, mur, ring, sekrup, dan alat teknik secara online.

Aplikasi menyediakan fasilitas bagi pelanggan untuk mencari produk, melakukan pembelian, melakukan pembayaran melalui Midtrans, serta memilih layanan pengiriman melalui integrasi RajaOngkir. Administrator dapat mengelola produk, harga, stok, pesanan, pembayaran, pengiriman, dan laporan penjualan.

Proyek ini dikembangkan dalam rangka memenuhi tugas mata kuliah Projek Perangkat Lunak (PPL), Program Studi Pendidikan Komputer, Universitas Lambung Mangkurat.

## Fitur Aplikasi

### Pelanggan

- Registrasi, login, logout, dan reset kata sandi.
- Katalog produk.
- Pencarian dan filter produk berdasarkan kategori, material, dan ukuran.
- Informasi detail produk, harga, dan stok.
- Penerapan harga normal dan harga grosir.
- Keranjang belanja.
- Beli Sekarang.
- Produk Favorit.
- Pengelolaan profil pelanggan.
- Pengelolaan alamat pengiriman.
- Checkout dan ringkasan pembayaran.
- Pembayaran melalui Midtrans Snap.
- Pengecekan ongkos kirim melalui RajaOngkir.
- Pemilihan ekspedisi dan layanan pengiriman.
- Riwayat dan detail pesanan.
- Informasi nomor resi dan perkembangan pengiriman.
- Konfirmasi penerimaan pesanan.

### Administrator

- Dashboard administrator.
- Pengelolaan data master kategori, material, dan satuan.
- Pengelolaan produk.
- Pengelolaan harga normal dan grosir.
- Pengelolaan stok produk.
- Pengelolaan pesanan pelanggan.
- Pengelolaan pembayaran.
- Pemeriksaan dan rekonsiliasi pembayaran Midtrans.
- Pengelolaan data wilayah.
- Pengelolaan pengiriman ekspedisi.
- Pengelolaan informasi nomor resi.
- Riwayat transaksi.
- Laporan penjualan.
- Ekspor laporan dalam format PDF dan Excel.

## Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend Framework | Laravel 12 |
| Bahasa Pemrograman | PHP |
| Template Engine | Blade |
| Frontend | HTML, CSS, JavaScript |
| Database | MariaDB/MySQL |
| Lingkungan Pengembangan | XAMPP |
| Dependency Manager | Composer |
| Frontend Build Tool | Vite |
| Payment Gateway | Midtrans Snap |
| Shipping Service | RajaOngkir Komerce |
| Ekspor PDF | Laravel DomPDF |
| Ekspor Excel | Laravel Excel |
| Automated Testing | PHPUnit |
| Testing Database | SQLite In-Memory |
| Version Control | Git |
| Repository | GitHub |
| Webhook Proxy | Caddy |
| HTTPS Tunnel untuk Pengujian | Cloudflare Tunnel |

## Persyaratan Sistem

Sebelum melakukan instalasi, pastikan perangkat lunak dan layanan berikut tersedia:

- PHP versi 8.2 atau lebih baru.
- Composer.
- MariaDB atau MySQL.
- Git.
- XAMPP atau lingkungan pengembangan PHP yang sesuai.
- Node.js dan npm apabila diperlukan untuk pengelolaan aset melalui Vite.
- Ekstensi PHP yang diperlukan oleh Laravel dan dependensi proyek.
- Akun Midtrans untuk integrasi pembayaran.
- Akun RajaOngkir untuk integrasi pengiriman.
- Struktur basis data awal yang kompatibel dengan aplikasi.

## Instalasi Aplikasi

### 1. Clone Repository

Unduh repository menggunakan perintah:

`git clone https://github.com/Mubarak-06/ProyekPPL.git`

Masuk ke direktori proyek:

`cd ProyekPPL`

### 2. Instalasi Dependensi

Pasang dependensi PHP menggunakan Composer:

`composer install`

Apabila diperlukan untuk pengelolaan aset frontend, jalankan:

`npm install`

`npm run build`

### 3. Konfigurasi Environment

Untuk instalasi baru yang belum memiliki file .env, salin file .env.example menjadi .env.

Pada Windows PowerShell:

`Copy-Item .env.example .env`

Pada Linux:

`cp .env.example .env`

Buat application key untuk instalasi baru yang belum memiliki APP_KEY:

`php artisan key:generate`

Jangan mengganti APP_KEY atau menimpa file .env pada instalasi yang sudah berjalan.

### 4. Konfigurasi Database

Jalankan layanan MariaDB atau MySQL, kemudian siapkan basis data yang akan digunakan oleh aplikasi.

Sesuaikan konfigurasi berikut pada file .env.

| Variabel | Contoh atau Keterangan |
|---|---|
| DB_CONNECTION | mysql |
| DB_HOST | 127.0.0.1 |
| DB_PORT | Sesuai port layanan database |
| DB_DATABASE | db_ppl |
| DB_USERNAME | Sesuai akun database |
| DB_PASSWORD | Sesuai password database |

**Catatan penting:** repository belum menyediakan seluruh struktur basis data awal melalui migration maupun file SQL. Beberapa migration membutuhkan tabel dasar yang sudah tersedia sebelumnya, seperti tabel produk dan alamat.

Instalasi baru membutuhkan struktur basis data awal yang kompatibel. Apabila menggunakan hasil export SQL dari instalasi sebelumnya, lakukan pemeriksaan terlebih dahulu terhadap struktur tabel, data, dan riwayat migration.

Periksa status migration menggunakan:

`php artisan migrate:status`

Setelah struktur basis data, riwayat migration, dan backup dipastikan sesuai, migration yang belum diterapkan dapat dijalankan menggunakan:

`php artisan migrate`

Jangan menjalankan migrate:fresh, migrate:refresh, db:wipe, atau mengimpor SQL yang menimpa basis data operasional tanpa pemeriksaan dan pencadangan.

### 5. Konfigurasi Storage

Apabila symbolic link storage belum tersedia, jalankan:

`php artisan storage:link`

Symbolic link digunakan untuk mendukung akses terhadap berkas publik yang disimpan oleh aplikasi.

Apabila symbolic link sudah tersedia dan berfungsi, tidak perlu membuatnya kembali.

### 6. Penyediaan Data Wilayah

Data wilayah Indonesia tersedia pada:

`database/data/wilayah.csv`

Aplikasi menyediakan Artisan Command untuk mengimpor data wilayah tanpa mengganti ID wilayah lama.

Setelah struktur basis data tersedia dan telah dicadangkan, lakukan pemeriksaan awal menggunakan:

`php artisan wilayah:import --dry-run`

Tinjau hasil pemeriksaan tersebut sebelum melakukan impor.

Untuk menjalankan proses impor wilayah:

`php artisan wilayah:import`

Proses impor hanya dilakukan apabila diperlukan dan setelah struktur basis data dipastikan kompatibel.

### 7. Penyediaan Data Awal

Aplikasi menyediakan dua file seeder.

| Seeder | Keterangan |
|---|---|
| DatabaseSeeder.php | Membuat akun pengguna pengujian melalui factory. |
| ProdukContohBerandaSeeder.php | Menyediakan produk contoh untuk halaman beranda. |

Seeder tersebut bukan pengganti struktur basis data awal yang belum tersedia.

Seeder pengujian dan produk contoh tidak boleh dijalankan secara sembarangan pada basis data operasional.

## Konfigurasi Midtrans

Midtrans Snap digunakan sebagai layanan payment gateway untuk mendukung pembayaran transaksi pelanggan.

Konfigurasi layanan tersedia pada:

`config/services.php`

Nilai konfigurasi diatur melalui file .env.

### Variabel Environment Midtrans

| Variabel | Keterangan |
|---|---|
| MIDTRANS_SERVER_KEY | Server key Midtrans. |
| MIDTRANS_CLIENT_KEY | Client key Midtrans. |
| MIDTRANS_IS_PRODUCTION | Menentukan penggunaan mode Sandbox atau Production. |
| MIDTRANS_SIGNATURE_SECRET_KEY | Konfigurasi kunci rahasia terkait signature. |
| MIDTRANS_SANDBOX_MERCHANT_ID | Identitas merchant Midtrans Sandbox. |
| MIDTRANS_SANDBOX_CA_BUNDLE | Konfigurasi CA bundle Sandbox apabila diperlukan. |
| MIDTRANS_SANDBOX_CHANNELS | Daftar kandidat kanal pembayaran Sandbox. |
| MIDTRANS_SANDBOX_VERIFIED_CHANNELS | Daftar kanal Sandbox yang telah diverifikasi. |

### Konfigurasi Default Midtrans

| Komponen | Nilai Default |
|---|---|
| Mode Production | false |
| Masa berlaku halaman Snap | 15 menit |
| Kandidat kanal Sandbox | bca_va,bni_va,bri_va,echannel,dana,other_qris |
| Kanal Sandbox terverifikasi | Kosong |

Pada lingkungan pengembangan dan pengujian, gunakan:

`MIDTRANS_IS_PRODUCTION=false`

### Kanal Pembayaran

Kandidat kanal pembayaran yang tersedia dalam konfigurasi meliputi:

- BCA Virtual Account.
- BNI Virtual Account.
- BRI Virtual Account.
- Mandiri Bill Payment.
- DANA.
- Other QRIS.

Ketersediaan kanal pembayaran bergantung pada konfigurasi akun Midtrans, dukungan aplikasi, dan hasil verifikasi Sandbox.

Kanal hanya dimasukkan ke dalam MIDTRANS_SANDBOX_VERIFIED_CHANNELS setelah berhasil diuji dan disetujui.

### Webhook Midtrans

Endpoint notifikasi pembayaran yang digunakan adalah:

`POST /api/webhooks/midtrans`

Format Payment Notification URL:

`https://<host-aplikasi>/api/webhooks/midtrans`

Endpoint membutuhkan alamat HTTPS yang dapat dijangkau oleh layanan Midtrans untuk menerima notifikasi pembayaran secara langsung.

Aplikasi menggunakan mekanisme verifikasi server untuk memeriksa informasi transaksi, status pembayaran, nominal pembayaran, dan kesesuaian identitas transaksi.

Notifikasi pembayaran tidak langsung dianggap sebagai bukti pembayaran berhasil sebelum melalui proses verifikasi yang ditentukan oleh sistem.

Untuk pengujian webhook pada lingkungan lokal, proyek menyediakan dokumentasi penggunaan Caddy dan Cloudflare Tunnel.

File konfigurasi Caddy tersedia pada:

`ops/midtrans/Caddyfile`

Penggunaan tunnel untuk webhook tidak berarti seluruh website telah di-deploy ke lingkungan produksi.

### Sinkronisasi Pembayaran

Aplikasi menyediakan Artisan Command:

`php artisan midtrans:sync-pending`

Perintah tersebut digunakan untuk memeriksa status pembayaran Midtrans Sandbox yang masih menunggu.

Sinkronisasi membutuhkan konfigurasi Sandbox, server key, client key, dan merchant ID yang sesuai.

### Laravel Scheduler

Penjadwalan sinkronisasi pembayaran dikonfigurasi pada:

`routes/console.php`

| Konfigurasi | Keterangan |
|---|---|
| Command | midtrans:sync-pending |
| Interval | Setiap 5 menit |
| Scheduling Method | everyFiveMinutes() |
| Overlap Protection | withoutOverlapping(10) |
| Masa berlaku penguncian | 10 menit |

Untuk melihat daftar tugas terjadwal:

`php artisan schedule:list`

Untuk menjalankan scheduler secara lokal:

`php artisan schedule:work`

Scheduler dijalankan pada terminal terpisah dengan konfigurasi lingkungan yang sesuai.

Pada lingkungan server, scheduler dapat dijalankan melalui mekanisme penjadwalan sistem yang memanggil php artisan schedule:run setiap menit.

Panduan selengkapnya tersedia pada [Dokumentasi Midtrans Snap Sandbox](docs/midtrans-snap-sandbox.md).

## Konfigurasi RajaOngkir

RajaOngkir Komerce digunakan untuk mendukung pengecekan ongkos kirim, pemilihan ekspedisi, dan pengelolaan informasi pengiriman.

Integrasi layanan ditangani melalui:

`app/Services/RajaOngkirService.php`

Konfigurasi layanan tersedia pada:

`config/services.php`

### Variabel Environment RajaOngkir

| Variabel | Keterangan |
|---|---|
| RAJAONGKIR_API_KEY | API key untuk mengakses layanan RajaOngkir. |
| RAJAONGKIR_BASE_URL | Alamat dasar layanan API. |
| RAJAONGKIR_ORIGIN_ID | Identitas lokasi asal pengiriman. |
| RAJAONGKIR_COURIERS | Daftar ekspedisi yang digunakan. |
| RAJAONGKIR_SIMULASI_PENGIRIMAN | Pengaturan mode simulasi pengiriman. |

### Konfigurasi Default RajaOngkir

| Komponen | Nilai Default |
|---|---|
| Base URL | https://rajaongkir.komerce.id/api/v1 |
| Ekspedisi | jne:jnt |
| Connection Timeout | 5 detik |
| Request Timeout | 20 detik |
| Cache Data | 7 hari |
| Cache Kutipan Ongkos Kirim | 15 menit |
| Simulasi Pengiriman | false |

Konfigurasi harus disesuaikan dengan akun RajaOngkir, lokasi asal pengiriman, serta ekspedisi yang digunakan oleh CV Karunia Abadi.

### Mekanisme Pengiriman

Integrasi RajaOngkir mendukung proses:

1. Penentuan lokasi asal pengiriman.
2. Penentuan alamat tujuan pengiriman.
3. Perhitungan berat produk.
4. Pengecekan ongkos kirim.
5. Pemilihan ekspedisi dan layanan pengiriman.
6. Perhitungan total pembayaran.
7. Penyimpanan informasi pengiriman pada pesanan.
8. Pengelolaan nomor resi dan perkembangan pengiriman.

Aplikasi juga menerapkan caching untuk mengurangi permintaan API yang berulang serta pemeriksaan masa berlaku kutipan ongkos kirim.

Mode simulasi digunakan untuk kebutuhan pengujian dan tidak dianggap sebagai bukti pengiriman aktual.

## Menjalankan Aplikasi

Pastikan layanan basis data telah berjalan dan konfigurasi aplikasi sudah sesuai.

Jalankan server pengembangan Laravel:

`php artisan serve --host=127.0.0.1 --port=8000`

Aplikasi dapat diakses melalui browser.

| Halaman | URL Lokal |
|---|---|
| Beranda | http://127.0.0.1:8000 |
| Katalog Produk | http://127.0.0.1:8000/produk |
| Login | http://127.0.0.1:8000/login |
| Registrasi | http://127.0.0.1:8000/daftar |
| Keranjang | http://127.0.0.1:8000/keranjang |
| Akun Pelanggan | http://127.0.0.1:8000/akun |
| Riwayat Pesanan | http://127.0.0.1:8000/pesanan |
| Dashboard Admin | http://127.0.0.1:8000/admin/dashboard |

Server Artisan digunakan untuk lingkungan pengembangan lokal dan bukan sebagai web server produksi.

## Pembuatan Akun Administrator

Aplikasi menggunakan sistem autentikasi bersama antara pelanggan dan administrator.

Hak administrator ditentukan melalui kolom is_admin pada tabel users.

Untuk membuat akun administrator baru pada basis data yang telah disiapkan, jalankan:

`php artisan admin:buat admin@karuniaabadi.test`

Masukkan password dan konfirmasi password melalui terminal interaktif.

Password administrator harus memiliki panjang 12–255 karakter dan dimasukkan melalui input tersembunyi.

Perintah tersebut:

- Membuat akun administrator baru.
- Menyimpan password dalam bentuk hash.
- Menolak email yang sudah terdaftar.
- Tidak mengubah password akun lama.
- Tidak mengubah hak akses akun lama.
- Tidak menerima password melalui argumen perintah.

Setelah akun tersedia, administrator dapat mengakses halaman login yang sama dengan pelanggan.

Administrator akan diarahkan menuju dashboard admin setelah berhasil melakukan login.

Panduan selengkapnya tersedia pada [Dokumentasi Administrator](docs/admin.md).

## Struktur Direktori

| Direktori atau File | Keterangan |
|---|---|
| app/Http/Controllers/Pelanggan | Controller untuk fitur pelanggan. |
| app/Http/Controllers/Admin | Controller untuk fitur administrator. |
| app/Http/Middleware | Pengaturan autentikasi dan pembatasan akses. |
| app/Models | Model dan relasi basis data. |
| app/Services | Logika layanan dan integrasi eksternal. |
| app/Console/Commands | Artisan Command khusus proyek. |
| bootstrap | Inisialisasi aplikasi Laravel. |
| config | Konfigurasi aplikasi dan layanan eksternal. |
| database/migrations | Perubahan struktur basis data. |
| database/seeders | Mekanisme penyediaan data melalui seeder. |
| database/data | Data pendukung, termasuk data wilayah. |
| resources/views/pelanggan | Antarmuka pelanggan berbasis Blade. |
| resources/views/admin | Antarmuka administrator berbasis Blade. |
| public | Aset publik dan entry point aplikasi. |
| routes | Definisi rute dan penjadwalan aplikasi. |
| storage | Penyimpanan log, cache, dan berkas aplikasi. |
| tests/Feature | Pengujian fitur dan integrasi aplikasi. |
| tests/Unit | Pengujian unit aplikasi. |
| docs | Dokumentasi pendukung proyek. |
| ops | Konfigurasi operasional aplikasi. |
| vendor | Dependensi PHP. |
| .env.example | Contoh konfigurasi environment. |
| composer.json | Konfigurasi dependensi PHP. |
| package.json | Konfigurasi dependensi frontend. |
| phpunit.xml | Konfigurasi pengujian PHPUnit. |
| README.md | Dokumentasi utama proyek. |

## Struktur Basis Data

Aplikasi menggunakan MariaDB/MySQL sebagai basis data relasional.

Berdasarkan pemeriksaan repository pada commit d77da06, terdapat:

- 21 file database migration.
- 2 file database seeder.
- 16 model Laravel.
- 3 file Artisan Command khusus proyek.

### Model Aplikasi

| Model | Keterangan |
|---|---|
| User | Data pelanggan dan administrator. |
| Alamat | Alamat pelanggan. |
| Produk | Informasi produk. |
| Kategori | Kategori produk. |
| Material | Material produk. |
| Satuan | Satuan produk. |
| HargaGrosir | Tingkatan harga grosir. |
| Pesanan | Informasi pesanan. |
| DetailPesanan | Rincian produk dalam pesanan. |
| Pembayaran | Informasi pembayaran. |
| Pengiriman | Informasi pengiriman. |
| Kelurahan | Data kelurahan. |
| RiwayatPengiriman | Riwayat perkembangan pengiriman. |
| KendalaPengiriman | Informasi kendala pengiriman. |
| MidtransRekonsiliasi | Kasus rekonsiliasi pembayaran. |
| MidtransRekonsiliasiRiwayat | Riwayat tindakan rekonsiliasi. |

Tidak seluruh tabel basis data memiliki model tersendiri karena pengelolaan data juga dapat dilakukan melalui relasi model dan Query Builder.

### Database Migration

Migration mencakup perubahan struktur:

- Pengguna, sesi, cache, dan jobs.
- Pesanan dan detail pesanan.
- Pembayaran dan metode pembayaran.
- Profil pelanggan.
- Hak akses administrator.
- Metadata pembayaran Midtrans.
- Rekonsiliasi dan audit pembayaran.
- Produk Favorit.
- Data wilayah.
- Pengiriman ekspedisi.
- Riwayat dan kendala pengiriman.
- Penghapusan struktur pengiriman internal dan ongkos kirim manual.

Migration pengiriman internal tetap tersedia sebagai bagian dari riwayat perubahan basis data, meskipun mekanisme pengiriman terbaru menggunakan ekspedisi.

## Artisan Command

Aplikasi menyediakan beberapa perintah khusus untuk mendukung pengoperasian dan pemeliharaan sistem.

| Perintah | Fungsi |
|---|---|
| `php artisan admin:buat {email}` | Membuat akun administrator baru. |
| `php artisan wilayah:import --dry-run` | Pemeriksaan awal proses impor wilayah. |
| `php artisan wilayah:import` | Mengimpor data wilayah Indonesia. |
| `php artisan midtrans:sync-pending` | Memeriksa status pembayaran Midtrans Sandbox yang masih menunggu. |

## Pengujian Aplikasi

Pengujian otomatis dilakukan menggunakan PHPUnit.

Lingkungan pengujian standar menggunakan SQLite in-memory agar pengujian dapat dilakukan secara terisolasi dari basis data operasional.

Untuk menjalankan pengujian:

`php vendor/bin/phpunit`

Untuk menampilkan hasil pengujian secara terperinci:

`php vendor/bin/phpunit --testdox`

### Cakupan Pengujian

Pengujian mencakup:

- Autentikasi pelanggan dan administrator.
- Pembatasan hak akses.
- Katalog dan pencarian produk.
- Filter produk.
- Keranjang belanja.
- Produk Favorit.
- Harga grosir.
- Beli Sekarang.
- Profil dan alamat pelanggan.
- Validasi checkout.
- Konsistensi transaksi.
- Pengelolaan stok.
- Pembayaran Midtrans.
- Webhook dan rekonsiliasi pembayaran.
- Penjadwalan sinkronisasi pembayaran.
- Integrasi RajaOngkir.
- Alur pengiriman ekspedisi.

### Hasil Regression Testing

Hasil Regression Testing pada commit d77da06, 3 Desember 2026:

| Aspek | Hasil |
|---|---:|
| Total Test Case | 191 |
| Feature Test | 105 |
| Unit Test | 86 |
| Passed | 190 |
| Failed | 0 |
| Error | 0 |
| Skipped | 1 |
| Assertions | 2.607 |
| Durasi Pengujian | 29,462 detik |
| Penggunaan Memori | 66 MB |
| Persentase Kelulusan Seluruh Test Case | 99,48% |
| Persentase Kelulusan Test Case yang Dijalankan | 100% |

Satu pengujian konkurensi MariaDB belum dijalankan karena membutuhkan lingkungan basis data pengujian khusus.

Jangan mengaktifkan pengujian konkurensi MariaDB pada basis data operasional.

Hasil pengujian otomatis menunjukkan bahwa skenario yang dijalankan memenuhi hasil yang diharapkan. Hasil tersebut tidak menggantikan pengujian transaksi secara langsung melalui layanan eksternal maupun pengujian deployment.

## Optimalisasi Kinerja

Aplikasi menerapkan beberapa teknik yang mendukung efisiensi pengambilan data dan komunikasi dengan layanan eksternal.

| Teknik | Tujuan |
|---|---|
| Caching | Mengurangi permintaan data berulang terhadap API. |
| Cache Expiration | Mencegah penggunaan kutipan ongkos kirim yang kedaluwarsa. |
| Connection Timeout | Membatasi waktu pembentukan koneksi API. |
| Request Timeout | Membatasi waktu tunggu respons API. |
| Eager Loading | Mengurangi query tambahan terhadap data relasi. |
| Pembatasan Kolom Relasi | Mengurangi pengambilan data yang tidak diperlukan. |
| Pagination | Membatasi jumlah data yang ditampilkan dalam satu halaman. |

Teknik tersebut telah diidentifikasi melalui pemeriksaan kode program. Besarnya peningkatan kecepatan aplikasi belum diukur melalui pengujian kinerja sebelum dan sesudah optimalisasi secara khusus.

## Pemeliharaan Sistem

### Pemeriksaan Aplikasi

Untuk melihat informasi lingkungan aplikasi:

`php artisan about`

Untuk memeriksa status migration:

`php artisan migrate:status`

Untuk melihat daftar rute aplikasi:

`php artisan route:list --except-vendor`

Untuk melihat daftar tugas terjadwal:

`php artisan schedule:list`

Untuk menghapus cache konfigurasi apabila diperlukan setelah perubahan konfigurasi:

`php artisan config:clear`

Untuk memeriksa kondisi repository:

`git status --short --branch`

### Pencadangan dan Pemulihan

- Lakukan backup basis data sebelum menerapkan migration atau pembaruan aplikasi.
- Simpan backup di lokasi yang tidak dapat diakses secara publik.
- Cadangkan berkas aplikasi yang diperlukan, termasuk berkas unggahan pengguna.
- Periksa hasil backup pada lingkungan terpisah sebelum melakukan pemulihan.
- Jangan menimpa basis data operasional tanpa pemeriksaan.
- Pertahankan data transaksi, pembayaran, pengiriman, dan riwayat rekonsiliasi.

### Pemeriksaan Log

Log aplikasi tersedia pada direktori:

`storage/logs`

Log digunakan untuk membantu mengidentifikasi kendala aplikasi, basis data, dan integrasi layanan eksternal.

Informasi sensitif seperti token, signature, kredensial, dan data pelanggan tidak boleh disebarluaskan melalui dokumentasi atau laporan kesalahan.

## Troubleshooting

| Permasalahan | Pemeriksaan |
|---|---|
| Database tidak dapat terhubung | Periksa layanan MariaDB/MySQL, host, port, nama database, dan kredensial. |
| Tabel atau kolom tidak ditemukan | Periksa kelengkapan struktur basis data awal dan status migration. |
| Email atau kata sandi tidak sesuai | Periksa akun pada basis data aktif dan gunakan mekanisme reset kata sandi apabila diperlukan. |
| Error 403 pada halaman admin | Pastikan akun memiliki hak akses administrator. |
| Error 419 | Periksa token CSRF, sesi, cookie, dan konsistensi host aplikasi. |
| Gambar atau berkas tidak tampil | Periksa lokasi berkas dan symbolic link storage. |
| Kanal pembayaran tidak tersedia | Periksa konfigurasi Midtrans dan daftar kanal Sandbox terverifikasi. |
| Pembayaran belum diperbarui | Periksa webhook, hasil verifikasi server, scheduler, dan rekonsiliasi pembayaran. |
| Ongkos kirim tidak tersedia | Periksa API key RajaOngkir, lokasi asal, alamat tujuan, berat produk, dan layanan ekspedisi. |
| Kutipan ongkir kedaluwarsa | Lakukan pengecekan ulang layanan dan ongkos kirim. |
| Data wilayah tidak tersedia | Periksa struktur tabel wilayah, file CSV, dan hasil impor wilayah. |
| Scheduler tidak berjalan | Periksa konfigurasi penjadwalan dan proses scheduler pada lingkungan aplikasi. |

## Keamanan Aplikasi

Beberapa ketentuan keamanan yang perlu diperhatikan:

- Jangan memasukkan file .env ke repository publik.
- Jangan membagikan APP_KEY, password, server key, atau API key.
- Gunakan password administrator yang kuat dan unik.
- Pertahankan pembatasan akses antara pelanggan dan administrator.
- Gunakan verifikasi server untuk memastikan status pembayaran.
- Pisahkan basis data pengujian dari basis data operasional.
- Gunakan HTTPS pada lingkungan deployment.
- Nonaktifkan APP_DEBUG pada lingkungan produksi.
- Gunakan kredensial layanan eksternal sesuai lingkungan aplikasi.
- Lakukan pengujian ulang setelah perubahan kode program.
- Jangan menggunakan data pelanggan asli sebagai data pengujian tanpa perlindungan yang sesuai.

## Deployment

Deployment aplikasi perlu dilakukan pada lingkungan yang memenuhi kebutuhan teknis Laravel, MariaDB/MySQL, dan integrasi layanan eksternal.

### Checklist Persiapan Deployment

- [ ] Lingkungan server tujuan tersedia.
- [ ] Versi PHP dan ekstensi yang diperlukan tersedia.
- [ ] Dependensi Composer tersedia.
- [ ] Struktur basis data awal lengkap dan kompatibel.
- [ ] Backup basis data tersedia.
- [ ] Migration telah diperiksa dan diterapkan sesuai kebutuhan.
- [ ] Environment aplikasi telah dikonfigurasi.
- [ ] Document root diarahkan ke direktori public.
- [ ] Storage dan izin akses berkas telah dikonfigurasi.
- [ ] HTTPS tersedia.
- [ ] Mode debug dinonaktifkan untuk lingkungan produksi.
- [ ] Konfigurasi Midtrans sesuai lingkungan tujuan.
- [ ] Endpoint webhook dapat dijangkau dan diverifikasi.
- [ ] Konfigurasi RajaOngkir tersedia.
- [ ] Scheduler dapat dijalankan sesuai kebutuhan.
- [ ] Pengujian fungsi utama pada lingkungan tujuan telah dilakukan.
- [ ] Prosedur backup dan pemulihan tersedia.

Deployment pada lingkungan produksi memerlukan pemeriksaan dan persetujuan terpisah, terutama untuk penggunaan Midtrans Production, pengiriman aktual, serta pengelolaan data pelanggan.

Checklist tersebut merupakan persyaratan persiapan deployment, bukan pernyataan bahwa seluruh tahapan telah selesai.

## Dokumentasi Pendukung

Dokumentasi tambahan tersedia pada direktori docs.

| Dokumen | Keterangan |
|---|---|
| [admin.md](docs/admin.md) | Autentikasi, hak akses, dan pembuatan administrator. |
| [autentikasi-pelanggan.md](docs/autentikasi-pelanggan.md) | Pemeriksaan autentikasi dan troubleshooting pelanggan. |
| [halaman-pelanggan.md](docs/halaman-pelanggan.md) | Dokumentasi implementasi halaman pelanggan. |
| [midtrans-snap-sandbox.md](docs/midtrans-snap-sandbox.md) | Konfigurasi Midtrans Sandbox dan webhook. |
| [perbaikan-beranda-2026-11-11.md](docs/perbaikan-beranda-2026-11-11.md) | Dokumentasi perbaikan halaman beranda. |
| [perbandingan-beranda-live.md](docs/perbandingan-beranda-live.md) | Dokumentasi perbandingan halaman beranda. |
| [perbandingan-checkout.md](docs/perbandingan-checkout.md) | Dokumentasi perbandingan halaman checkout. |
| [perbandingan-keranjang.md](docs/perbandingan-keranjang.md) | Dokumentasi perbandingan halaman keranjang. |
| [perbandingan-tentang-kami.md](docs/perbandingan-tentang-kami.md) | Dokumentasi perbandingan halaman Tentang Kami. |
| [perbandingan-ukuran-beranda.md](docs/perbandingan-ukuran-beranda.md) | Dokumentasi perbandingan ukuran halaman beranda. |
| [panduan-teknis.md](docs/panduan-teknis.md) | Panduan instalasi, konfigurasi, dan pemeliharaan sistem. |
| [panduan-pelanggan.md](docs/panduan-pelanggan.md) | Panduan penggunaan website bagi pelanggan. |
| [panduan-admin.md](docs/panduan-admin.md) | Panduan penggunaan website bagi administrator. |

Beberapa dokumen merupakan catatan historis pengembangan. Informasi mengenai pembayaran manual, ongkos kirim manual, pengiriman internal, dan hasil pengujian terdahulu perlu dibaca dengan memperhatikan perubahan pada versi aplikasi terbaru.

## Tim Pengembang

| Nama | Peran |
|---|---|
| Rahmad Riyandi | Project Manager dan System Analyst |
| Muhammad Mubarak Ramadhani | UI/UX Designer dan Developer |

### Institusi

Program Studi Pendidikan Komputer  
Fakultas Keguruan dan Ilmu Pendidikan  
Universitas Lambung Mangkurat  
2026

## Repository

GitHub Repository:

https://github.com/Mubarak-06/ProyekPPL

## Status Pengembangan

| Aspek | Keterangan |
|---|---|
| Nama Proyek | Website E-Commerce CV Karunia Abadi |
| Mata Kuliah | Projek Perangkat Lunak |
| Branch Utama | main |
| Acuan Improved Build | d77da06 |
| Tanggal Improved Build | 3 Desember 2026 |
| Tahap Pengembangan | Documentation & Deployment |
| Target Deliverable | Release Candidate |
| Deployment | Belum terverifikasi pada lingkungan tujuan |

Aplikasi telah melalui tahapan implementasi, integrasi, Testing, serta Debugging & Refinement.

Tahap Documentation & Deployment difokuskan pada penyelesaian dokumentasi, persiapan lingkungan deployment, dan penyediaan Release Candidate untuk final testing.

Instalasi dari awal, pengujian layanan eksternal secara langsung, serta hasil deployment pada lingkungan tujuan masih memerlukan verifikasi sebelum aplikasi dinyatakan siap digunakan secara operasional.