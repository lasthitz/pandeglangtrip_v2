# Draf Subbab 3.4 Implementasi

> Draf ini merangkum keadaan kode aplikasi setelah pembaruan modul wisatawan. Sesuaikan tanggal, lingkungan deployment, dan hasil pengukuran setelah penerapan/pengujian. Bagian berlabel rencana belum menjadi kegiatan yang sudah dilakukan.

## 3.4 Implementasi

Implementasi PandeglangTrip menggunakan Laravel 12 dengan arsitektur modular HMVC. Antarmuka disajikan menggunakan Blade dan Bootstrap, sedangkan data disimpan pada MySQL/MariaDB. Bagian ini memusatkan pembahasan pada layanan wisatawan: autentikasi, pencarian dan rekomendasi destinasi, pemesanan tiket dan paket tur, pembayaran simulasi, serta riwayat pemesanan.

### 3.4.1 Struktur Program dan Modul

Kode program mengelompokkan alur kerja berdasarkan modul agar setiap proses dapat ditelusuri dari rute, controller, model, hingga tampilan. Model inti berada pada `app/Models`, sedangkan controller, route, dan Blade view dikelompokkan pada direktori `Modules`.

| Modul | Bagian kode | Tanggung jawab implementasi |
|---|---|---|
| Autentikasi wisatawan | `Modules/Auth/routes/web.php`, `Modules/Auth/app/Http/Controllers`, `Modules/Auth/resources/views` | Registrasi wisatawan, validasi isian, login, logout, dan pengalihan pengguna sesuai peran. |
| Katalog dan rekomendasi CBF | `Modules/Destinations/routes/web.php`, `Modules/Destinations/app/Http/Controllers/DestinationsController.php`, `app/Services/ContentBasedRecommender.php`, `Modules/Public/resources/views/catalog.blade.php` | Menerima kata kunci/minat, membentuk representasi TF-IDF, menghitung cosine similarity, mengurutkan destinasi, dan menampilkan skor serta alasan kecocokan. |
| Data destinasi untuk CBF | `app/Models/DestinationTicket.php`, `database/migrations/2026_11_14_000001_add_cbf_attributes_to_destination_tickets.php`, `Modules/Pengelola/resources/views/products/form.blade.php` | Menyimpan kategori serta aktivitas/fasilitas sebagai fitur konten destinasi. Pengelola dapat mengisi atribut tersebut pada formulir destinasi. |
| Pemesanan tiket dan paket tur | `Modules/Bookings/routes/web.php`, `Modules/Bookings/app/Http/Controllers/BookingController.php`, model `DestinationTicket`, `TourPackage`, `Booking`, dan model jadwal | Memvalidasi jadwal dan kuota, menghitung jumlah tagihan di sisi server, lalu mencatat pemesanan dengan status menunggu pembayaran. |
| Pembayaran | `Modules/Payments/routes/web.php`, `Modules/Payments/app/Http/Controllers/PaymentController.php`, `Modules/Payments/resources/views` | Menampilkan ringkasan dan metode QRIS, DANA, OVO, GOPAY, atau transfer bank. Konfirmasi saat ini merupakan simulasi, bukan transaksi melalui gateway eksternal. |
| Riwayat dan E-Ticket | `Modules/Bookings/app/Http/Controllers/HistoryController.php`, `Modules/Bookings/resources/views` | Menampilkan riwayat dan detail milik wisatawan, menyaring status, membatalkan pesanan yang masih menunggu, serta menampilkan tiket yang dapat dicetak/disimpan sebagai PDF setelah status dibayar. |

### 3.4.2 Interaksi dan Kebutuhan Performansi

Halaman katalog, autentikasi, pemesanan, pembayaran, dan riwayat dirender oleh Laravel melalui Blade. Pada halaman destinasi, wisatawan dapat memasukkan kata kunci dan memilih minat seperti pantai, alam, petualangan, budaya, sejarah, snorkeling, keluarga, trekking, atau kuliner. Sistem menggabungkan pilihan tersebut menjadi kueri, membandingkannya dengan teks setiap destinasi, lalu menyusun hasil dari skor kemiripan tertinggi. Kartu hasil menampilkan skor kecocokan dan kata yang sama sebagai penjelasan rekomendasi.

