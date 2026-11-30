# 00 — Indeks Dokumen

Paket ini berisi semua yang dibutuhkan agen untuk membangun **TPS Kedai Rasa Kita** tanpa harus membaca laporan kelompok dari awal. Isinya diambil dari laporan "Pengembangan Sistem Informasi Manajemen Terintegrasi Kedai Rasa Kita" (Kelompok 7) dan desain Figma.

## Urutan baca

| Urutan | File | Kapan dibaca | Isi singkat |
|---|---|---|---|
| 1 | `../AGENTS.md` | Selalu, pertama | Aturan kerja agen, stack, definisi selesai |
| 2 | `01-brief-proyek.md` | Sebelum mulai | Konteks kedai, tujuan, 5 peran, ruang lingkup Tahap 1 vs Tahap 2 |
| 3 | `02-aturan-bisnis.md` | Sebelum menulis logika | Aturan stok, status, penomoran, pembatalan, hak akses |
| 4 | `03-database.md` | Langkah migrasi dan seeder | 15 tabel, kolom, enum, relasi, indeks, data seeder |
| 5 | `04-fitur-dan-halaman.md` | Langkah rute/controller/view | Daftar rute, halaman, perilaku, pesan galat |
| 6 | `05-arsitektur-dan-konvensi.md` | Sebelum membuat file | Struktur folder, penamaan, pola service, middleware |
| 7 | `10-desain-antarmuka.md` | Langkah tampilan | Warna, huruf, komponen, peta layar ke tangkapan layar |
| 8 | `06-kasus-uji.md` | Setiap selesai fitur | Langkah uji dan angka yang harus muncul |
| 9 | `07-rencana-implementasi.md` | Untuk menentukan langkah berikutnya | Urutan kerja + prompt siap pakai |
| 10 | `09-glosarium-dan-keputusan.md` | Saat ragu istilah/keputusan | Istilah, keputusan teknis, tempat mencatat asumsi baru |
| 11 | `11-tahap-2.md` | Saat mengerjakan Tahap 2 | Spesifikasi data master, pembelian, nota/order slip/resep, dashboard LM1–LM5, dan uji Tahap 2 |

## Folder `sumber/`

| Folder | Isi |
|---|---|
| `sumber/laporan/` | Laporan kelompok (PDF dan DOCX) serta versi Markdown (`laporan-kelompok-7.md`) agar mudah dibaca agen |
| `sumber/desain/` | Tangkapan layar desain Figma (FG-1 s.d. FG-4 dan layar pendukung) |
| `sumber/diagram/` | Flowchart P1 dan P2, DFD level 0 dan 1, ERD |

Link Figma: https://www.figma.com/design/60Uv54a0QXPj69fsU9PEiN/Untitled?node-id=0-1&t=hxOrr9bv9tdW0GDW-1

## Rujukan cepat ke laporan

| Topik | Bagian laporan |
|---|---|
| Kebutuhan fungsional KF01–KF27 | Bagian B, Tabel 12 |
| Kebutuhan nonfungsional KNF01–KNF08 | Bagian B, Tabel 13 |
| Hak akses per peran | Bagian D, Tabel 25 |
| Elemen layar FG-1 s.d. FG-4 | Bagian E, Tabel 26–31 |
| Kamus data | Bagian F, Tabel 36 |
| Relasi | Bagian F, Tabel 37 |
| Simulasi angka | Bagian G, Tabel 42–50 |
| Kasus uji | Bagian G, Tabel 51 |
| Data master | Lampiran H |
