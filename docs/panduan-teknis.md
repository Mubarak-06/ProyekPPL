\# Dokumentasi Teknis Website E-Commerce CV Karunia Abadi



Dokumentasi teknis disusun untuk memberikan informasi mengenai teknologi, struktur aplikasi, konfigurasi, instalasi, serta pemeliharaan website e-commerce CV Karunia Abadi. Dokumentasi ini ditujukan kepada pengembang atau pengelola teknis yang bertanggung jawab terhadap pengoperasian dan pengembangan sistem.



\## 1. Spesifikasi Teknis Sistem



Website CV Karunia Abadi dikembangkan menggunakan framework Laravel dengan MariaDB sebagai basis data serta layanan eksternal Midtrans dan RajaOngkir untuk mendukung proses transaksi.



| No. | Komponen | Teknologi | Versi atau Keterangan |

|---|---|---|---|

| 1 | Sistem operasi pengembangan | Windows | Lingkungan pengembangan lokal |

| 2 | Framework backend | Laravel | 12.70.0 |

| 3 | Bahasa pemrograman backend | PHP | 8.2.12 |

| 4 | Template engine | Blade | Bawaan Laravel |

| 5 | Frontend | HTML, CSS, JavaScript | Antarmuka berbasis web |

| 6 | Database | MariaDB/MySQL | Relational Database |

| 7 | Lingkungan server lokal | XAMPP | Pengelolaan layanan lokal |

| 8 | Dependency manager PHP | Composer | 2.9.7 |

| 9 | JavaScript runtime | Node.js | 24.22.3 |

| 10 | Package manager | npm | 11.19.1 |

| 11 | Frontend build tool | Vite | Dependensi proyek |

| 12 | Payment gateway | Midtrans Snap | Integrasi pembayaran |

| 13 | Layanan pengiriman | RajaOngkir Komerce | Integrasi ongkos kirim dan pengiriman |

| 14 | Pembuatan dokumen PDF | Laravel DomPDF | Ekspor laporan PDF |

| 15 | Pembuatan dokumen Excel | Laravel Excel | Ekspor laporan Excel |

| 16 | Automated testing | PHPUnit | 11.5.57 |

| 17 | Version control | Git | 2.49.0.windows.1 |

| 18 | Repository | GitHub | Penyimpanan kode program |

| 19 | Webhook proxy | Caddy | Konfigurasi penerusan webhook |

| 20 | HTTPS Tunnel | Cloudflare Tunnel | Mendukung pengujian webhook |



Versi perangkat lunak pada tabel mengacu pada hasil pemeriksaan lingkungan pengembangan dan pengujian yang telah dilakukan pada tahapan sebelumnya.



\## 2. Struktur Aplikasi



Aplikasi menggunakan struktur direktori Laravel dengan pendekatan Model-View-Controller (MVC). Struktur tersebut memisahkan pengelolaan data, logika aplikasi, dan antarmuka pengguna sehingga memudahkan pengembangan serta pemeliharaan sistem.



\### 2.1 Struktur Direktori



| No. | Direktori atau File | Fungsi |

|---|---|---|

| 1 | app/Http/Controllers/Pelanggan | Menangani proses dan permintaan pelanggan. |

| 2 | app/Http/Controllers/Admin | Menangani proses pengelolaan aplikasi oleh admin. |

| 3 | app/Http/Middleware | Mengatur pembatasan akses terhadap aplikasi. |

| 4 | app/Models | Menangani representasi dan relasi data. |

| 5 | app/Services | Menangani logika layanan dan integrasi eksternal. |

| 6 | app/Console/Commands | Menyimpan perintah Artisan khusus proyek. |

| 7 | bootstrap | Menangani inisialisasi aplikasi Laravel. |

| 8 | config | Menyimpan konfigurasi aplikasi dan layanan eksternal. |

| 9 | database/migrations | Menyimpan perubahan struktur basis data. |

| 10 | database/seeders | Menyediakan mekanisme pengisian data melalui seeder. |

| 11 | database/data | Menyimpan data pendukung, termasuk data wilayah. |

| 12 | resources/views | Menyimpan antarmuka berbasis Blade. |

| 13 | public | Menyimpan aset publik dan entry point aplikasi. |

| 14 | routes | Mendefinisikan rute dan penjadwalan aplikasi. |

| 15 | storage | Menyimpan log, cache, dan berkas aplikasi. |

| 16 | tests | Menyimpan kode pengujian otomatis. |

| 17 | docs | Menyimpan dokumentasi pendukung proyek. |

| 18 | ops | Menyimpan konfigurasi operasional aplikasi. |

| 19 | vendor | Menyimpan dependensi PHP. |

| 20 | .env | Menyimpan konfigurasi lingkungan aplikasi. |

| 21 | README.md | Menyimpan dokumentasi utama proyek. |



\### 2.2 Model Aplikasi



Berdasarkan pemeriksaan direktori `app/Models`, terdapat 16 model Laravel yang digunakan dalam pengelolaan data aplikasi.



| No. | Model | Fungsi |

|---|---|---|

| 1 | User.php | Mengelola data akun pelanggan dan administrator. |

