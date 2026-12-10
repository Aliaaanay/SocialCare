# SocialCare — Enterprise Multi-Role Donation & Social Assistance Management Platform

**SocialCare** adalah platform digital terintegrasi berbasis **Multi-Tenant SaaS** untuk mengelola donasi uang & barang, kampanye penggalangan dana sosial, pendataan penerima manfaat (mustahik), survei lapangan & asesmen kelayakan, penyaluran bantuan (BAST), pembukuan keuangan yayasan, audit trail, layanan pengaduan publik, serta portal transparansi real-time.

---

## Teknologi Utama (Tech Stack)

| Layer | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (`^13.0`), PHP `^8.3` |
| **Authentication & RBAC** | Laravel Sanctum (Bearer Token & SPA/Web Session) + Spatie Laravel Permission |
| **Frontend & Reactivity** | Livewire `^4.4`, Blade Components, Alpine.js, Tailwind CSS `^4.0`, Vite `^7.0` |
| **Data Visualization & Icons** | Chart.js `^4.6`, Lucide Icons `^1.71` |
| **Real-Time WebSocket** | Laravel Echo `^2.6` + Pusher JS `^8.6` (Laravel Reverb Compatible) |
| **HTTP Client & API Layer** | Axios `^1.11` dengan Modular Service Layer (`resources/js/services/`) |
| **Database & Cache** | MySQL 8.0+ / MariaDB (Production), SQLite `:memory:` (Automated Testing), Redis / Database Queue |
| **Payment Gateway** | Midtrans Snap API (`MidtransPaymentDriver`) & Built-in Sandbox Simulator |
| **PWA** | Web App Manifest (`public/manifest.json`) & Service Worker (`public/sw.js`) |
| **Deployment Ready** | Docker (`Dockerfile`, `docker-compose.yml`) & VPS Ubuntu (`deploy/` Nginx + Supervisor + Cron) |

---

## Arsitektur 10 Peran (Role-Based Access Control & Separation of Duties)

Platform menerapkan **Separation of Duties (SoD)** dan **Multi-Tenant Isolation** untuk 10 peran resmi:

1. **Super Admin Platform** — Tata kelola yayasan/organisasi SaaS, verifikasi legalitas lembaga, manajemen pengguna & role master, monitoring global, dan audit trail lintas tenant.
2. **Admin Organisasi** — Pengelolaan operasional internal yayasan: staf, program donasi, pengajuan bansos, persetujuan akhir bantuan, inventaris, laporan organisasi, dan pengaturan lembaga.
3. **Finance / Bendahara** — Pengelolaan buku kas, arus kas masuk/keluar, pengajuan & persetujuan pengeluaran dengan pola **Maker-Checker**, alokasi dana, serta rekonsiliasi keuangan.
4. **Verifikator Donasi** — Pemeriksaan dan validasi bukti transfer bank manual serta inspeksi fisik penerimaan donasi barang masuk. *(Transaksi gateway realtime QRIS/VA/E-Wallet diverifikasi otomatis oleh webhook).*
5. **Manajer Program** — Perencanaan program sosial, kampanye penggalangan dana, target donasi, periode kampanye, serta monitoring capaian & dampak program.
6. **Petugas Sosial** — Penugasan survei lapangan (mobile-friendly), jadwal kunjungan rumah, pendataan calon penerima (mustahik), asesmen kelayakan, dan rekomendasi bantuan.
7. **Auditor Independen** — Akses **strictly read-only** ke seluruh modul transaksi donasi, pengeluaran, distribusi, inventaris, program, pengaduan, dan audit trail tanpa tombol mutasi data.
8. **Relawan Lapangan** — Akses terbatas hanya ke tugas penyaluran bantuan yang ditugaskan kepadanya, unggah foto dokumentasi lapangan, laporan kendala, dan form BAST digital.
9. **Donatur Publik** — Eksplorasi program, checkout donasi uang (Midtrans QRIS/VA/E-Wallet atau Transfer Manual) & donasi barang, opsi anonim, riwayat donasi pribadi, dan unduh kwitansi.
10. **Penerima Bantuan / Mustahik** — Pengajuan permohonan bantuan sosial secara mandiri, unggah dokumen persyaratan, pelacakan status pengajuan, jadwal survei, jadwal penyaluran, dan konfirmasi penerimaan (BAST).

