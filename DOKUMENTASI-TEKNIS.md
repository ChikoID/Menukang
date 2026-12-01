# Dokumentasi Teknis Menukang

Dokumen ini menggambarkan implementasi yang ditemukan pada kode proyek saat ini. Ia bukan rancangan arsitektur baru: bagian “belum tersedia” menandai batas implementasi yang terlihat, bukan keputusan tentang fitur atau arsitektur masa depan. Konfigurasi rahasia pada `.env` tidak dibaca atau disalin ke dokumen ini.

## 1. Ringkasan sistem

Menukang adalah aplikasi marketplace jasa tukang berbasis Laravel. Aplikasi menggunakan halaman server-rendered Blade dan rute web berbasis session. Model domain utamanya mencakup pelanggan, tukang, jenis tukang, area layanan, pesanan, penawaran, pembayaran, perubahan pekerjaan, linimasa, dan ulasan.

Versi yang dikonfirmasi dari lingkungan kerja: Laravel Framework 13.43.0, PHP 8.4.27, dan Laravel Boost 2.10.4. Batas versi di manifest adalah PHP `^8.3` dan Laravel `^13.17`. Versi frontend di bawah adalah rentang yang dideklarasikan di `package.json`, bukan klaim versi hasil instalasi npm:

| Area | Implementasi |
|---|---|
| Backend | Laravel, PHP |
| UI | Blade, Tailwind CSS 4, Flowbite 4 |
| JavaScript peta | Leaflet 1.9, OpenStreetMap tiles |
| Build aset | Vite |
| Database default contoh | SQLite; konfigurasi koneksi MySQL/MariaDB, PostgreSQL, dan SQL Server juga tersedia |
| Database workspace yang diperiksa | SQLite |
| Auth | Guard web berbasis session dan model Eloquent `User` |

### Alur request secara umum

```text
Browser
  -> routes/web.php
  -> middleware web (session, CSRF, dll.) / guest / auth / roles
  -> Controller
       -> Form Request atau validasi request
       -> Policy / Gate untuk otorisasi resource
       -> Model Eloquent dan transaksi database bila diperlukan
       -> Storage untuk file yang diunggah
  -> Blade view atau redirect + flash message
  -> Browser
```

`bootstrap/app.php` mendaftarkan alias middleware `roles` dan mengatur format JSON untuk request `/api/*` atau request yang meminta JSON. Namun, pada kode yang diperiksa hanya ada `routes/web.php` dan `routes/console.php`; tidak ditemukan endpoint API aplikasi.

## 2. Peta direktori

| Lokasi | Tanggung jawab |
|---|---|
| `app/Http/Controllers/` | Mengorkestrasi request web, otorisasi, penyimpanan model, dan pemilihan view/redirect |
| `app/Http/Requests/` | Validasi input serta otorisasi untuk beberapa aksi, termasuk pesanan, pembayaran, penawaran, ulasan, profil, dan admin |
| `app/Http/Middleware/` | Middleware role aplikasi |
| `app/Models/` | Model Eloquent, relasi, casts, query scopes, dan sebagian aturan domain |
| `app/Policies/` | Aturan akses pesanan dan portofolio |
| `app/Enums/` | Status pesanan dan transisinya |
| `app/Support/` | Perhitungan jarak dan definisi detail pesanan spesifik jenis tukang |
| `app/Exceptions/` | Exception domain untuk agreement/data yang sudah terkunci |
| `app/helpers.php` | Helper URL foto dan format Rupiah, dimuat melalui Composer autoload |
| `routes/web.php` | Semua route HTTP aplikasi yang terdaftar |
| `routes/console.php` | Tempat deklarasi route/perintah console |
| `resources/views/` | Halaman Blade, layout, partial, dan komponen Blade |
| `resources/css/app.css` | Tailwind, Flowbite, tema warna, dan aturan print |
| `resources/js/app.js` | Inisialisasi Flowbite, Leaflet, pemilih titik lokasi, dan geolocation |
| `database/migrations/` | Evolusi skema database |
| `database/factories/` | Factory model untuk data uji |
| `database/seeders/` dan `database/data/` | Data awal dan data demo |
| `config/` | Konfigurasi Laravel yang membaca nilai runtime dari environment |
| `public/` | Front controller, aset statis, dan hasil build Vite |
| `storage/` | Log, cache/session berbasis file, dan file aplikasi |
| `tests/` | Suite Pest; saat ini berisi contoh unit dan feature test |

## 3. Frontend dan halaman

### Pola tampilan