| 2 | Alamat.php | Mengelola data alamat pelanggan. |

| 3 | Produk.php | Mengelola informasi produk. |

| 4 | Kategori.php | Mengelola kategori produk. |

| 5 | Material.php | Mengelola material produk. |

| 6 | Satuan.php | Mengelola satuan produk. |

| 7 | HargaGrosir.php | Mengelola tingkatan harga grosir. |

| 8 | Pesanan.php | Mengelola informasi pesanan. |

| 9 | DetailPesanan.php | Mengelola rincian produk dalam pesanan. |

| 10 | Pembayaran.php | Mengelola informasi pembayaran. |

| 11 | Pengiriman.php | Mengelola informasi pengiriman pesanan. |

| 12 | Kelurahan.php | Mengelola data kelurahan. |

| 13 | RiwayatPengiriman.php | Mengelola riwayat perkembangan pengiriman. |

| 14 | KendalaPengiriman.php | Mengelola informasi kendala pengiriman. |

| 15 | MidtransRekonsiliasi.php | Mengelola kasus rekonsiliasi pembayaran Midtrans. |

| 16 | MidtransRekonsiliasiRiwayat.php | Mengelola riwayat tindakan rekonsiliasi pembayaran. |



Daftar tersebut merupakan model yang tersedia pada direktori `app/Models`. Tidak seluruh tabel basis data harus memiliki model tersendiri karena pengelolaan data juga dapat dilakukan melalui relasi model atau Query Builder.



\### 2.3 Database Migration



Database migration digunakan untuk mendokumentasikan dan mengelola perubahan struktur basis data aplikasi.



Berdasarkan hasil pemeriksaan, terdapat 21 file migration yang dikelompokkan berdasarkan fungsi perubahan struktur basis data.



| No. | Kelompok Migration | Jumlah File | Cakupan |

|---|---|---:|---|

| 1 | Struktur dasar Laravel | 3 | Users, cache, dan jobs. |

| 2 | Transaksi | 4 | Pesanan, detail pesanan, pembayaran, dan pengiriman. |

| 3 | Metode pembayaran | 2 | Tabel metode pembayaran dan penambahan referensi metode pembayaran. |

| 4 | Profil dan hak akses | 2 | Penambahan profil pelanggan dan atribut administrator. |

| 5 | Integrasi Midtrans | 3 | Metadata pembayaran, rekonsiliasi, dan audit pemenuhan pesanan. |

| 6 | Pengiriman internal | 1 | Penambahan struktur alur kurir toko pada versi sebelumnya. |

| 7 | Produk Favorit | 1 | Penambahan tabel produk favorit. |

| 8 | Wilayah dan pengiriman ekspedisi | 5 | Kode wilayah, ekspedisi, penyesuaian indeks kelurahan, timestamp pengiriman, dan penghapusan struktur pengiriman internal. |

| | \*\*Total\*\* | \*\*21\*\* | |



Migration pengiriman internal tetap tercatat sebagai bagian dari riwayat perubahan struktur basis data. Pada versi terbaru, terdapat migration yang menghapus struktur pengiriman internal dan ongkos kirim manual untuk menyesuaikan mekanisme pengiriman ekspedisi.



Jumlah file migration tidak menunjukkan jumlah tabel akhir basis data karena satu migration dapat membuat, mengubah, maupun menghapus beberapa struktur tabel.



\### 2.4 Database Seeder



Aplikasi menyediakan dua file seeder pada direktori `database/seeders`.



| No. | File | Keterangan |

|---|---|---|

| 1 | DatabaseSeeder.php | Membuat akun pengguna pengujian melalui factory. |

| 2 | ProdukContohBerandaSeeder.php | Menyediakan produk contoh untuk halaman beranda. |



Penggunaan seeder perlu disesuaikan dengan kebutuhan lingkungan instalasi. Seeder untuk data pengujian dan produk contoh tidak digunakan secara sembarangan pada basis data yang telah berisi data operasional.



\### 2.5 Artisan Command



Aplikasi menyediakan tiga file perintah Artisan khusus untuk mendukung pengelolaan sistem.



| No. | File | Perintah | Fungsi |

|---|---|---|---|

| 1 | BuatAdmin.php | admin:buat {email} | Membuat akun administrator. |

| 2 | ImportWilayah.php | wilayah:import | Mengimpor data wilayah Indonesia. |

| 3 | SinkronisasiMidtrans.php | midtrans:sync-pending | Memeriksa pembayaran Midtrans Sandbox yang masih menunggu. |



Perintah tersebut digunakan untuk membantu pengelola teknis dalam menjalankan kegiatan administrasi, penyediaan data pendukung, dan pemeliharaan integrasi pembayaran.



\### 2.6 Penjadwalan Otomatis



Penjadwalan otomatis dikonfigurasi melalui file `routes/console.php`.



| No. | Aspek | Konfigurasi |

|---|---|---|

| 1 | Perintah | midtrans:sync-pending |

| 2 | Interval penjadwalan | Setiap 5 menit |

| 3 | Method penjadwalan | everyFiveMinutes() |