---

## Fitur & Kapabilitas Utama

### 1. Real-Time WebSocket & Notifications
Terintegrasi melalui `routes/channels.php`, `app/Events/`, dan `resources/js/realtimeManager.js`:
- **Private User Channel** (`user.{id}`, `App.Models.User.{id}`): Notifikasi status donasi & perubahan status pengajuan bantuan.
- **Private Organization Channel** (`organization.{orgId}`): Pembaruan live untuk donasi baru, verifikasi donasi, pengajuan bansos baru, persetujuan pengeluaran Maker-Checker, dan penyelesaian distribusi.
- **Private Distribution Channel** (`distribution.{distId}`): Sinkronisasi progres penyaluran khusus relawan tertugas dan staf organisasi terkait.
- **Global Platform Channel** (`platform`, `admin.global`): Notifikasi pendaftaran yayasan baru dan eskalasi pengaduan untuk Super Admin Platform.

### 2. Integrasi Payment Gateway & Keamanan Finansial
- Mendukung **Midtrans Snap** (QRIS, GoPay, ShopeePay, BCA/BNI/BRI/Mandiri Virtual Account) dan **Transfer Bank Manual** dengan kode unik 3 digit.
- Validasi panjang payload otomatis sesuai spesifikasi Midtrans Snap API (batas `item_details[].name` <= 50 karakter dan sinkronisasi tepat `gross_amount`).
- Idempotent webhook handler (`/api/v1/payments/webhook`) dengan verifikasi tanda tangan SHA-512, pembukuan otomatis ke `FundTransaction`, dan penjadwalan kedaluwarsa (`payments:check-expired`).

### 3. Modular REST API (`/api/v1/`) & Dokumentasi
- Tersedia endpoint REST API terstandarisasi untuk autentikasi Sanctum, multi-tenant organizations, program, donasi uang/barang, penerima bantuan, survei, penyaluran, keuangan, laporan CSV, pengaduan, audit log, dan transparansi publik.
- Dilengkapi referensi API, spesifikasi **OpenAPI** (`docs/api/openapi.json`), halaman `/docs/api`, dan **Postman Collection & Environment** di `docs/postman/`.

---

## Struktur Direktori Utama

```text
SocialCare/
├── app/
│   ├── Console/Commands/       # Artisan scheduler commands (payments:check-expired)
│   ├── Contracts/              # PaymentGatewayInterface & service contracts
│   ├── Enums/                  # RoleEnum (10 peran) & PermissionEnum (44 izin)
│   ├── Events/                 # Broadcast events (DonationSettled, AidDistributed, dll.)
│   ├── Exceptions/             # BusinessException & custom handlers
│   ├── Http/Controllers/       # Web, Public, API V1, dan Documentation controllers
│   ├── Livewire/               # 19 komponen Livewire interaktif lintas peran
│   ├── Models/                 # 26 model Eloquent (Multi-tenant, Ledger, Bansos, Audit)
│   ├── Notifications/          # Database & Email async notifications
│   ├── Scopes/ & Traits/       # OrganizationScope, BelongsToOrganization, ApiResponseTrait
│   └── Services/               # Domain business services & Payment drivers
├── config/                     # Konfigurasi Laravel, Sanctum, Spatie Permission, Payment
├── database/
│   ├── factories/              # Model factories untuk testing
│   ├── migrations/             # 22 file migrasi skema database lengkap
│   └── seeders/                # RolePermissionSeeder, DatabaseSeeder, DemoDataSeeder
├── deploy/                     # Konfigurasi produksi VPS (Nginx, Supervisor, Cron, deploy.sh)
├── docker/                     # Konfigurasi container Nginx & PHP-FPM OPcache
├── docs/                       # Panduan deployment, API Reference, OpenAPI, Postman Collection
├── lang/                       # File lokalisasi bahasa
├── public/                     # Entrypoint publik, PWA manifest.json, sw.js, icons
├── resources/
│   ├── css/                    # Tailwind CSS v4 design tokens & styles
│   ├── js/                     # Echo WebSocket, realtimeManager, & modular services/ API client
│   └── views/                  # 112 Blade views (10 role dashboards, components, portal publik)
├── routes/                     # web.php, api.php, channels.php, console.php
├── tests/                      # 64 file Feature & Unit tests (SQLite :memory:)
├── Dockerfile                  # Production PHP 8.4-FPM Alpine image
├── docker-compose.yml          # Multi-container stack (App, Nginx, MySQL 8, Redis 7, Queue, Scheduler)
└── vite.config.js              # Konfigurasi bundling Vite 7 & Tailwind CSS 4
```

