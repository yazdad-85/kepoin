# Design: Naik Kelas & Filter Tahun Ajaran

**Date:** 2026-07-24  
**Status:** Approved for implementation planning  
**App:** Kepoin (PHP + MySQLi)

## Problem

Setiap pergantian tahun ajaran, admin harus memindahkan siswa X→XI dan XI→XII secara manual. Tidak ada fitur naik kelas. Riwayat poin dan catatan BK harus tetap utuh, dan filter di halaman poin/BK harus mengikuti tahun ajaran.

## Goals

1. Fitur naik kelas untuk siswa kelas X dan XI ke tahun ajaran baru.
2. Siswa kelas XII otomatis diluluskan (`siswa_status = tamat`).
3. Siswa baru masuk lewat import yang sudah ada di menu kelas (kelas X TA baru).
4. Riwayat prestasi, pelanggaran, dan catatan BK tidak hilang.
5. Filter poin, prestasi, pelanggaran, dan catatan BK konsisten per tahun ajaran (default TA aktif + opsi “Semua tahun”).

## Non-goals

- Mengubah struktur tabel poin (`input_prestasi` / `input_pelanggaran`) untuk menambah `ta_id`.
- Migrasi besar ke tabel riwayat kelas terpisah.
- Menghapus atau memindahkan baris poin/BK lama.
- Membangun ulang fitur import siswa dari nol (reuse yang ada).

## Decisions (from brainstorming)

| Topik | Keputusan |
|-------|-----------|
| Kelas XII | Otomatis `tamat`, tidak masuk kelas TA baru |
| Mapping kelas | Usulan otomatis dari nama + bisa diubah sebelum konfirmasi |
| Tinggal kelas | Bisa dikecualikan per siswa; masuk tingkat yang sama di TA baru |
| Filter BK | Tanggal dalam rentang TA **atau** siswa anggota kelas di TA itu; default TA aktif + “Semua tahun” |
| Lokasi menu | Master Data → Kelas → halaman “Naik Kelas” |
| Persistensi | Pendekatan 1: duplikasi keanggotaan `kelas_siswa` (baris lama tetap) |

## Approach

**Duplikasi keanggotaan kelas (pendekatan 1).**

- Baris `kelas_siswa` di TA asal **tetap**.
- Proses naik menulis `INSERT` `kelas_siswa` baru ke kelas di TA tujuan.
- Baris `input_prestasi` / `input_pelanggaran` **tidak diubah** (TA historis tetap lewat `kelas.kelas_ta`).
- Data BK (kasus, jurnal, kunjungan, layanan) tetap pada `siswa_id`; hanya filter UI yang ditambah.

## User flow

Entry: `admin/kelas.php` → tombol **Naik Kelas** → `admin/kelas_naik.php` (wizard).

### Step 1 — Pilih tahun ajaran

- Pilih **TA asal** dan **TA tujuan** (harus berbeda; TA tujuan sudah dibuat di menu Tahun Ajaran).

### Step 2 — Pemetaan kelas

- Sistem mengusulkan:
  - nama diawali / tingkat `X` → `XI` (dengan suffix/jurusan yang sama bila bisa diparse)
  - `XI` → `XII`
  - `XII` → Lulus (bukan kelas)
- Admin dapat mengubah kelas tujuan per baris (dropdown kelas di TA tujuan, atau buat kelas baru dengan nama usulan).
- Mapping “tinggal kelas” disiapkan terpisah (tingkat sama di TA tujuan), dipakai siswa yang ditandai tinggal di step 3.

### Step 3 — Daftar siswa

- Per kelas asal: daftar siswa `aktif`.
- Default: **Naik**.
- Per siswa: opsi **Naik** atau **Tinggal kelas**.
- Siswa non-`aktif` ditampilkan sebagai dilewati (tidak diproses).
- Siswa yang sudah punya `kelas_siswa` di TA tujuan ditandai sudah terproses / dilewati (tidak digandakan).

### Step 4 — Konfirmasi & eksekusi