| 4 | Pencegahan eksekusi bersamaan | withoutOverlapping(10) |

| 5 | Masa berlaku penguncian scheduler | 10 menit |



Penjadwalan tersebut digunakan untuk mendukung pemeriksaan status pembayaran Midtrans Sandbox secara berkala. Mekanisme `withoutOverlapping()` membantu mencegah pelaksanaan tugas yang sama secara bersamaan ketika proses sebelumnya masih berlangsung dan penguncian masih berlaku.



Agar penjadwalan berjalan otomatis, Laravel Scheduler perlu dijalankan pada lingkungan aplikasi.



\## 3. Panduan Instalasi dan Konfigurasi



Panduan instalasi disusun untuk membantu pengembang dalam menyiapkan aplikasi pada lingkungan pengembangan baru maupun melakukan penyesuaian pada instalasi yang sudah tersedia.



\### 3.1 Persiapan Lingkungan



Sebelum melakukan instalasi, pengembang perlu menyediakan perangkat lunak dan layanan yang dibutuhkan aplikasi.



| No. | Komponen | Kebutuhan |

|---|---|---|

| 1 | PHP | Versi 8.2 atau lebih baru. |

| 2 | Composer | Instalasi dependensi PHP. |

| 3 | MariaDB/MySQL | Penyimpanan data aplikasi. |

| 4 | Git | Mengunduh dan mengelola repository. |

| 5 | XAMPP | Lingkungan pengembangan lokal. |

| 6 | Node.js dan npm | Pengelolaan aset frontend apabila diperlukan. |

| 7 | Akun Midtrans | Konfigurasi layanan pembayaran. |

| 8 | Akun RajaOngkir | Konfigurasi layanan pengiriman. |

| 9 | File export SQL database db\_ppl | Sumber struktur dan data awal yang perlu diperiksa kesesuaiannya. |



\### 3.2 Tahapan Instalasi



\#### a. Mengunduh Repository



Unduh repository menggunakan perintah:



`git clone https://github.com/Mubarak-06/ProyekPPL.git`



Masuk ke direktori proyek:



`cd ProyekPPL`



\#### b. Memasang Dependensi



Pasang dependensi PHP menggunakan Composer:



`composer install`



Apabila diperlukan untuk pengelolaan aset frontend, jalankan:



`npm install`



`npm run build`



\#### c. Menyiapkan Environment



Untuk instalasi baru yang belum memiliki file `.env`, salin file `.env.example` menjadi `.env`.



Pada Windows PowerShell:



`Copy-Item .env.example .env`



Pada Linux:



`cp .env.example .env`



Buat application key apabila instalasi baru belum memiliki `APP\_KEY`:



`php artisan key:generate`



Pembuatan file environment dan application key hanya dilakukan pada instalasi baru. Jangan menimpa file `.env` atau mengganti application key pada instalasi yang sudah berjalan.



\#### d. Menyiapkan Basis Data



Aplikasi menggunakan MariaDB/MySQL dengan nama basis data `db\_ppl` pada lingkungan pengembangan.



Berdasarkan pemeriksaan repository, belum ditemukan file SQL atau database schema yang menyediakan seluruh struktur awal aplikasi. Beberapa migration membutuhkan tabel dasar yang telah tersedia sebelumnya, seperti tabel alamat dan produk.



Tim pengembang memiliki file export SQL database `db\_ppl` yang disimpan secara terpisah dari repository GitHub. File tersebut dapat digunakan sebagai sumber penyediaan struktur basis data pada lingkungan instalasi baru setelah kesesuaiannya diperiksa.



Tahapan persiapan basis data:



1\. Jalankan layanan MySQL atau MariaDB.

2\. Buka phpMyAdmin atau aplikasi pengelola basis data lainnya.

3\. Siapkan basis data tujuan yang terpisah dari basis data operasional.

4\. Periksa isi file export SQL, termasuk struktur tabel, data, dan riwayat migration.

5\. Impor file SQL apabila telah dipastikan sesuai dengan lingkungan tujuan.

6\. Pastikan struktur tabel yang dibutuhkan aplikasi tersedia.

7\. Sesuaikan konfigurasi koneksi basis data pada file `.env`.



File export SQL disimpan secara terpisah untuk menjaga keamanan data dan mencegah penyebaran informasi sensitif melalui repository publik.



Keberadaan file export SQL telah dikonfirmasi oleh pengembang, tetapi kelengkapan struktur dan keberhasilan pemulihannya masih perlu diperiksa.



\#### e. Konfigurasi Basis Data



Sesuaikan konfigurasi berikut pada file `.env`.



| No. | Variabel | Nilai atau Keterangan |

|---|---|---|

| 1 | DB\_CONNECTION | mysql |

| 2 | DB\_HOST | Alamat server basis data, misalnya 127.0.0.1. |

| 3 | DB\_PORT | Port layanan MariaDB/MySQL. |

| 4 | DB\_DATABASE | db\_ppl pada lingkungan pengembangan. |

| 5 | DB\_USERNAME | Nama akun basis data. |

| 6 | DB\_PASSWORD | Password akun basis data. |



Contoh konfigurasi basis data lokal:



