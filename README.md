# Mincity Cloud

Aplikasi web **Mincity Cloud** (`mincity.my.id`) untuk penjualan/pengelolaan layanan hosting RDM Kemenag dan produk digital madrasah. Dibangun dengan **Laravel** (MVC), menggunakan **SQLite** untuk pengembangan, **Midtrans Snap** untuk pembayaran, **Telegram Bot** untuk notifikasi admin, dan **WhatsApp Cloud API** untuk pengingat masa aktif RDM.

## Fitur Utama

- Landing page publik + katalog paket hosting RDM (RA/MI/MTs/MA) dan produk digital.
- Portal publik madrasah aktif (dikelompokkan per jenjang).
- Registrasi/masuk client area berbasis sesi (nama, email, nomor WhatsApp wajib).
- Checkout pesanan dengan integrasi Midtrans Snap (popup pembayaran).
- Webhook Midtrans untuk update status pembayaran otomatis.
- Invoice web + unduh PDF.
- Admin panel (login dari `.env`, bukan hardcoded JS) untuk kelola order, status, invoice, keuangan, dan pengaturan.
- Notifikasi Telegram untuk order baru, update status Midtrans, dan perubahan status manual admin.
- Pengingat WhatsApp otomatis 2 pekan sebelum masa aktif layanan RDM berakhir.
- Tampilan responsif (mobile/desktop).

## Teknologi

- PHP 8.2+ / Laravel 12
- SQLite (default development)
- Tailwind CSS (CDN) + SB Admin 2 untuk layout admin
- Midtrans Snap API
- Telegram Bot API
- WhatsApp Cloud API (Meta Graph API)
- DomPDF (`barryvdh/laravel-dompdf`)

## Struktur Peran

### 1. Calon Client / Madrasah
- Melihat landing page, paket, produk, dan portal madrasah aktif.
- Mendaftar/masuk client area.
- Membuat pesanan.

### 2. Client
- Melihat riwayat transaksi/invoice.
- Melanjutkan pembayaran pending.
- Mengakses URL layanan saat status aktif.

### 3. Admin
- Login admin.
- Mengelola order manual, status, data invoice, URL layanan, masa aktif.
- Mengelola keuangan (pemasukan/pengeluaran).
- Mengelola pengaturan (logo perusahaan).

## Workflow Aplikasi Lengkap

### A. Registrasi / Masuk Client

1. Pengunjung klik **Client Area / Pesan**.
2. Modal registrasi/masuk tampil.
3. Client wajib mengisi:
   - Nama instansi/pribadi
   - Email aktif
   - **Nomor WhatsApp** (wajib)
4. Sistem menyimpan identitas client ke session (`client.name`, `client.email`, `client.whatsapp`).
5. Nomor WhatsApp dinormalisasi ke format internasional Indonesia (`08xxx` / `8xxx` → `62xxx`) saat diproses.

### B. Pemesanan Layanan (Client)

1. Client memilih paket RDM atau produk digital.
2. Sistem membuka form checkout dengan data client (nama/email/WhatsApp).
3. Jika paket RDM, client wajib mengisi:
   - Subdomain RDM (`*.mincity.my.id`)
   - NSM
   - NPSN
   - Token RDM Kemenag
4. Client submit order ke endpoint `POST /orders`.
5. Server memvalidasi:
   - item harus ada di katalog server-side (`config/mincity.php`)
   - email valid
   - nomor WhatsApp wajib dan format valid
   - field RDM wajib untuk paket RDM
6. Server membuat record `orders` dengan:
   - `invoice_id` unik (`INV-xxxxxx`)
   - status awal `pending`
   - harga dari katalog server-side (bukan dari input client)
   - `customer_whatsapp` ternormalisasi
7. Jika Midtrans aktif, server membuat transaksi Snap.
8. Respons ke frontend berisi `snap_token`/`payment_url`.
9. Frontend membuka popup Midtrans Snap (atau fallback link/WhatsApp bila perlu).
10. Notifikasi Telegram “Order Baru Masuk” dikirim (setelah response).

### C. Pembayaran Midtrans