- Halaman menggunakan Blade; layout utama `resources/views/layouts/app.blade.php` memasang navbar, flash message, konten, footer, token CSRF, Vite CSS/JS, dan stack style/script.
- Komponen Blade di `resources/views/components/` digunakan ulang untuk kartu tukang, status, bintang ulasan, ringkasan harga, upload foto, pemilih lokasi, dan empty state.
- Halaman utama ada di `landing/`, pencarian/profil tukang di `workers/`, autentikasi di `auth/`, profil akun di `profile/`, dashboard per role di `dashboard/`, administrasi di `admin/`, dan detail/pengajuan pekerjaan di `orders/`.
- Aset CSS dan JavaScript diproses oleh Vite. Untuk pengembangan gunakan `npm run dev`; untuk rilis/build gunakan `npm run build`.

### Peta dan lokasi

Leaflet dipasang dari npm dan diekspos sebagai `window.L` untuk skrip inline di Blade. Peta mengambil tile dari `tile.openstreetmap.org`. Pemilih lokasi dapat memakai klik/drag marker atau geolocation browser; izin lokasi dan ketersediaan HTTPS bergantung pada browser. Titik yang dipilih dikirim sebagai latitude/longitude ke backend, lalu divalidasi kembali.

Pencarian tukang membagikan filter antara daftar dan peta. Daftar memakai paginasi 12 baris, sedangkan peta mengambil seluruh hasil filter. Filter yang tersedia mencakup jenis tukang, kecamatan layanan, pengalaman minimum, verifikasi, dan jangkauan dari titik asal. Jika koordinat tukang tidak tersedia, marker peta dapat diperkirakan dari kecamatan layanan dan ditandai sebagai perkiraan. Jarak dihitung dengan rumus Haversine (jarak garis lurus, bukan jarak jalan). Asal pencarian dipilih dari koordinat request, atau koordinat profil user yang login.

### Dependensi eksternal pada UI

- Tile peta: OpenStreetMap.
- Font Awesome 7.3.1: stylesheet CDN yang dipanggil layout.
- Font Raleway dan Open Sans: konfigurasi font Vite plugin mengarah ke Bunny Fonts.
- Sebagian gambar landing memakai URL Unsplash.

Ini adalah permintaan resource dari browser, bukan API backend Menukang. Penggunaan layanan eksternal harus tetap mematuhi kebijakan, atribusi, dan ketersediaan layanan penyedia.

## 4. Routing, middleware, controller, dan authorization

`php artisan route:list --except-vendor` menghasilkan 59 route aplikasi pada saat pemeriksaan.

| Kelompok | Route utama | Akses |
|---|---|---|
| Halaman publik | `GET /` | Publik |
| Auth | `GET/POST /login`, `GET/POST /register` | Middleware `guest` |
| Akun | `GET/PUT /profile`, `POST /logout`, `GET /dashboard` | `auth` |
| Katalog | `GET /workers`, `GET /workers/{worker}` | `WorkerController@index/show`; publik |
| Pesanan | `GET /workers/{worker}/orders/create`, `POST /workers/{worker}/orders`, `GET /orders/{order}` | `OrderController@create/store/show`; `auth` dan Policy/Form Request |
| Penawaran | `GET /orders/{order}/offer/edit`, `PUT /orders/{order}/offer`, `POST /orders/{order}/offer/accept` | `OfferController`, `OrderOfferController`; `auth` dan Policy/Form Request |
| Pembayaran | `POST /orders/{order}/payments`, `POST /orders/{order}/payments/{payment}/confirm` | `PaymentController`; `auth`, Policy, dan pemeriksaan relasi pembayaran ke order |
| Pekerjaan | `POST /orders/{order}/start`, `/complete`, `/progress`, `/change-requests`, `/change-requests/{changeRequest}/approve`, `/reject`, `/review` | `OrderProgressController`, `ProgressLogController`, `ChangeRequestController`, `ReviewController`; `auth` dan Policy/Form Request |
| Admin | `/admin/dashboard`, resource `/admin/users`, `/admin/worker-types`, `/admin/price-references`, `POST /admin/workers/{worker}/verify`, `GET /admin/orders` | `auth` + `roles:admin` |
| Tukang | `/tukang/dashboard`, resource `/tukang/portfolios` | `auth` + `roles:tukang` |
| Pelanggan | `/pelanggan/dashboard` | `auth` + `roles:pelanggan` |