`DB\_CONNECTION=mysql`



`DB\_HOST=127.0.0.1`



`DB\_PORT=3306`



`DB\_DATABASE=db\_ppl`



`DB\_USERNAME=root`



`DB\_PASSWORD=`



Port, username, dan password tersebut hanya merupakan contoh konfigurasi lokal. Gunakan pengaturan yang sesuai dengan layanan basis data pada perangkat masing-masing.



Setelah konfigurasi disesuaikan, periksa status migration menggunakan:



`php artisan migrate:status`



Apabila terdapat migration yang belum diterapkan, lakukan pencadangan basis data dan pemeriksaan struktur terlebih dahulu.



Setelah dipastikan sesuai, migration yang diperlukan dapat diterapkan menggunakan:



`php artisan migrate`



Jangan menjalankan `migrate:fresh`, `migrate:refresh`, `db:wipe`, atau perintah lain yang dapat menghapus data pada basis data operasional.



\#### f. Konfigurasi Storage



Apabila symbolic link storage belum tersedia, jalankan:



`php artisan storage:link`



Symbolic link digunakan untuk mendukung akses terhadap berkas publik yang disimpan oleh aplikasi.



Apabila symbolic link sudah tersedia dan berfungsi, tidak perlu membuatnya kembali.



\#### g. Konfigurasi Layanan Eksternal



Sesuaikan konfigurasi Midtrans dan RajaOngkir pada file `.env` berdasarkan akun layanan dan lingkungan aplikasi yang digunakan.



Panduan konfigurasi layanan eksternal dijelaskan pada bagian 4.



\#### h. Menjalankan Aplikasi



Pastikan layanan basis data telah berjalan dan konfigurasi aplikasi sudah sesuai.



Jalankan server pengembangan Laravel menggunakan:



`php artisan serve --host=127.0.0.1 --port=8000`



Buka aplikasi melalui browser dengan alamat:



http://127.0.0.1:8000



Server Artisan digunakan untuk lingkungan pengembangan lokal dan bukan sebagai web server produksi.



\### 3.3 Penyediaan Data Awal



Aplikasi menyediakan mekanisme penyediaan data melalui seeder dan Artisan Command.



| No. | Komponen | Mekanisme | Keterangan |

|---|---|---|---|

| 1 | Pengguna pengujian | DatabaseSeeder.php | Membuat akun pengguna pengujian melalui factory. |

| 2 | Produk contoh | ProdukContohBerandaSeeder.php | Menyediakan produk contoh untuk beranda. |

| 3 | Administrator | admin:buat {email} | Membuat akun administrator baru. |

| 4 | Data wilayah | wilayah:import | Mengimpor data wilayah Indonesia. |



Seeder pengujian dan produk contoh hanya digunakan pada lingkungan yang sesuai dengan kebutuhan pengujian.



\### 3.4 Pembuatan Akun Administrator



Aplikasi menggunakan sistem autentikasi bersama antara pelanggan dan administrator.



Hak administrator ditentukan melalui kolom `is\_admin` pada tabel `users`.



Untuk membuat akun administrator baru, jalankan:



`php artisan admin:buat admin@karuniaabadi.test`



Masukkan password dan konfirmasi password melalui terminal interaktif.



Password administrator memiliki panjang 12–255 karakter dan dimasukkan melalui input tersembunyi.



Perintah tersebut membuat akun administrator baru tanpa mengubah password atau hak akses akun yang sudah tersedia.



Administrator dapat mengakses halaman login melalui:



http://127.0.0.1:8000/login



Setelah berhasil login, administrator diarahkan menuju:



http://127.0.0.1:8000/admin/dashboard



Panduan selengkapnya tersedia pada \[Dokumentasi Administrator](admin.md).



\### 3.5 Penyediaan Data Wilayah



Data wilayah Indonesia tersedia pada:



`database/data/wilayah.csv`



Aplikasi menyediakan Artisan Command untuk mengimpor data wilayah tanpa mengganti ID wilayah lama.



Setelah struktur basis data tersedia dan telah dicadangkan, lakukan pemeriksaan awal menggunakan:



`php artisan wilayah:import --dry-run`



Tinjau hasil pemeriksaan tersebut sebelum melakukan impor data.



Apabila data wilayah perlu diimpor atau diperbarui, gunakan:



`php artisan wilayah:import`



Proses impor hanya dilakukan setelah struktur tabel wilayah dan kondisi basis data dipastikan sesuai.



\## 4. Konfigurasi Midtrans dan RajaOngkir



Konfigurasi layanan eksternal dikelola melalui file `config/services.php` dengan mengambil nilai environment dari file `.env`.



\### 4.1 Konfigurasi Midtrans



Midtrans Snap digunakan untuk mendukung pembayaran transaksi pelanggan. Lingkungan pengembangan dan pengujian menggunakan mode Sandbox.



\#### a. Variabel Environment Midtrans



| No. | Variabel | Fungsi |

|---|---|---|

| 1 | MIDTRANS\_SERVER\_KEY | Konfigurasi server key Midtrans. |

| 2 | MIDTRANS\_CLIENT\_KEY | Konfigurasi client key Midtrans. |