1. Client menyelesaikan pembayaran di Midtrans.
2. Midtrans mengirim webhook ke `POST /midtrans/notification`.
3. Server memverifikasi signature SHA512 Midtrans.
4. Server memvalidasi order dan nominal (`gross_amount` harus sama dengan harga order).
5. Status order diperbarui berdasarkan `transaction_status`:
   - `capture/settlement` (valid) → `processing`
   - `pending` → `pending`
   - `deny/cancel/expire/failure` → `cancelled`
6. Server menyimpan `payment_method` dan `payment_id` (transaction id).
7. Untuk order RDM yang masuk status `processing/active` dan belum punya `expires_at`, sistem otomatis set `expires_at = +1 tahun`.
8. Jika status berubah, Telegram mengirim notifikasi “Update Pembayaran Midtrans”.

Catatan: webhook dengan signature tidak valid dibalas `200` dengan pesan diabaikan (agar verifikasi URL Midtrans tidak gagal), tanpa mengubah data order.

### D. Area Client

1. Client membuka `/client`.
2. Sistem menampilkan daftar order milik email client tersebut.
3. Client dapat:
   - melihat status (Pending/Processing/Active/Suspended/Cancelled)
   - membuka link pembayaran (jika pending)
   - membuka invoice
   - mengakses URL layanan (jika active dan URL layanan tersedia)

### E. Invoice

1. Invoice dapat dibuka via `/orders/{invoice}/invoice`.
2. Akses dibatasi: pemilik order (email session) atau admin.
3. Admin/client dapat unduh PDF via `/orders/{invoice}/download`.
4. Nama file PDF:
   - `{NSM}_invoice_{invoice_id}.pdf` (jika ada NSM)
   - `NONNSM_invoice_{invoice_id}.pdf` (jika tanpa NSM)
5. Invoice menampilkan watermark status:
   - `LUNAS` untuk active
   - `SUSPENDED` untuk suspended
   - `DIBATALKAN` untuk cancelled

### F. Workflow Admin

#### Login Admin
1. Admin membuka `/4dm1n`.
2. Kredensial diverifikasi dari `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`, `ADMIN_NAME`).
3. Session admin dibuat (`is_admin`, `admin_name`).

#### Kelola Order
Admin dapat:
- melihat daftar order
- menambah order manual
- mengubah tanggal invoice / metode / ID pembayaran
- mengubah status order (`pending/processing/active/suspended/cancelled`)
- mengisi URL layanan (wajib saat status active)
- edit detail invoice/order lengkap
- menghapus order

Saat status diubah manual oleh admin, sistem mengirim notifikasi Telegram.

#### Data Wajib Order RDM
Untuk paket RDM, data berikut wajib:
- subdomain
- NSM
- NPSN
- token RDM
- nomor WhatsApp

#### Masa Aktif RDM
- Field `expires_at` tersedia di admin.
- Jika order RDM aktif/processing dan `expires_at` kosong, sistem mengisi otomatis 1 tahun.
- Admin bisa mengubah `expires_at` secara manual.

#### Keuangan
- Admin dapat mencatat pemasukan/pengeluaran.
- Dashboard menampilkan ringkasan keuangan.

#### Pengaturan
- Admin dapat upload logo perusahaan.
- Logo dipakai di website/invoice sesuai pengaturan.

### G. Notifikasi Telegram

Telegram dikirim untuk event:
1. Order baru masuk.
2. Status pembayaran Midtrans berubah.
3. Admin mengubah status order manual.

Konfigurasi:
```env
TELEGRAM_BOT_TOKEN=
TELEGRAM_CHAT_ID=
```

Jika token/chat id kosong, pengiriman Telegram dilewati (aman).

### H. Pengingat WhatsApp Masa Aktif RDM

Tujuan: mengirim pengingat **2 pekan sebelum masa aktif layanan RDM berakhir** ke nomor WhatsApp client.

Alur:
1. Order RDM aktif/processing memiliki `expires_at`.
2. Scheduler menjalankan command harian:
   ```bash
   php artisan rdm:expiry-reminders
   ```
3. Command mencari order RDM dengan:
   - `status` active/processing
   - `expires_at` = H+14
   - `wa_reminder_sent_at` masih kosong
   - `customer_whatsapp` ada
