# PandeglangTrip

Laravel 12 tourism booking app with Breeze authentication, nwidart HMVC modules, Blade, Bootstrap 5, Bootstrap Icons, and Vite. Built directly in this project root.

## Run locally

Start MySQL in XAMPP. The app uses **only** the existing MySQL/MariaDB database `pandeglangtrip_v2`; the local configuration uses `127.0.0.1:3306`, user `root`, and an empty password. Adjust the MySQL credentials in `.env` if needed, keeping the database name unchanged.

Dependencies and the application key are already configured. Start the application:

```powershell
php artisan serve
```

Open [PandeglangTrip](http://127.0.0.1:8000). The compiled assets are ready. For frontend development, run this in a second terminal:

```powershell
npm run dev
```

To rebuild assets:

```powershell
npm run build
```

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| wisatawan | wisatawan@example.com | password |
| pengelola | pengelola@example.com | password |

Registration has separate wisatawan and pengelola forms. Pengelola accounts activate immediately. There are exactly two roles.

## Demo flow

1. Log in as wisatawan; open a destination or tour.
2. Select an available schedule and participant count.
3. Submit the booking. It starts PENDING with an UNPAID payment; quota is unchanged.
4. Select QRIS, DANA, OVO, GOPAY, or TRANSFER BANK and click **Konfirmasi Pembayaran**.
5. Booking and payment become PAID, paid_at is filled, and schedule quota decreases atomically.
6. Open booking history/detail and add or update a review.
7. Log in as pengelola to manage products/schedules and inspect transactions/reports.

Payment is a local simulation and does not transfer money. Pending bookings do not reserve seats. Quota is rechecked when payment is confirmed, so a pending booking can become unpayable if another booking takes the remaining seats. Pending bookings can be cancelled without changing stock.

### Uji manual enam modul wisatawan

1. Daftar sebagai wisatawan atau masuk memakai akun demo.
2. Buka **Destinasi**, cari `berenang`, `air terjun`, atau `murah`, lalu periksa urutan, skor kecocokan, dan alasan pada setiap kartu. Kata berimbuhan diproses dengan Sastrawi; tingkat harga dihitung relatif terhadap katalog destinasi aktif. Pastikan data kategori, deskripsi, dan aktivitas/fasilitas destinasi terisi agar rekomendasi informatif.
3. Buka detail destinasi, pilih jadwal dan jumlah tiket. Estimasi total pada halaman berubah saat jumlah diubah; nilai akhir tetap dihitung ulang oleh server saat pemesanan disimpan.
4. Ulangi alur dari katalog **Paket wisata** untuk memesan tur.
5. Pada halaman pembayaran, pilih metode dan tekan **Konfirmasi Pembayaran**. Status akan berubah menjadi PAID sebagai simulasi lokal; tidak ada gateway eksternal atau transfer uang sungguhan.
6. Buka **Pemesanan saya** untuk memeriksa status, detail, dan E-Ticket. E-Ticket hanya tersedia setelah pembayaran simulasi berhasil dan dapat dicetak/disimpan menjadi PDF melalui peramban.
7. Untuk membatalkan, gunakan pesanan yang masih PENDING. Pembatalan setelah pembayaran belum didukung karena kebijakan pengembalian dana/gateway belum ditetapkan.

Hindari `php artisan migrate:fresh --seed` pada basis data yang menyimpan data penting karena perintah itu menghapus dan membuat ulang seluruh tabel. Gunakan basis data uji terpisah bila menjalankan rangkaian pengujian otomatis.

## Data and validation

- Product master records have no stock; schedules hold quota and remaining_quota.
- Payment, booking, and schedule updates use one transaction with MySQL row locks.
- Schedule quota edits preserve sold seats. Dates/times cannot change once a schedule has bookings.
- Products and schedules with bookings cannot be deleted; deactivate them instead.
- All management, dashboard, transaction, and report queries scope by owner_id.
- Booking details, payments, and reviews belong to the authenticated wisatawan.
- Reviews require a paid booking, and a unique database key permits one review per user/product.
- Reports filter by **booking creation date** (inclusive) and count revenue only from PAID bookings. Best sellers rank paid participant quantities.
- Product images upload to storage/app/public/products. Run `php artisan storage:link` if the public link is absent. Missing images fall back to local SVGs under public/images/placeholders.
- Password reset emails use Laravel's local log mailer; see storage/logs/laravel.log.

## Modules

Public, Auth, Wisatawan, Pengelola, Destinations, Tours, Bookings, Payments, Reviews, Reports. Module controllers/routes/views implement the features; related Eloquent models live in app/Models. Shared layouts live in resources/views/layouts. Bootstrap assets and icon fonts are bundled locally.

## Verification

```powershell
php artisan route:list
php artisan migrate:fresh --seed
php artisan test
npm run build
```

**migrate:fresh and the test suite rebuild the tables in pandeglangtrip_v2.** This is the designated local demo database. Tests enforce that exact database and never use SQLite or a separate test database. Tests seed local fixtures and normally roll back scenario data. Re-run `php artisan migrate:fresh --seed` to restore a clean demo.

If PHP ZIP is disabled during Composer installation, enable the existing extension for the command: `php -d extension=zip C:\Users\Fadhil\composer\composer.phar install`. No PHP configuration file changes are needed.

## Milestone commits

T1 setup; T2 database; T3 public pages; T4 owner management; T5 booking; T6 payment; T7 history/reviews; T8 transactions/reports; T9 final polish/verification. Each milestone is committed locally using the exact task-file message.

## Local travel photography

The hero and four demo products use optimized, locally bundled WebP photographs under public/images/photos. Photographer credits, original source pages, licenses, and adaptation details are in public/images/photos/CREDITS.md and on the footer-linked /photo-credits page. The original SVGs remain as missing-image fallbacks.

Run php artisan db:seed --class=TravelImageSeeder to assign only the demo products' photo paths when no uploaded photo is set. This does not reset users, bookings, payments, schedules, or quotas. DatabaseSeeder also calls this image seeder for a future fresh demo installation.