| 3 | MIDTRANS\_IS\_PRODUCTION | Menentukan mode Sandbox atau Production. |

| 4 | MIDTRANS\_SIGNATURE\_SECRET\_KEY | Konfigurasi kunci rahasia terkait signature. |

| 5 | MIDTRANS\_SANDBOX\_MERCHANT\_ID | Identitas merchant Sandbox. |

| 6 | MIDTRANS\_SANDBOX\_CA\_BUNDLE | Konfigurasi CA bundle Sandbox apabila diperlukan. |

| 7 | MIDTRANS\_SANDBOX\_CHANNELS | Daftar kandidat kanal pembayaran Sandbox. |

| 8 | MIDTRANS\_SANDBOX\_VERIFIED\_CHANNELS | Daftar kanal Sandbox yang telah diverifikasi. |



\#### b. Konfigurasi Default Midtrans



| No. | Aspek | Konfigurasi |

|---|---|---|

| 1 | Mode Production | false |

| 2 | Masa berlaku halaman Snap | 15 menit |

| 3 | Kandidat kanal Sandbox | BCA VA, BNI VA, BRI VA, Mandiri Bill Payment, DANA, dan Other QRIS |

| 4 | Kanal Sandbox terverifikasi | Kosong secara default |

| 5 | Endpoint webhook | POST /api/webhooks/midtrans |

| 6 | Sinkronisasi pembayaran | midtrans:sync-pending |

| 7 | Interval scheduler | Setiap 5 menit |



Pada lingkungan pengembangan dan pengujian, gunakan konfigurasi:



`MIDTRANS\_IS\_PRODUCTION=false`



Kanal pembayaran yang tersedia sebagai kandidat tidak langsung dianggap sebagai kanal yang telah berhasil diuji.



Kanal pembayaran hanya dimasukkan ke dalam daftar kanal Sandbox terverifikasi setelah pengujian dan persetujuan dilakukan.



\#### c. Mekanisme Pembayaran



Alur pembayaran melalui Midtrans secara umum meliputi:



1\. Pelanggan melakukan checkout.

2\. Sistem memeriksa data pembelian, stok, alamat, dan total pembayaran.

3\. Sistem menyimpan pesanan dan informasi transaksi.

4\. Sistem meminta token pembayaran Midtrans Snap.

5\. Pelanggan melakukan pembayaran melalui kanal yang tersedia.

6\. Midtrans mengirimkan notifikasi pembayaran melalui webhook.

7\. Sistem melakukan verifikasi terhadap informasi dan status transaksi.

8\. Status pembayaran diperbarui berdasarkan hasil verifikasi.

9\. Administrator memproses pesanan sesuai status pembayaran dan ketentuan sistem.



Pembayaran tidak dianggap berhasil hanya berdasarkan informasi yang dikirim dari browser pelanggan. Sistem melakukan verifikasi pembayaran melalui mekanisme server.



\#### d. Konfigurasi Webhook



Endpoint notifikasi pembayaran yang digunakan adalah:



`POST /api/webhooks/midtrans`



Format Payment Notification URL:



`https://<host-aplikasi>/api/webhooks/midtrans`



Endpoint membutuhkan alamat HTTPS yang dapat dijangkau oleh Midtrans untuk menerima notifikasi pembayaran secara langsung.



Untuk pengujian webhook pada lingkungan lokal, aplikasi menyediakan konfigurasi Caddy pada:



`ops/midtrans/Caddyfile`



Caddy dan Cloudflare Tunnel dapat digunakan untuk menyediakan jalur HTTPS menuju endpoint webhook pada aplikasi lokal.



Penggunaan tunnel untuk webhook tidak berarti seluruh website telah tersedia secara online atau telah di-deploy ke lingkungan produksi.



Panduan selengkapnya tersedia pada \[Dokumentasi Midtrans Snap Sandbox](midtrans-snap-sandbox.md).



\#### e. Sinkronisasi Pembayaran



Aplikasi menyediakan perintah:



`php artisan midtrans:sync-pending`



Perintah tersebut digunakan untuk memeriksa transaksi pembayaran Midtrans Sandbox yang masih menunggu.



Pemeriksaan konfigurasi menunjukkan bahwa sinkronisasi membutuhkan:



\- Mode Midtrans Sandbox.

\- Server key.

\- Client key.

\- Merchant ID Sandbox.



Perintah sinkronisasi tersebut dikhususkan untuk lingkungan Sandbox berdasarkan implementasi yang tersedia.



\#### f. Laravel Scheduler



Sinkronisasi pembayaran dijadwalkan setiap lima menit melalui `routes/console.php`.



Untuk melihat daftar tugas yang telah dikonfigurasi, gunakan:



`php artisan schedule:list`



Untuk menjalankan scheduler pada lingkungan pengembangan lokal, gunakan:



`php artisan schedule:work`



Scheduler dapat dijalankan pada terminal terpisah selama aplikasi membutuhkan penjadwalan otomatis.



Pada lingkungan server, scheduler dapat dijalankan melalui mekanisme penjadwalan sistem yang memanggil:



`php artisan schedule:run`



