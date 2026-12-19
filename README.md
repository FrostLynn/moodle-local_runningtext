# Running Text Banner (`local_runningtext`)

Plugin lokal Moodle untuk menampilkan **banner teks berjalan (marquee)** yang ramping, responsif, dan aman di bagian paling atas halaman web — tanpa library eksternal.

Kompatibel dengan **Moodle 4.4+ dan Moodle 5.x** (teruji kompatibilitas hook API pada Moodle 5.3.1), mendukung tema `theme_boost`, `theme_alpha5`, dan tema standar Moodle lainnya.

## Fitur

- **Pure CSS Infinite Marquee**: Animasi scroll halus terus-menerus menggunakan CSS murni (tanpa dependensi JavaScript/library pihak ketiga).
- **Hook API Modern Moodle 4.4+/5.x**: Menggunakan hook `\core\hook\output\before_standard_top_of_body_html_generation` (`db/hooks.php`) dengan fallback `lib.php` untuk kompatibilitas.
- **Multi-baris otomatis**: Beberapa baris teks di pengaturan digabungkan otomatis memakai pemisah kustom (default `•`).
- **Tautan opsional**: Teks banner dapat diarahkan ke URL `http://`, `https://`, atau path relatif `/...`.
- **Aman dari XSS & CSS Injection**: Semua output teks di-escape, URL divalidasi ketat, dan warna divalidasi dalam format hex sebelum masuk ke CSS variable inline.
- **Ramah Aksesibilitas**: Menghormati `prefers-reduced-motion: reduce`, mendukung RTL, fokus keyboard, dan label ARIA.
- **Fixed / Sticky di Atas Viewport**: Banner tetap terlihat di bagian paling atas layar saat halaman di-scroll (`position: fixed`), dengan offset otomatis via CSS custom property (`--local-runningtext-height` / `--local-runningtext-offset`) dan class `local-runningtext-active` pada `html`/`body` sehingga tidak menutupi navbar (`theme_boost` `.navbar.fixed-top`, `theme_alpha5` `.ahm-topbar` / `.rui-topbar-wrapper` / `.rui-mobile-topbar`) maupun konten halaman login & mobile. Saat banner ditutup (dismiss), offset otomatis kembali ke `0`.
- **Cakupan Halaman Fleksibel**: Admin dapat memilih tampilan banner untuk **Semua halaman**, **Halaman login saja**, atau **Setelah login saja** — serta otomatis tidak muncul pada halaman `embedded`, `popup`, `print`, `redirect`, `maintenance`, `frametop`, `secure`, maupun request AJAX/CLI/WS.
- **Tombol Tutup Opsional**: Pengguna dapat menutup pengumuman per sesi browser (`sessionStorage`) tanpa merusak tampilan jika diaktifkan oleh admin.
- **Dukungan Bahasa**: Tersedia dalam Bahasa Inggris (`en`) dan Bahasa Indonesia (`id`).

## Instalasi

### Opsi 1: Upload ZIP melalui Moodle UI

1. Unduh atau buat arsip `.zip` dari repositori ini dengan nama folder root `runningtext/` (di dalam ZIP terdapat `runningtext/version.php`, `runningtext/settings.php`, dst.).
   ```bash
   git archive --format=zip --prefix=runningtext/ -o local_runningtext.zip main
   ```
2. Masuk ke Moodle sebagai Administrator.
3. Buka **Site administration → Plugins → Install plugins**.
4. Unggah file `local_runningtext.zip`, lalu ikuti proses instalasi dan upgrade database Moodle.

### Opsi 2: Git Clone langsung ke folder Moodle

Untuk struktur Moodle 5.x (yang memiliki direktori `public/`):

```bash
git clone https://github.com/FrostLynn/moodle-local_runningtext.git public/local/runningtext
```

*(Untuk Moodle 4.4–4.5 tanpa direktori `public/`, clone ke `local/runningtext`.)*

Setelah itu:
1. Buka **Site administration → Notifications** di browser (atau jalankan `php admin/cli/upgrade.php`) untuk mendaftarkan plugin.
2. Bersihkan cache Moodle melalui **Site administration → Development → Purge all caches** (atau `php admin/cli/purge_caches.php`).

> **Catatan Penting (PHP-FPM / OPcache):**
> Jika server PHP-FPM kamu menggunakan `opcache.validate_timestamps=0` (umum pada environment Docker/produksi), **restart container/service `app` dan `cron`** (mis. `docker compose restart app cron`) setelah memasang atau memperbarui plugin agar file PHP baru dan registrasi `db/hooks.php` terbaca oleh OPcache.

## Pengaturan Admin

Buka **Site administration → Plugins → Local plugins → Running Text Banner**:

| Setting | Default | Keterangan |
|---|---|---|
| `enabled` | `0` (Nonaktif) | Mengaktifkan atau menonaktifkan banner di seluruh situs. |
| `text` | *(kosong)* | Isi pengumuman. Multi-baris otomatis digabung dengan `separator`. Banner tidak tampil jika kosong. |
| `separator` | `•` | Karakter pemisah antar baris saat teks memiliki lebih dari satu baris. |
| `linkurl` | *(kosong)* | URL opsional (`http://`, `https://`, atau path relatif `/...`). |
| `bgcolor` | `#c8102e` | Warna latar belakang banner (colour picker / hex). |
| `textcolor` | `#ffffff` | Warna teks banner (colour picker / hex). |
| `speed` | `25` | Durasi satu putaran animasi scroll dalam detik (`5`–`120`). |
| `pauseonhover` | `1` (Aktif) | Menjeda animasi saat kursor berada di atas banner atau saat fokus keyboard aktif. |
| `displayscope` | `all` | Cakupan tampilan halaman: `all` (semua halaman: login & setelah login), `login` (halaman login saja), atau `authenticated` (setelah login saja, bukan halaman login). |
| `dismissible` | `0` (Nonaktif) | Menampilkan tombol tutup (`×`) yang menyimpan status tutup per sesi browser di `sessionStorage`. |

## Lisensi

Plugin ini dirilis di bawah lisensi **GNU General Public License v3.0 atau yang lebih baru** — lihat file [LICENSE](LICENSE).