---

## Panduan Instalasi Lokal

### Prasyarat
- PHP >= 8.3 (ekstensi `pdo_mysql`, `mbstring`, `bcmath`, `xml`, `curl`, `zip`, `gd`, `intl`)
- Composer >= 2.7
- Node.js >= 20 LTS & npm
- MySQL 8.0+ / MariaDB 10.11+

### Langkah Instalasi

```bash
# 1. Salin konfigurasi environment
cp .env.example .env

# 2. Instal dependensi PHP dan JavaScript
composer install
npm install

# 3. Generate application key & storage symlink
php artisan key:generate
php artisan storage:link

# 4. Atur koneksi database di file .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD), lalu jalankan migrasi & seeder
php artisan migrate
php artisan db:seed

# 5. Build aset frontend
npm run build

# 6. Jalankan server pengembangan (atau gunakan `composer run dev`)
php artisan serve
```

---

## Akun Demo Pengujian (Hasil `DemoDataSeeder`)

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Super Admin Platform** | `superadmin@socialcare.org` | `Admin123!@#` |
| **Admin Organisasi** | `admin.peduli@socialcare.org` | `Password123!@#` |
| **Finance / Bendahara** | `finance.dewi@socialcare.org` | `Password123!@#` |
| **Verifikator Donasi** | `verifikator.eko@socialcare.org` | `Password123!@#` |
| **Manajer Program** | `manajer.hendro@socialcare.org` | `Password123!@#` |
| **Petugas Sosial** | `petugas.budi@socialcare.org` | `Password123!@#` |
| **Auditor Independen** | `auditor.syam@socialcare.org` | `Password123!@#` |
| **Relawan Lapangan** | `relawan.fajar@socialcare.org` | `Password123!@#` |
| **Donatur Publik** | `donatur.ahmad@gmail.com` | `Password123!@#` |
| **Penerima Bantuan (Mustahik)** | `mustahik.joko@gmail.com` | `Password123!@#` |

---

## Pengujian Otomatis (Automated Testing)

Proyek dilengkapi suite PHPUnit Feature & Unit tests menggunakan SQLite `:memory:` (terkonfigurasi di `phpunit.xml`):

```bash
# Jalankan seluruh test suite
php artisan test

# Atau jalankan modul spesifik
php artisan test tests/Feature/PaymentGatewayIntegrationTest.php
php artisan test tests/Feature/TenRoleOperationalModulesTest.php
php artisan test tests/Feature/MasterFrontendStagesIntegrationTest.php
```

---

## Deployment Produksi

Tersedia dua opsi deployment siap pakai di dalam repositori:
1. **VPS Ubuntu/Debian (Nginx + Supervisor + Laravel Reverb):** Lihat panduan lengkap di [docs/DEPLOYMENT_GUIDE.md](docs/DEPLOYMENT_GUIDE.md) serta konfigurasi di folder `deploy/`.
2. **Docker Compose Stack:** Jalankan `docker compose up -d --build` menggunakan `Dockerfile` dan `docker-compose.yml`.

---

## Lisensi

Proyek ini dirilis di bawah lisensi [MIT License](https://opensource.org/licenses/MIT).