Perhitungan harga dan pemeriksaan jadwal/kuota dilakukan kembali di server saat permintaan pemesanan diproses. Karena itu, nilai pada peramban tidak menjadi dasar tunggal penetapan tagihan. Konfirmasi pembayaran menggunakan transaksi basis data agar status booking, status payment, dan kuota diperbarui secara konsisten. Pembayaran yang tersedia pada implementasi ini masih simulasi.

Tampilan menggunakan kelas responsif Bootstrap agar dapat diakses melalui peramban desktop maupun perangkat bergerak. Antarmuka belum menggunakan AJAX atau Livewire untuk pembaruan data katalog; pemilihan preferensi dan pencarian mengirim formulir lalu memuat kembali hasil dari server. Angka waktu respons belum dicantumkan karena belum diukur pada lingkungan dan skenario beban yang ditetapkan. Pengukuran waktu muat, jumlah data, dan akses bersamaan perlu dilaporkan pada tahap pengujian, bukan diasumsikan sebagai hasil implementasi.

Perhitungan CBF dilakukan di memori aplikasi atas kumpulan destinasi aktif. Pendekatan ini sesuai untuk purwarupa dengan jumlah data terbatas. Untuk katalog yang lebih besar, pengindeksan atau cache vektor dan pengukuran beban perlu dipertimbangkan.

### 3.4.3 Instalasi dan Konfigurasi

#### Lingkungan lokal Windows dengan XAMPP

1. Jalankan MySQL dari XAMPP Control Panel. Apache dapat dijalankan bila diperlukan untuk phpMyAdmin; aplikasi dapat dilayani oleh server pengembangan Laravel.
2. Buka PowerShell dan masuk ke direktori proyek:

   ```powershell
   cd "C:\Users\LENOVO\Documents\MataKuliah Semester V\PSIKC II\pandeglangtrip_v2-main\pandeglangtrip_v2-main"
   ```

3. Pasang dependensi PHP. Jika berkas `.env` belum tersedia, salin contoh konfigurasi:

   ```powershell
   composer install
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   ```