Middleware `CheckRoleMiddleware` memeriksa autentikasi dan memastikan role cocok dengan salah satu parameter middleware; kegagalan role menghasilkan HTTP 403. Grup `auth` dan `guest` adalah middleware Laravel.

`OrderPolicy` menentukan siapa yang boleh melihat pesanan dan siapa yang boleh melakukan aksi menurut relasi pemilik/pekerja serta status order. `PortfolioPolicy` membatasi portofolio ke tukang yang memiliki profil dan portofolionya. Aksi yang menggunakan `Gate::authorize` atau Form Request menjalankan pemeriksaan ini di sisi server; kondisi tombol di Blade hanya membantu UX, bukan pengganti otorisasi.

Catatan cakupan route:

- Enum dan Policy menyediakan beberapa aturan tambahan, seperti `respond`, `cancel`, `update`, dan `delete` pesanan, tetapi tidak ditemukan route/controller web untuk menjalankan seluruh aksi tersebut.
- Tidak ada route API, endpoint webhook, route reset password, atau route verifikasi email pada route aplikasi yang diperiksa.
- Admin dapat melihat daftar semua pesanan melalui halaman admin; detail memakai halaman pesanan bersama dan Policy mengizinkan admin melihatnya.
- Route memakai implicit model binding untuk parameter model. Aksi pembayaran dan perubahan juga memastikan record anak yang dikirim memang milik order pada URL.

## 5. Autentikasi, sesi, dan cookie

- Guard default adalah `web`, dengan driver `session` dan provider Eloquent `User`.
- Login memvalidasi email/password lalu `Auth::attempt`; session diregenerasi sesudah login.
- Logout menjalankan `Auth::logout`, menginvalidasi session, dan meregenerasi token CSRF.
- Registrasi publik hanya menerima role `tukang` atau `pelanggan`; admin dibuat melalui seeder atau panel admin.
- Password minimal 8 karakter pada registrasi dan disimpan melalui cast `hashed` pada model `User`.
- Konfirmasi email dan reset password belum memiliki alur route/UI walaupun kolom/token dasar tersedia di skema.
- `.env.example` mengatur session driver `database`, masa idle 120 menit, cookie `HttpOnly`, dan `SameSite=Lax` melalui konfigurasi Laravel. Nilai session encryption contoh adalah `false`. HTTPS-only cookie dikendalikan oleh konfigurasi `SESSION_SECURE_COOKIE`; nilai produksi harus ditentukan berdasarkan domain dan TLS deployment.
- Tabel `sessions` menyimpan payload session dan metadata user-agent/IP jika driver database digunakan. Cookie browser menyimpan identifier session, bukan data bisnis seluruh aplikasi.

## 6. Model domain dan relasi database

Diagram ringkas relasi:

```mermaid
erDiagram
    USERS ||--o| WORKERS : "profil tukang"
    WORKER_TYPES ||--o{ WORKERS : "kategori"
    DISTRICTS ||--o{ USERS : "domisili"
    WORKERS }o--o{ DISTRICTS : "district_worker"
    WORKER_TYPES ||--o{ PRICE_REFERENCES : "acuan harga"
    USERS ||--o{ ORDERS : "customer_id"
    WORKERS ||--o{ ORDERS : "tukang penerima"
    PRICE_REFERENCES o|--o{ ORDERS : "opsional"
    DISTRICTS o|--o{ ORDERS : "lokasi"
    WORKERS ||--o{ PORTFOLIOS : "portofolio"
    ORDERS ||--o{ ORDER_PHOTOS : "foto"
    ORDERS ||--o| SURVEYS : "survei"
    SURVEYS ||--o{ TECHNICAL_NOTES : "catatan"
    ORDERS ||--o| OFFERS : "penawaran"
    OFFERS ||--o{ OFFER_ITEMS : "rincian"
    ORDERS ||--o{ PAYMENTS : "pembayaran"
    ORDERS ||--o{ CHANGE_REQUESTS : "perubahan"
    ORDERS ||--o{ PROGRESS_LOGS : "linimasa"
    ORDERS ||--o| REVIEWS : "ulasan"
    WORKERS ||--o{ REVIEWS : "dinilai"
    USERS ||--o{ REVIEWS : "customer_id"
```

Diagram ini menunjukkan relasi yang didefinisikan pada model Eloquent. Constraint database tidak selalu mengunci kardinalitas yang sama: misalnya `User::worker()` didefinisikan `hasOne`, tetapi migration `workers.user_id` belum memiliki unique index. Alur aplikasi membuat satu profil per user, tetapi constraint DB itu sendiri belum mencegah duplikasi jika data ditulis di luar alur tersebut.

