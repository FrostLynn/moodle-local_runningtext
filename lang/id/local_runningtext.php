<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Indonesian language strings for local_runningtext.
 *
 * @package    local_runningtext
 * @copyright  2026 FrostLynn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Running Text Banner';
$string['bannerlabel'] = 'Pengumuman situs';
$string['dismiss'] = 'Tutup pengumuman';
$string['privacy:metadata'] = 'Plugin Running Text Banner tidak menyimpan data pribadi pengguna.';

$string['setting_enabled'] = 'Aktifkan banner';
$string['setting_enabled_desc'] = 'Tampilkan banner teks berjalan di bagian paling atas halaman Moodle.';

$string['setting_text'] = 'Teks berjalan';
$string['setting_text_desc'] = 'Masukkan teks pengumuman yang akan ditampilkan. Jika terdiri dari beberapa baris, setiap baris akan digabungkan menggunakan pemisah di bawah. Karakter HTML di-escape demi keamanan.';

$string['setting_separator'] = 'Pemisah baris';
$string['setting_separator_desc'] = 'Karakter atau simbol pemisah antar baris saat memasukkan lebih dari satu baris teks (default: •).';

$string['setting_linkurl'] = 'URL tautan (opsional)';
$string['setting_linkurl_desc'] = 'URL opsional yang dibuka saat pengguna mengklik teks banner. Mendukung http://, https://, atau path relatif yang diawali / (mis. /course/view.php?id=2).';

$string['setting_bgcolor'] = 'Warna latar belakang';
$string['setting_bgcolor_desc'] = 'Warna background banner dalam format hex (default: #c8102e).';

$string['setting_textcolor'] = 'Warna teks';
$string['setting_textcolor_desc'] = 'Warna teks banner dalam format hex (default: #ffffff).';

$string['setting_speed'] = 'Durasi scroll (detik)';
$string['setting_speed_desc'] = 'Durasi animasi untuk satu putaran penuh dalam detik (minimal 5, maksimal 120, default 25). Angka lebih kecil membuat teks berjalan lebih cepat.';

$string['setting_pauseonhover'] = 'Jeda saat kursor di atas banner';
$string['setting_pauseonhover_desc'] = 'Hentikan sementara animasi saat kursor diarahkan ke banner atau elemen di dalamnya mendapat fokus.';

$string['setting_displayscope'] = 'Cakupan tampilan halaman';
$string['setting_displayscope_desc'] = 'Pilih di halaman mana banner teks berjalan akan ditampilkan.';
$string['setting_displayscope_all'] = 'Semua halaman (halaman login & setelah login)';
$string['setting_displayscope_login'] = 'Halaman login saja';
$string['setting_displayscope_authenticated'] = 'Setelah login saja (bukan halaman login)';

$string['setting_dismissible'] = 'Izinkan pengguna menutup banner';
$string['setting_dismissible_desc'] = 'Tampilkan tombol tutup agar pengguna dapat menyembunyikan pengumuman untuk sesi browser saat ini.';