4. Atur `.env` sesuai MySQL lokal. Contoh untuk konfigurasi XAMPP standar:

   ```dotenv
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pandeglangtrip_v2
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Buat basis data `pandeglangtrip_v2` melalui phpMyAdmin sebelum menjalankan migrasi. Jika `APP_KEY` masih kosong pada instalasi pertama, jalankan `& "C:\xampp\php\php.exe" artisan key:generate`.

5. Terapkan migrasi yang belum dijalankan. Migrasi CBF menambahkan kolom kategori dan fitur destinasi tanpa menghapus tabel yang sudah ada:

   ```powershell
   & "C:\xampp\php\php.exe" artisan migrate
   ```

6. Pasang dan bangun aset antarmuka. Pada PowerShell, `npm.cmd` dapat digunakan bila kebijakan eksekusi memblokir `npm.ps1`:

   ```powershell
   npm.cmd install
   npm.cmd run build
   & "C:\xampp\php\php.exe" artisan storage:link
   ```

7. Jalankan aplikasi dan buka alamat yang ditampilkan terminal:

   ```powershell
   & "C:\xampp\php\php.exe" artisan serve
   ```

Untuk instalasi data contoh dari basis data kosong, seeder dapat dijalankan sesuai kebutuhan demonstrasi. Hindari menjalankan seeder berulang pada basis data yang sudah dipakai tanpa memeriksa dampaknya terhadap jadwal dan kuota contoh.

#### Lingkungan produksi

Penerapan produksi memerlukan VPS/hosting Linux, Nginx atau Apache, PHP yang memenuhi versi proyek, MySQL/MariaDB, HTTPS, dan penyimpanan berkas yang dapat ditulis aplikasi. Konfigurasi produksi menggunakan `APP_ENV=production`, `APP_DEBUG=false`, URL HTTPS, kredensial basis data khusus aplikasi, serta nilai `APP_KEY` yang tersimpan aman. Berkas `.env` dan kredensial tidak dimasukkan ke repositori publik. Sebelum migrasi produksi, siapkan cadangan basis data dan berkas unggahan. Aset Vite dibangun sebelum rilis, lalu migrasi non-destruktif dijalankan pada basis data target.

Implementasi saat ini tidak menghubungkan kredensial Payment Gateway. Variabel gateway tidak perlu diisi untuk demo pembayaran simulasi. Integrasi gateway nyata baru dapat dilakukan setelah penyedia, kredensial, callback, rekonsiliasi, dan pengujian keamanan ditetapkan.

### 3.4.4 Persiapan Penerapan kepada Organisasi

Penerapan kepada mitra wisata di Kabupaten Pandeglang masih merupakan rencana. Sebelum aplikasi dipublikasikan, pengelola perlu menyiapkan data destinasi yang benar, terutama kategori, lokasi, deskripsi, serta aktivitas/fasilitas yang digunakan untuk rekomendasi. Data harus diperiksa bersama mitra agar hasil CBF tidak hanya bergantung pada contoh atau teks yang belum lengkap.

Tahap penerapan yang disarankan meliputi pencadangan data, konfigurasi VPS dan HTTPS, migrasi basis data, pemeriksaan akses sesuai peran, pengisian data destinasi, sosialisasi singkat kepada pengelola untuk melengkapi data produk dan jadwal, serta uji coba terbatas bersama perwakilan wisatawan. Catat kendala, waktu respons, keberhasilan pemesanan, serta pemahaman pengguna sebelum memperluas akses. Kegiatan tersebut belum dinyatakan selesai sebelum benar-benar dilakukan.

### 3.4.5 Panduan Penggunaan Wisatawan

| Fitur | Langkah penggunaan |
|---|---|
| Registrasi dan login | Buka halaman daftar wisatawan, isi nama, email, kata sandi, dan data yang diminta, kemudian kirim formulir. Untuk pengguna terdaftar, masukkan email dan kata sandi pada halaman masuk. |
| Cari dan rekomendasi destinasi | Buka katalog destinasi. Masukkan kata kunci dan/atau pilih satu atau beberapa minat, lalu tekan tombol pencarian. Bandingkan urutan skor dan alasan kecocokan pada kartu. |
| Pesan tiket destinasi | Buka detail destinasi, pilih jadwal kunjungan dan jumlah tiket, periksa ringkasan, lalu kirim pemesanan. Sistem memeriksa kembali kuota dan menghitung total di server. |
| Pesan paket tur | Buka detail paket tur, pilih jadwal dan jumlah peserta, periksa harga, kemudian kirim pemesanan. |
| Bayar | Pada pesanan berstatus menunggu, pilih metode yang tersedia dan tekan konfirmasi. Dalam versi ini proses tersebut adalah simulasi dan tidak memindahkan uang. |
| Lihat riwayat dan tiket | Buka menu pemesanan untuk menyaring status atau melihat detail. Setelah status menjadi dibayar, buka E-Ticket lalu gunakan fungsi cetak peramban dan pilih “Simpan sebagai PDF” bila ingin menyimpan salinan. |
| Batalkan pesanan | Pada detail pesanan yang masih menunggu pembayaran, pilih pembatalan dan konfirmasi. Pesanan yang sudah dibayar tidak dapat dibatalkan melalui alur ini. |

### Catatan kesesuaian rancangan

Implementasi CBF menggunakan TF-IDF dan cosine similarity atas kata kunci/minat dengan atribut nama, kategori, lokasi, deskripsi, dan aktivitas/fasilitas. Pemrosesan teks saat ini mencakup case folding, tokenisasi, pembersihan tanda baca, dan stopword removal. Stemming Nazief–Adriani yang tertulis pada uraian metode belum terintegrasi dalam kode ini; naskah proposal perlu menyebut batasan tersebut atau tahap implementasi berikutnya perlu menambahkan stemmer dan menguji dampaknya.

Kolom kategori dan aktivitas/fasilitas telah ditambahkan pada basis data. Data contoh Pantai Carita dan Curug Putri diisi oleh seeder. Untuk data destinasi lain yang sudah tersimpan, pengelola perlu melengkapi kedua atribut melalui formulir produk agar alasan dan peringkat rekomendasi lebih informatif.

Pembayaran eksternal juga belum diintegrasikan. Proposal dan petunjuk penggunaan harus menyebut pembayaran sebagai simulasi sampai gateway nyata benar-benar dikonfigurasi dan diuji. E-Ticket saat ini berupa halaman yang dapat dicetak/disimpan ke PDF melalui peramban, bukan berkas PDF yang dibuat otomatis oleh server.