4. Sistem mengirim pesan WhatsApp via WhatsApp Cloud API.
5. Jika berhasil, `wa_reminder_sent_at` diisi (mencegah kirim ulang).
6. Jika gagal/kredensial kosong, dicatat ke log; sistem juga dapat memberi notifikasi Telegram kegagalan.

Scheduler default (lihat `routes/console.php`):
- `rdm:expiry-reminders` setiap hari pukul **08:00 Asia/Makassar**.

Konfigurasi WhatsApp Cloud API:
```env
WHATSAPP_ACCESS_TOKEN=
WHATSAPP_PHONE_NUMBER_ID=
WHATSAPP_API_VERSION=v21.0
```

> Catatan: tanpa kredensial WhatsApp Cloud API yang valid, reminder tidak bisa dikirim ke WhatsApp.

## Konfigurasi `.env`

Contoh variabel penting:

```env
APP_NAME="Mincity Cloud"
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite

# Admin
ADMIN_NAME=Administrator
ADMIN_EMAIL=admin@mincity.my.id
ADMIN_PASSWORD=admin123

# Midtrans
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false

# Telegram
TELEGRAM_BOT_TOKEN=
TELEGRAM_CHAT_ID=

# WhatsApp Cloud API (pengingat RDM)
WHATSAPP_ACCESS_TOKEN=
WHATSAPP_PHONE_NUMBER_ID=
WHATSAPP_API_VERSION=v21.0
```

## Instalasi / Menjalankan Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Akses:
- Website: `http://127.0.0.1:8000`
- Admin: `http://127.0.0.1:8000/4dm1n`

## Setup Midtrans (Sandbox)

1. Isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY` (sandbox).
2. Set `MIDTRANS_IS_PRODUCTION=false`.
3. Jalankan aplikasi secara publik (mis. ngrok) saat testing webhook.
4. Set Notification URL di Midtrans Dashboard:
   ```text
   https://<domain-publik>/midtrans/notification
   ```
5. Endpoint webhook ini CSRF-exempt dan memverifikasi signature.

## Setup Telegram

1. Buat bot via BotFather, ambil token.
2. Ambil chat ID tujuan.
3. Isi `TELEGRAM_BOT_TOKEN` dan `TELEGRAM_CHAT_ID` di `.env`.

## Setup Pengingat WhatsApp (RDM)

1. Siapkan WhatsApp Cloud API (Meta) dan dapatkan:
   - Access Token
   - Phone Number ID
2. Isi variabel `WHATSAPP_*` di `.env`.
3. Pastikan cron server menjalankan scheduler Laravel:
   ```bash
   * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
   ```
4. Uji manual:
   ```bash
   php artisan rdm:expiry-reminders
   ```

## Route Penting

- `GET /` — landing page
- `POST /client/login` — registrasi/masuk client
- `POST /client/logout` — logout client
- `GET /client` — dashboard client
- `POST /orders` — buat order + inisiasi pembayaran
- `POST /midtrans/notification` — webhook Midtrans
- `GET /midtrans/finish` — redirect setelah pembayaran
- `GET /orders/{invoice}/invoice` — invoice
- `GET /orders/{invoice}/download` — download PDF invoice
- `GET /4dm1n` — login admin
- `GET /4dm1n/orders` — manajemen order
- `GET /4dm1n/finance` — keuangan
- `GET /4dm1n/settings` — pengaturan

## Testing

Jalankan test:

```bash
php artisan test --compact
```

Test yang tersedia mencakup:
- contoh test bawaan Laravel
- integrasi Midtrans (create snap, webhook valid, signature invalid)
- validasi WhatsApp saat registrasi
- penyimpanan nomor WhatsApp order
- pengingat WhatsApp RDM H-14

## Catatan Keamanan / Operasional

- Jangan commit `.env` (berisi secret Midtrans/Telegram/WhatsApp/admin).
- Harga/order diverifikasi dari katalog server-side.
- Webhook Midtrans diverifikasi dengan signature SHA512.
- Nomor WhatsApp wajib saat registrasi/pemesanan untuk kebutuhan notifikasi/pengingat layanan.
- Untuk production, jalankan queue worker/scheduler sesuai kebutuhan deployment.