Perintah tersebut dijadwalkan setiap menit agar Laravel dapat menentukan tugas yang perlu dijalankan sesuai intervalnya.



Keberadaan konfigurasi scheduler tidak membuktikan bahwa proses scheduler sedang aktif.



\### 4.2 Konfigurasi RajaOngkir



RajaOngkir digunakan untuk mendukung pengecekan ongkos kirim dan pemilihan layanan ekspedisi dalam proses checkout.



Integrasi layanan ditangani melalui:



`app/Services/RajaOngkirService.php`



Konfigurasi layanan tersedia pada:



`config/services.php`



\#### a. Variabel Environment RajaOngkir



| No. | Variabel | Fungsi |

|---|---|---|

| 1 | RAJAONGKIR\_API\_KEY | Kunci akses layanan API. |

| 2 | RAJAONGKIR\_BASE\_URL | Alamat dasar layanan RajaOngkir. |

| 3 | RAJAONGKIR\_ORIGIN\_ID | Identitas lokasi asal pengiriman. |

| 4 | RAJAONGKIR\_COURIERS | Daftar ekspedisi yang digunakan. |

| 5 | RAJAONGKIR\_SIMULASI\_PENGIRIMAN | Pengaturan mode simulasi pengiriman. |



\#### b. Konfigurasi Default RajaOngkir



| No. | Aspek | Konfigurasi |

|---|---|---|

| 1 | Base URL | https://rajaongkir.komerce.id/api/v1 |

| 2 | Ekspedisi | jne:jnt |

| 3 | Connection timeout | 5 detik |

| 4 | Request timeout | 20 detik |

| 5 | Cache data | 7 hari |

| 6 | Cache kutipan ongkos kirim | 15 menit |

| 7 | Simulasi pengiriman | false |



Konfigurasi RajaOngkir disesuaikan dengan akun layanan, lokasi asal pengiriman, serta ekspedisi yang digunakan oleh CV Karunia Abadi.



\#### c. Mekanisme Pengiriman



Integrasi RajaOngkir mendukung proses:



1\. Sistem menentukan lokasi asal pengiriman.

2\. Pelanggan menentukan alamat tujuan pengiriman.

3\. Sistem menghitung berat produk yang akan dibeli.

4\. Sistem meminta informasi ongkos kirim melalui RajaOngkir.

5\. Pelanggan memilih ekspedisi dan layanan pengiriman.

6\. Sistem menambahkan ongkos kirim ke total pembayaran.

7\. Informasi pengiriman disimpan bersama data pesanan.

8\. Administrator mengelola pengiriman dan informasi nomor resi.

9\. Pelanggan dapat melihat informasi perkembangan pengiriman sesuai data yang tersedia.



\#### d. Optimalisasi Permintaan API



Aplikasi menerapkan caching untuk mengurangi permintaan data yang sama secara berulang.



| No. | Teknik | Implementasi | Tujuan |

|---|---|---|---|

| 1 | Caching data | Cache::remember() selama 7 hari | Mengurangi permintaan data berulang. |

| 2 | Caching kutipan ongkir | Cache::remember() selama 900 detik | Menggunakan kembali kutipan selama masih berlaku. |

| 3 | Cache expiration | Cache::forget() | Menghapus kutipan yang kedaluwarsa. |

| 4 | Connection timeout | connectTimeout(5) | Membatasi waktu pembentukan koneksi. |

| 5 | Request timeout | timeout(20) berdasarkan konfigurasi | Membatasi waktu tunggu respons API. |



Teknik tersebut telah diidentifikasi melalui pemeriksaan kode program. Besarnya peningkatan kecepatan aplikasi belum diukur melalui pengujian kinerja secara khusus.



\#### e. Mode Simulasi Pengiriman



Aplikasi menyediakan konfigurasi:



`RAJAONGKIR\_SIMULASI\_PENGIRIMAN`



Mode simulasi digunakan untuk kebutuhan pengujian alur pengiriman dan tidak dianggap sebagai bukti pengiriman aktual.



Penggunaan pengiriman aktual memerlukan konfigurasi layanan, data alamat, dan informasi ekspedisi yang sesuai.



\### 4.3 Keamanan Konfigurasi Layanan Eksternal



Nilai konfigurasi yang dicantumkan dalam dokumentasi merupakan nama variabel, contoh, atau nilai default pada kode program.



Ketentuan keamanan konfigurasi:



\- Jangan memasukkan API key, server key, password, dan kredensial asli ke repository publik.

\- Simpan konfigurasi layanan eksternal melalui environment aplikasi.

\- Gunakan kredensial sesuai lingkungan Sandbox atau Production.

\- Jangan mengaktifkan kanal pembayaran tanpa pengujian dan persetujuan.

\- Jangan menggunakan mode simulasi sebagai bukti transaksi atau pengiriman aktual.

\- Gunakan HTTPS pada endpoint yang dapat diakses melalui jaringan publik.



\## 5. Pemeliharaan Sistem



Dokumentasi pemeliharaan sistem disusun untuk membantu pengelola menjaga keamanan, ketersediaan, dan konsistensi aplikasi setelah proses instalasi.