- Ringkasan: jumlah naik / tinggal / lulus / dilewati.
- Satu transaksi MySQL.
- Hasil sukses: ringkasan + tautan ke kelas TA tujuan + pengingat import siswa baru (kelas X).

## Data writes

| Aksi | Efek DB |
|------|---------|
| Buat kelas tujuan jika belum ada | `INSERT INTO kelas` (nama, jurusan dari kelas asal, `kelas_ta` = TA tujuan) |
| Siswa naik / tinggal | `INSERT INTO kelas_siswa` (siswa, kelas tujuan yang sesuai) |
| Siswa XII | `UPDATE siswa SET siswa_status='tamat'` (tidak insert kelas baru) |
| Poin / BK | Tidak ada write |

## Filtering rules

### Poin / prestasi / pelanggaran

- Sudah terikat `input_*.kelas` → `kelas.kelas_ta`.
- Audit halaman daftar & laporan: default **TA aktif**; pastikan filter TA / “Semua tahun” konsisten di mana belum ada.

### Catatan BK (kasus, jurnal, kunjungan rumah, layanan)

- Default filter = TA aktif.
- Opsi **Semua tahun**.
- Jika TA dipilih (bukan semua), sertakan baris jika:
  - tanggal kegiatan jatuh dalam rentang tahun ajaran (1 Juli tahun awal – 30 Juni tahun akhir), **atau**
  - `siswa_id` punya keanggotaan di `kelas` dengan `kelas_ta` = TA tersebut.
- Tidak menambah kolom `ta_id` wajib pada tabel BK di fase ini.

### Helper

Perluas / gunakan helper di `functions_academic_year.php` (dan salinan admin bila perlu) untuk:

- resolve rentang tanggal dari `ta_nama` (`YYYY/YYYY+1`),
- query filter BK by TA,
- normalisasi nama TA (waspadai trailing space yang sudah ada di data).

## Authorization & safety

- Hanya `administrator`.
- Transaksi DB: commit semua atau rollback.
- Validasi: TA asal ≠ tujuan; mapping kelas wajib untuk naik/tinggal; skip yang sudah di TA tujuan.
- Idempotent sebagian: menjalankan ulang aman untuk siswa yang sudah masuk TA tujuan.

## Files (expected touch list)

| Area | File (perkiraan) |
|------|------------------|
| UI entry | `admin/kelas.php`, `admin/header.php` (jika perlu link) |
| Wizard | `admin/kelas_naik.php`, `admin/kelas_naik_act.php` (atau handler setara) |
| Mapping helper | fungsi baru di `admin/` atau `functions_academic_year.php` |
| Filter poin | `admin/input_pelanggaran.php`, `admin/input_prestasi.php`, laporan terkait bila perlu |
| Filter BK | `admin/kasus_siswa.php`, jurnal, kunjungan_rumah, layanan_bk (+ list terkait) |
| Import | tidak diubah substansial; dokumentasikan di UI hasil naik kelas |

## Edge cases

- Nama kelas tidak standar → usulan best-effort; admin wajib review di step mapping.
- Duplikat kelas XII di TA yang sama → mapping eksplisit oleh admin.
- Trailing space di `ta_nama` / `kelas_nama` → trim saat bandingkan dan saat insert baru.

## Success criteria

1. Admin dapat menaikkan X→XI dan XI→XII ke TA baru dalam satu alur, dengan override mapping dan tinggal kelas.
2. XII menjadi `tamat` tanpa kelas baru.
3. Filter TA lama masih menampilkan poin & BK historis; filter TA baru hanya data relevan (plus opsi semua tahun untuk BK).
4. Import siswa baru tetap dipakai untuk mengisi kelas X di TA baru.
5. Tidak ada penghapusan riwayat poin/BK akibat proses naik kelas.

## Out of scope follow-ups (optional later)

- Menambah `ta_id` eksplisit pada tabel BK.
- Perbaikan bug `ta_hapus.php` dan normalisasi massal trailing space (kecuali yang menyentuh naik kelas).