| Tabel | Isi dan relasi penting |
|---|---|
| `users` | Identitas, email, password hash, role, alamat, foto, domisili, koordinat; `district_id` dapat null |
| `workers` | Profil tukang milik `users`; terkait ke `worker_types`, status aktif/nonaktif, tahun pengalaman, verifikasi |
| `worker_types` | Kategori tukang; memiliki profil tukang dan acuan harga |
| `districts` | Kecamatan dengan titik pusat latitude/longitude |
| `district_worker` | Pivot cakupan layanan tukang dan `service_radius_km` opsional |
| `price_references` | Acuan min/max harga per jenis tukang, unit, material, deskripsi, status aktif |
| `orders` | Pemesan, tukang, rincian pekerjaan JSON, lokasi, jadwal, kesepakatan, status, dan alasan pembatalan |
| `order_photos` | Lokasi file foto pekerjaan dengan jenis foto |
| `offers` | Satu penawaran per pesanan: DP, penanggung material, estimasi hari, catatan, waktu persetujuan |
| `offer_items` | Baris rincian penawaran: keterangan, jumlah, harga satuan, posisi |
| `surveys` | Maksimal satu survei per pesanan; jadwal, waktu survei, biaya, temuan |
| `technical_notes` | Saran/risiko teknis milik survei dan waktu pengakuan pelanggan |
| `payments` | Pembayaran yang dicatat pelanggan; bukti, metode, jumlah, waktu konfirmasi tukang |
| `change_requests` | Permintaan perubahan pekerjaan dan biaya tambahan; status pending/approved/rejected |
| `progress_logs` | Entri linimasa manual atau peristiwa sistem, dengan foto opsional |
| `reviews` | Satu ulasan per pesanan; rating, komentar, pelanggan dan tukang |
| `portfolios` | Karya/foto yang dimiliki profil tukang |
| Infrastruktur Laravel | `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, dan `migrations` |

Foreign key database mengatur penghapusan terkait: banyak record anak dihapus berantai, sedangkan beberapa referensi opsional seperti domisili/acuan harga menggunakan `nullOnDelete`. Rincian persis kolom, unique index, dan foreign key sumber kebenarannya adalah migration di `database/migrations/`.

### Penyimpanan detail pesanan fleksibel

`OrderDetailFields` menghasilkan field yang berbeda menurut nama jenis tukang:

- Jenis dengan nama mengandung “bangunan”: jenis pekerjaan, luas, jumlah lantai, dan status material tersedia.
- Jenis dengan nama mengandung “kebun”: jenis pekerjaan, luas lahan, jumlah tanaman, risiko dekat bangunan/kabel, dan kebutuhan pembuangan limbah.

Nilainya divalidasi, dinormalisasi, lalu disimpan di kolom JSON `orders.details`. Jenis tukang lain saat ini tidak mendapat field khusus. Karena kategori dikenali dari nama, pengubahan nama jenis tukang dapat memengaruhi field yang tampil dan divalidasi.

## 7. Alur bisnis utama

### A. Registrasi dan pembuatan profil

1. Pengunjung memilih pelanggan atau tukang.
2. Server memvalidasi identitas, email unik, password terkonfirmasi, role, kecamatan, dan data profil tukang bila berlaku.
3. Dalam satu transaksi, sistem membuat `users`. Untuk role tukang, sistem juga membuat `workers` dan menyinkronkan kecamatan layanan ke `district_worker`.
4. User langsung login dan diarahkan ke dashboard berdasarkan role.

### B. Menemukan tukang

1. `WorkerController@index` menerima filter dan memvalidasi ID/koordinat.
2. Query hanya mengambil tukang aktif, lalu menerapkan filter jenis, kecamatan layanan, pengalaman, terverifikasi, dan jangkauan bila tersedia titik asal.
3. Relasi user/jenis/kecamatan dan agregat rating dimuat untuk mencegah query berulang saat membuat daftar.
4. Daftar dipaginasi, sedangkan marker peta dibangun dari hasil filter penuh.
5. Radius layanan membandingkan jarak Haversine titik asal ke pusat kecamatan dengan radius pivot. Kecamatan tanpa radius hanya dianggap menjangkau titik di kecamatan terdekat menurut pusat kecamatan; ini pendekatan geografis, bukan geocoding atau routing jalan.

### C. Membuat pesanan

1. Hanya pelanggan dapat membuka dan mengirim pengajuan kepada tukang aktif.
2. Form memuat data pekerjaan, detail JSON khusus kategori, alamat/kecamatan/koordinat, tanggal, acuan harga opsional, nama/telepon penerima opsional, dan dua foto wajib.
3. `StoreOrderRequest` memeriksa kepemilikan pilihan acuan harga terhadap jenis tukang, format/rentang koordinat, wilayah layanan, dan file gambar. Detail JSON dibersihkan melalui `OrderDetailFields`.
4. Order dibuat dengan status `pending`; foto objek dan lingkungan disimpan di disk `public` di bawah `orders/{id}`, lalu path-nya dicatat di `order_photos`.
5. Pembuatan row database berjalan dalam transaksi. Jika proses melempar exception, file yang sudah tersimpan dihapus dan exception diteruskan.

### D. Membuat dan menyetujui penawaran

1. Hanya tukang yang menerima order dapat membuat/memperbarui penawaran selama order belum terkunci.
2. `SaveOfferRequest` membatasi 1–30 item, memvalidasi kuantitas dan harga, metode material, hari estimasi, catatan, serta DP tidak melebihi jumlah item.
3. Dalam transaksi, sistem membuat/memperbarui `offers`, mengganti `offer_items`, dan mengubah `pending` menjadi `approved`.
4. Pelanggan menyetujui melalui `AcceptOfferRequest`. Jika survei memiliki catatan teknis, semua catatan yang belum diakui harus dicentang pada submit ini.
5. Transaksi menandai catatan teknis yang dipilih, mengisi `offers.approved_at`, menyalin total/DP/material ke `orders`, lalu mengubah status menjadi `agreed`.
6. Setelah disetujui, model `Offer` dan `OfferItem` menolak perubahan/penghapusan melalui `AgreementLockedException`.

**Batas implementasi survei:** tabel/model `Survey` dan `TechnicalNote`, relasi, factory, serta pemeriksaan acknowledgement sudah ada. Namun tidak ditemukan controller, route, atau UI untuk menjadwalkan/mencatat survei dan membuat catatan teknis. Jadi bagian itu belum menjadi alur yang dapat dijalankan pengguna melalui aplikasi web yang diperiksa.

### E. Pembayaran, pekerjaan, dan perubahan lingkup

- Pelanggan dapat mencatat pembayaran saat order berstatus `agreed` atau `processing`. Nominal dibatasi pada sisa yang belum dikonfirmasi, dikurangi pembayaran yang masih menunggu konfirmasi.
- Metode `cash`, `transfer`, dan `ewallet` adalah pencatatan metode saja. Bukti gambar diwajibkan kecuali tunai; tidak ada integrasi payment gateway yang ditemukan.
- Tukang penerima mengonfirmasi penerimaan. Hanya pembayaran dengan `confirmed_at` yang mengurangi tagihan dan dihitung sebagai terbayar. Pembayaran terkonfirmasi tidak dapat diubah/dihapus melalui model.
- Tukang memulai pekerjaan; status beralih ke `processing` dan sistem menulis `ProgressLog` jenis system.
- Tukang menambah catatan progres dengan foto opsional ke linimasa.
- Jika ada pekerjaan tambahan, tukang mengirim `ChangeRequest` dengan foto bukti. Pelanggan dapat menyetujui atau menolak. Persetujuan menambah `orders.agreed_price` dalam transaksi; perubahan yang sudah ditanggapi terkunci.
- Penyelesaian hanya dapat dilakukan tukang penerima saat sisa pembayaran nol dan tidak ada change request pending. Pemeriksaan diulang dalam transaksi dengan row lock; status menjadi `completed` dan linimasa sistem mencatat penyelesaian.

### Status pesanan

`OrderStatus` mendefinisikan transisi yang diizinkan:

- `draft` -> `pending` atau `cancelled`
- `pending` -> `approved`, `rejected`, atau `cancelled`
- `approved` -> `agreed` atau `cancelled`
- `agreed` -> `processing` atau `cancelled`
- `processing` -> `completed`
- `completed`, `rejected`, dan `cancelled` adalah status akhir.

Order web baru dibuat langsung sebagai `pending`. Menyimpan penawaran pertama memindahkan `pending` ke `approved`; persetujuan penawaran memindahkan ke `agreed`; aksi mulai dan selesai mengubah ke `processing` lalu `completed`. `rejected`/`cancelled` didukung enum, tetapi route web untuk aksi penolakan/pembatalan tidak ditemukan. `draft`/`update`/`delete` juga tidak digunakan dalam alur route pesanan yang ada.

### F. Ulasan

Pelanggan pemesan dapat memberi rating 1–5 dan komentar setelah order selesai. Validasi dan unique index `reviews.order_id` membatasi satu ulasan per order. Rating dan jumlah review dipakai pada profil tukang dan dashboard.

### G. Administrasi

- Pengguna: daftar, pencarian nama/email, filter role, tambah/edit/hapus, termasuk pembuatan/pembaruan profil tukang terkait. Admin tidak dapat menghapus dirinya sendiri atau mengubah rolenya sendiri.
- Jenis tukang: CRUD; jenis yang masih dipakai pekerja tidak dapat dihapus agar cascade tidak menghapus profil pekerja.
- Acuan harga: CRUD, filter teks/jenis, rentang harga, unit, material, status aktif.
- Verifikasi tukang: mengisi `verified_at`.
- Pesanan: daftar seluruh order, filter status, pencarian judul/nama pelanggan/nama tukang.

## 8. Validasi dan otorisasi input

Sebagian besar aksi domain memakai Form Request khusus; beberapa validasi dilakukan langsung di controller/request. Validasi server tetap berlaku meskipun browser mempunyai validasi HTML.

| Input/aksi | Pembatasan penting |
|---|---|
| Registrasi | Email unik; password minimal 8 dan confirmed; role publik `tukang`/`pelanggan`; tukang harus memilih jenis dan minimal satu kecamatan layanan |
| Profil | Email unik kecuali email sendiri; koordinat berpasangan dan dalam rentang bumi; foto JPG/JPEG/PNG/WEBP maksimal 2 MB |
| Pengajuan kerja | Judul/deskripsi/alamat wajib; jadwal tidak di masa lalu; acuan harga harus aktif dan dari kategori tukang terkait; dua foto masing-masing maksimal 4 MB |
| Penawaran | 1–30 rincian; kuantitas positif; harga tidak negatif; DP tidak lebih dari total |
| Pembayaran | Jumlah positif dan tidak lebih dari `payableAmount`; bukti maksimal 4 MB kecuali tunai |
| Perubahan kerja | Judul/alasan/biaya/foto wajib; biaya tambahan positif; foto maksimal 4 MB |
| Progres | Judul wajib; note maksimal 2.000 karakter; foto opsional maksimal 4 MB |
| Portofolio | Foto wajib saat create, opsional saat update; gambar JPG/JPEG/PNG/WEBP maksimal 5 MB |
| Ulasan | Satu per order; rating 1–5; komentar maksimal 2.000 karakter |

Relasi model memakai `$fillable`/atribut `Fillable` dan cast untuk membatasi atribut mass-assignment serta memastikan nilai seperti password, koordinat, jumlah, status enum, tanggal, dan JSON dikonversi sesuai kebutuhan. Akses ke order diperiksa berdasarkan aktor dan status melalui Policy/Form Request, bukan hanya berdasarkan ID route.

## 9. Database, migration, factory, dan seeder

- Migration adalah sumber definisi skema. Jalankan `php artisan migrate` untuk menerapkannya; jangan mengedit skema produksi langsung tanpa migration.
- SQLite adalah koneksi default pada `.env.example` dan database aktif workspace yang diperiksa. Konfigurasi proyek juga memuat koneksi MySQL/MariaDB, PostgreSQL, dan SQL Server.
- `DatabaseSeeder` menjalankan `AdminSeeder`, `WorkerTypeSeeder`, `DistrictSeeder`, dan `DemoSeeder` (bukan `UserSeeder`).
- `AdminSeeder` membuat/memperbarui akun `admin@menukang.test` dengan password awal `password`; kredensial ini hanya untuk lokal/demo dan wajib diganti sebelum penggunaan publik.
- `DemoSeeder` memuat `database/data/demo.php`, membuat data pekerja demo, area, dan portofolio contoh, serta memakai password demo yang sama. Jangan gunakan akun/demo password tersebut pada deployment publik.
- `UserSeeder` tersedia untuk menghasilkan 100 user acak, tetapi tidak dipanggil oleh `DatabaseSeeder` saat ini.
- Factory tersedia untuk model domain utama. Factory adalah alat membuat data uji; bukan alur data production.
- Tabel `sessions`, `cache`, `jobs`, dan `failed_jobs` mendukung driver Laravel database yang dipilih di konfigurasi, bukan tabel bisnis marketplace.

## 10. Upload dan penyimpanan file

Upload bisnis menggunakan `Storage::disk('public')`, walaupun `FILESYSTEM_DISK` pada `.env.example` menunjuk ke `local`. Disk `public` menulis ke `storage/app/public` dan URL-nya dipetakan ke `/storage`.

| Kategori | Folder disk public | Ukuran maks. |
|---|---|---:|
| Foto profil | `photos/` | 2 MB |
| Portofolio | `portfolios/` | 5 MB |
| Foto order objek/lingkungan | `orders/{order_id}/` | 4 MB per foto |
| Bukti pembayaran | `payments/{order_id}/` | 4 MB |
| Foto perubahan | `change-requests/{order_id}/` | 4 MB |
| Foto progres | `progress/{order_id}/` | 4 MB |

Database menyimpan path file, bukan konten binernya. `photo_url()` membedakan gambar statis `public/images`, aset demo, dan file disk public. Untuk mengakses file upload lokal melalui web server, symbolic link Laravel harus tersedia (`php artisan storage:link`). Beberapa controller menghapus file baru jika insert database gagal; penggantian foto profil/portofolio menghapus foto sebelumnya setelah update sukses. Penyimpanan S3 dikonfigurasi sebagai opsi di `config/filesystems.php`, tetapi pemakaian disk bisnis yang ditemukan masih eksplisit ke `public`.

## 11. Environment dan konfigurasi runtime

`.env` adalah konfigurasi runtime lokal/secret dan tidak boleh dimasukkan ke Git atau disalin ke tiket/dokumentasi. `.env.example` memberi nilai awal. Konfigurasi dibaca melalui file `config/*.php`; sesudah konfigurasi di-cache, perubahan environment perlu diterapkan ulang dengan prosedur deployment/config clear yang sesuai.

Variabel utama di `.env.example`:

| Kelompok | Variabel contoh | Fungsi |
|---|---|---|
| Aplikasi | `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, locale | Nama, mode, enkripsi/cookie, debug, URL, bahasa |
| Database | `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Koneksi dan kredensial database |
| Session | `SESSION_DRIVER`, `SESSION_LIFETIME`, `SESSION_ENCRYPT`, `SESSION_DOMAIN` | Backend session dan kebijakan cookie |
| Storage | `FILESYSTEM_DISK`, `AWS_*` | Disk default dan opsi S3 |
| Cache/queue | `CACHE_STORE`, `QUEUE_CONNECTION`, Redis/database options | Penyimpanan cache dan antrean |
| Mail | `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_FROM_*` | Transport email |
| Logging | `LOG_CHANNEL`, `LOG_STACK`, `LOG_LEVEL` | Kanal dan tingkat log |
| Frontend | `VITE_APP_NAME` | Nilai environment yang boleh diekspos ke build browser |

`.env.example` saat ini memilih SQLite, session/cache/queue database, filesystem default local, dan mailer log. Aplikasi tidak mengirim email atau job queue pada alur bisnis yang ditemukan. Jangan menaruh credential/secret di variabel `VITE_*`, karena nilai Vite dapat masuk ke bundle browser.

## 12. API dan integrasi layanan

- **API Menukang:** belum ditemukan file `routes/api.php` atau route API pada tabel route saat ini. Aplikasi menggunakan form POST/PUT Blade dengan CSRF dan redirect. Pengaturan bootstrap JSON untuk `/api/*` bukan bukti bahwa endpoint API telah dibuat.
- **Payment gateway:** tidak ada integrasi yang ditemukan. `PaymentController` hanya merekam pembayaran manual, bukti, dan konfirmasi tukang.
- **Email:** konfigurasi mendukung mail transport Laravel, tetapi contoh menggunakan `MAIL_MAILER=log` dan belum ditemukan alur mail/notifikasi produk.
- **Peta:** Leaflet di browser memakai tile OpenStreetMap; aplikasi tidak mengakses API geocoding/routing eksternal yang terlihat di kode.
- **Cloud storage:** konfigurasi disk S3 tersedia, tetapi controller upload yang diperiksa menggunakan disk `public`.
- `config/services.php` berisi slot konfigurasi bawaan untuk sejumlah provider, tetapi tidak ditemukan pemanggilan integration client dari kode aplikasi.

## 13. Error handling, logging, dan keamanan operasional

- Error validasi Laravel kembali ke form dengan pesan error; form menampilkan pesan/flash sesuai komponennya.
- `bootstrap/app.php` mengatur kapan exception dirender sebagai JSON. Tidak ditemukan renderer/reporter exception aplikasi khusus; exception yang tidak ditangani diteruskan ke exception handler Laravel.
- Default channel logging pada konfigurasi adalah `stack`, biasanya mengarah ke `single` dan `storage/logs/laravel.log`; level mengikuti `LOG_LEVEL`. Ada konfigurasi opsional daily, Slack, Papertrail, stderr, dan lainnya.
- `ProgressLog` merupakan audit/timeline bisnis per order, bukan pengganti log teknis Laravel.
- Pertahanan yang terlihat: CSRF dari web middleware, session regeneration saat login, invalidasi session saat logout, password hash, validasi file/ID/range, mass-assignment protection, Policy/Gate, unique constraints, transaksi, row locking untuk beberapa aksi bersaing, dan lock model untuk agreement/pembayaran/perubahan yang sudah final.
- Pengaturan production yang harus diputuskan sesuai lingkungan: `APP_DEBUG=false`, TLS/HTTPS, cookie secure, nilai `APP_URL`, secret unik/kuat, izin file minimum, backup database dan uploads, retensi log, serta pemantauan. Jangan mengaktifkan debug atau memakai akun seeder default di server publik.

## 14. Pengujian dan alur pengembangan

Pest dikonfigurasi di `phpunit.xml`; test menggunakan SQLite in-memory, session/cache array, queue sync, serta mail array. Direktori test saat ini hanya memiliki `ExampleTest` untuk feature dan unit—belum ada cakupan otomatis yang membuktikan alur marketplace utama.

Perintah kerja yang tersedia:

```powershell
composer install
php artisan migrate --seed
npm install
npm run dev
php artisan test
```

Build aset untuk rilis:

```powershell
npm run build
```

Saat menambah perubahan, pola kode yang saat ini terlihat adalah: route web bernama -> controller -> Form Request untuk validasi/otorisasi bila sesuai -> Policy/Gate untuk akses resource -> model/relasi Eloquent -> transaksi untuk perubahan lintas record -> Blade/redirect. Ini menjelaskan pola yang sudah digunakan, bukan kewajiban arsitektur baru.

## 15. Deployment dan hal yang perlu dipastikan

Tidak ditemukan definisi deployment/container khusus dalam file proyek yang diperiksa. Deployment harus disesuaikan dengan host yang dipilih; jangan menganggap proyek sudah menyiapkan pipeline atau layanan cloud tertentu.

Checklist minimum sebelum deployment:

1. Siapkan PHP sesuai manifest, Composer, Node/npm untuk build, web server, dan database yang dipilih.
2. Set environment produksi secara rahasia; gunakan `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` HTTPS, `APP_KEY` yang aman dan persisten, serta kredensial database khusus.
3. Jalankan `composer install --no-dev --optimize-autoloader` dan `npm ci`/build sesuai proses release; jangan menjalankan server Vite development di production.
4. Jalankan migration secara terkendali (`php artisan migrate --force`) setelah backup dan konfirmasi rilis.
5. Buat symbolic link `storage:link`, siapkan permission untuk `storage/` dan `bootstrap/cache/`, serta atur backup untuk database dan file uploads.
6. Pastikan session/cache menggunakan penyimpanan yang sesuai kebutuhan jumlah instance. Bila queue mulai dipakai, jalankan worker dan siapkan pemantauan/retry.
7. Aktifkan optimasi Laravel yang sesuai prosedur rilis dan verifikasi health endpoint `/up`, login, upload, peta, dan alur order setelah deploy.
8. Ganti/nonaktifkan akun seed demo dan jangan pernah mempublikasikan `.env`, file log, dump database, atau bukti upload.

## 16. Batas implementasi yang perlu diputuskan sebelum ekspansi

Daftar ini adalah fakta/batas yang terlihat di kode; tidak menetapkan pilihan desain:

- Belum ada route API dan versioning API.
- Belum ada alur UI/controller untuk menulis data survei dan technical notes meskipun model/schema tersedia.
- Status enum mendukung penolakan/pembatalan, tetapi route web untuk aksi tersebut tidak ditemukan.
- Belum ada integrasi payment gateway, notifikasi email, atau alur reset password/verifikasi email.
- Tes fitur utama dan konfigurasi deployment otomatis belum ditemukan.
- Disk upload production, provider map tile/geocoding, kebijakan retensi file, dan strategi skala multi-instance belum ditetapkan oleh kode yang diperiksa.

Tentukan kebutuhan dan trade-off untuk setiap hal tersebut terlebih dahulu sebelum mengubah arsitektur atau menambahkan layanan baru.