\### 5.1 Panduan Pemeliharaan



| No. | Kegiatan | Tindakan Pemeliharaan |

|---|---|---|

| 1 | Pencadangan basis data | Membuat backup sebelum migration atau pembaruan aplikasi. |

| 2 | Pemeriksaan migration | Menggunakan migrate:status untuk mengetahui kondisi migration. |

| 3 | Pemeliharaan konfigurasi | Menyesuaikan environment tanpa membocorkan kredensial. |

| 4 | Pemeriksaan log | Meninjau log aplikasi pada direktori storage/logs. |

| 5 | Pemeliharaan storage | Memastikan berkas dan symbolic link storage tersedia. |

| 6 | Sinkronisasi pembayaran | Menjalankan sinkronisasi Midtrans sesuai konfigurasi Sandbox. |

| 7 | Pemeliharaan scheduler | Memastikan scheduler aktif pada lingkungan yang membutuhkannya. |

| 8 | Pemeliharaan data wilayah | Menggunakan Artisan Command impor wilayah setelah pemeriksaan dan pencadangan. |

| 9 | Pengujian ulang | Menjalankan PHPUnit setelah perubahan kode program. |

| 10 | Pengelolaan versi | Mencatat perubahan melalui Git dan repository GitHub. |

| 11 | Keamanan aplikasi | Melindungi file .env, menggunakan HTTPS, dan menonaktifkan mode debug pada lingkungan produksi. |

| 12 | Pemulihan sistem | Memeriksa backup pada lingkungan terpisah sebelum melakukan pemulihan data. |



\### 5.2 Perintah Pemeliharaan



| No. | Perintah | Fungsi |

|---|---|---|

| 1 | `php artisan about` | Menampilkan informasi lingkungan aplikasi. |

| 2 | `php artisan migrate:status` | Memeriksa status migration. |

| 3 | `php artisan route:list --except-vendor` | Memeriksa daftar rute aplikasi. |

| 4 | `php artisan schedule:list` | Memeriksa daftar tugas terjadwal. |

| 5 | `php artisan config:clear` | Menghapus cache konfigurasi apabila diperlukan setelah perubahan konfigurasi. |

| 6 | `php vendor/bin/phpunit --testdox` | Menjalankan pengujian otomatis. |

| 7 | `git status --short --branch` | Memeriksa kondisi repository. |

| 8 | `php artisan wilayah:import --dry-run` | Melakukan pemeriksaan awal impor wilayah. |

| 9 | `php artisan midtrans:sync-pending` | Memeriksa pembayaran Midtrans Sandbox yang masih menunggu. |



Perintah pemeliharaan digunakan sesuai kebutuhan. Perintah yang dapat mengubah konfigurasi, status pembayaran, atau data aplikasi perlu dijalankan dengan memperhatikan kondisi lingkungan tujuan.



\### 5.3 Pencadangan dan Pemulihan Basis Data



Pencadangan basis data dilakukan untuk mengurangi risiko kehilangan data ketika terjadi kesalahan atau perubahan sistem.



Tahapan pencadangan menggunakan phpMyAdmin:



1\. Buka phpMyAdmin.

2\. Pilih basis data yang akan dicadangkan.

3\. Buka menu Export.

4\. Pilih format SQL.

5\. Pastikan struktur dan data yang diperlukan tercakup dalam hasil export.

6\. Simpan file SQL pada lokasi yang aman.

7\. Catat tanggal pencadangan dan versi aplikasi yang digunakan.



Selain basis data, pengelola perlu mencadangkan berkas unggahan dan konfigurasi penting secara terpisah dengan perlindungan akses yang sesuai.



Sebelum melakukan pemulihan, periksa file backup pada lingkungan basis data terpisah. Pastikan struktur tabel, relasi, riwayat migration, dan data yang diperlukan dapat dipulihkan dengan benar.



Jangan mengunggah file backup yang berisi data pelanggan, hash password, informasi pembayaran, atau data operasional lainnya ke repository publik.



\### 5.4 Pemeriksaan Log Aplikasi



Log aplikasi tersedia pada direktori:



`storage/logs`



Log digunakan untuk membantu pengelola mengidentifikasi kendala, seperti:



\- Kegagalan koneksi basis data.

\- Kesalahan pada proses aplikasi.

\- Kegagalan permintaan API.

\- Kendala webhook pembayaran.

\- Kegagalan sinkronisasi pembayaran.

\- Kendala pengolahan data pengiriman.



Informasi sensitif seperti token, signature, kredensial, dan data pelanggan tidak boleh disebarluaskan melalui dokumentasi atau laporan kesalahan.



\### 5.5 Troubleshooting



| No. | Permasalahan | Tindakan Pemeriksaan |

|---|---|---|

| 1 | Database tidak dapat terhubung | Periksa layanan MariaDB/MySQL, host, port, nama basis data, dan kredensial. |

| 2 | Tabel atau kolom tidak ditemukan | Periksa kelengkapan struktur basis data awal dan status migration. |

| 3 | Email atau password tidak sesuai | Periksa keberadaan akun pada basis data aktif dan gunakan mekanisme reset password apabila diperlukan. |

| 4 | Error 403 pada halaman admin | Pastikan akun memiliki hak administrator. |

| 5 | Error 419 | Periksa token CSRF, sesi, cookie, dan konsistensi host aplikasi. |

| 6 | Gambar atau berkas tidak tampil | Periksa lokasi berkas dan symbolic link storage. |

| 7 | Kanal pembayaran tidak tersedia | Periksa konfigurasi Midtrans dan daftar kanal Sandbox terverifikasi. |

| 8 | Status pembayaran belum diperbarui | Periksa webhook, verifikasi server, scheduler, dan rekonsiliasi pembayaran. |

| 9 | Ongkos kirim tidak tersedia | Periksa API key RajaOngkir, lokasi asal, alamat tujuan, berat produk, dan layanan ekspedisi. |

| 10 | Kutipan ongkos kirim kedaluwarsa | Lakukan pengecekan ulang layanan dan ongkos kirim. |

| 11 | Data wilayah tidak tersedia | Periksa struktur tabel wilayah, file CSV, dan hasil impor wilayah. |

| 12 | Scheduler tidak berjalan | Periksa konfigurasi penjadwalan dan proses scheduler. |



\### 5.6 Pengujian Setelah Pemeliharaan



Setelah perubahan kode atau konfigurasi dilakukan, pengembang perlu melakukan pengujian ulang terhadap fungsi aplikasi yang berpotensi terdampak.



Pengujian otomatis dapat dilakukan menggunakan:



`php vendor/bin/phpunit --testdox`



Lingkungan pengujian standar menggunakan SQLite in-memory yang telah dikonfigurasi pada proyek.



Hasil Regression Testing pada commit `d77da06`, 3 Desember 2026:



| No. | Aspek | Hasil |

|---|---|---:|

| 1 | Total test case | 191 |

| 2 | Feature Test | 105 |

| 3 | Unit Test | 86 |

| 4 | Passed | 190 |

| 5 | Failed | 0 |

| 6 | Error | 0 |

| 7 | Skipped | 1 |

| 8 | Assertions | 2.607 |

| 9 | Durasi | 29,462 detik |

| 10 | Penggunaan memori | 66 MB |



Satu pengujian konkurensi MariaDB belum dijalankan karena membutuhkan lingkungan basis data pengujian khusus.



Jangan mengaktifkan pengujian konkurensi MariaDB pada basis data operasional.



Hasil pengujian otomatis tidak menggantikan pengujian transaksi langsung melalui layanan eksternal atau verifikasi aplikasi pada lingkungan deployment.



\### 5.7 Pengelolaan Versi Aplikasi



Kode program dikelola menggunakan Git dan disimpan pada repository GitHub.



Repository proyek:



https://github.com/Mubarak-06/ProyekPPL



Branch utama:



`main`



Versi Improved Build yang menjadi acuan penyusunan dokumentasi teknis:



`d77da06`



Pengembang perlu mencatat perubahan kode dan dokumentasi melalui commit yang menjelaskan tujuan perubahan.



Sebelum melakukan pembaruan aplikasi, periksa kondisi repository dan pastikan perubahan tidak menimpa pekerjaan yang belum disimpan.



\### 5.8 Ketentuan Keamanan dan Pemeliharaan



Pengelola perlu memperhatikan beberapa ketentuan berikut:



\- Melakukan backup basis data sebelum pembaruan aplikasi.

\- Menjaga kerahasiaan file `.env` dan `APP\_KEY`.

\- Menjaga kerahasiaan kredensial Midtrans dan RajaOngkir.

\- Memisahkan lingkungan pengujian dari lingkungan operasional.

\- Mempertahankan pembatasan hak akses pelanggan dan administrator.

\- Menggunakan HTTPS pada lingkungan deployment.

\- Menonaktifkan `APP\_DEBUG` pada lingkungan produksi.

\- Memastikan document root web server mengarah ke direktori `public`.

\- Melakukan pengujian ulang setelah perubahan kode program.

\- Menghindari penggunaan perintah yang dapat menghapus data tanpa pemeriksaan dan pencadangan.



Pengelola perlu memastikan bahwa pembaruan aplikasi tidak menyebabkan kehilangan data maupun mengganggu fungsi yang sudah berjalan.



Dokumentasi teknis ini disusun berdasarkan struktur kode, konfigurasi, riwayat perubahan, dan hasil pengujian yang tersedia pada tahap Documentation \& Deployment.



Keberadaan file export SQL database `db\_ppl` telah dikonfirmasi oleh pengembang. Namun, keberhasilan instalasi dari awal, pemulihan basis data, komunikasi langsung dengan layanan eksternal, dan deployment pada lingkungan tujuan masih memerlukan verifikasi.



---



\*\*Tim Pengembang\*\*



| Nama | Peran |

|---|---|

| Rahmad Riyandi | Project Manager dan System Analyst |

| Muhammad Mubarak Ramadhani | UI/UX Designer dan Developer |



Program Studi Pendidikan Komputer  

Fakultas Keguruan dan Ilmu Pendidikan  

Universitas Lambung Mangkurat  

2026

