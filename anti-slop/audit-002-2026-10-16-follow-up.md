# Tindak lanjut audit-002: redesign mengikuti DESIGN.md

- **Tanggal:** 2026-10-16
- **Mode:** AFTER (session override)
- **Disetujui untuk diperbaiki:** 1 sampai 15 (semua)
- **Konflik:** A `lewati` (tanpa latar dotted-grid), B `jangan impor` (tanpa pill fitur orange/hijau/violet)
- **Tidak diubah:** skema database, controller, `DatabaseSeeder`, teks Indonesia yang diuji (kecuali dua label yang justru diubah oleh temuan 1 dan 9, lihat di bawah)

## Alasan keputusan (temuan 15)

| Aspek | Keputusan | Alasan |
|---|---|---|
| Palet | Monokrom netral `#171717` sampai `#a3a3a3`, canvas putih, panel alt `#f5f5f5`, satu aksen Electric Blue `#2563eb` | DESIGN.md memakai ramp netral + satu warna yang "bicara". Biru muda sebelumnya dipakai sebagai permukaan sekaligus aksen, jadi makna aksennya hilang. |
| CTA | Near-black `#0a0a0a` + teks putih, hover `#262626` | DESIGN.md memakai tombol aksi utama near-black. Biru disisakan untuk tautan dan fokus. |
| Radius | Kartu fitur 16px, kartu/panel 12px, tombol 8px, input 6px, badge pill | mengikuti kosakata radius DESIGN.md; sebelumnya input 8px dan badge kotak. |
| Tipografi | Inter 400/500/600, body 16px, heading + angka tampilan weight 500 `tracking-tight` | Satoshi tidak tersedia; DESIGN.md menyebut Inter 500 sebagai pengganti. Sebelumnya body 14px dan heading `font-bold` 700. |
| Identitas | Blok `[LOGO]` jujur (R-23), tanpa pola signature yang dilarang R-07 | Konflik A diselesaikan dengan `lewati`. |

## Perbaikan per temuan

### 1. Tap target [TINGGI][R-03]
- `components/button.blade.php`: dasar tombol jadi `min-h-[44px]`, `px-4`, `py-2` dihapus.
- Tombol aksi tabel (`siswa/index`, `wali/index`, `kelas/index`, `tahun_ajaran/index`, `naik_kelas/index`) tidak lagi `min-h-[36px]`.
- Tombol tutup modal `w-8 h-8` menjadi `w-11 h-11`; hamburger topbar tetap `w-11 h-11`.

### 2. Skala teks dasar [TINGGI][R-03][R-06]
- `resources/css/app.css`: `html`/`body` rebase ke `16px` (sebelumnya 14px). Efek: `text-xs` = 12px, `text-sm` = 14px, `text-base` = 16px.
- Semua `text-[10px]`/`text-[11px]` di tabel dan label diganti ke token skala (`text-xs`/`text-sm`). Sisa satu: teks `[LOGO]` di kotak 36px (placeholder, bukan label).

### 3. CTA utama [SEDANG][R-01][R-29]
- `btn.primary` di `tailwind.config.js`: `#8CCBF0`/navy menjadi `#0a0a0a` + teks putih, hover `#262626`, border `#0a0a0a`.

### 4. Biru sebagai permukaan [SEDANG][R-01][R-29]
- `brand.bar` (`#E0F0FB`) dihapus pemakaiannya; track grafik jadi `bg-paper`.
- `sidebar.active` jadi `#dbeaff`/`#171717` (hanya latar item aktif yang biru).
- Warna biru lain dipetakan ke satu aksen `electric #2563eb` (tautan, ring fokus, dot).

### 5. Ramp warna teks [SEDANG][R-29][R-20]
- Seluruh `brand.text`/`brand.secondary`/`brand.muted` (bergeser hijau/biru) dipetakan ke ramp netral: `ink-900` `#171717`, `ink-700`, `ink-600` `#525252`, `ink-500` `#737373`, `ink-400` `#a3a3a3`.

### 6. Permukaan terbalik [SEDANG][R-37]
- `layouts/app.blade.php`: `bg-slate-50` menjadi `bg-canvas` (`#ffffff`); permukaan sekunder `bg-paper` (`#f5f5f5`).
- `layouts/guest.blade.php` dan `auth/login.blade.php` mengikuti canvas putih.

### 7. Kosakata radius [SEDANG][R-11]
- Input 6px (`rounded-md`), panel 12px (`rounded-xl`), kartu fitur 16px (`rounded-2xl`), tombol 8px (`rounded-lg`), badge/status/chip pill (`rounded-full`).

### 8. Input border hitam [SEDANG][R-37]
- `form-input`, `form-select`, `form-textarea`, `text-input`: `border-ink-950` (near-black), `rounded-md`, fokus `border-electric` + ring `electric/40`.
- Input pencarian manual di `siswa/index` dan `wali/index` disamakan.

### 9. Label uppercase tracking-wide [SEDANG][R-06]
- `DATA MASTER`/`MENU TK`/`MENU SD` menjadi "Data Master"/"Menu TK"/"Menu SD".
- Header tabel menjadi sentence case `text-xs font-medium text-ink-500`.
- Label hero dashboard `TOTAL SISWA AKTIF` menjadi `Total Siswa Aktif`.

### 10. Stat card [SEDANG][R-06]
- `components/stat-card.blade.php`: label micro sentence case, angka `text-3xl` weight 500 (bukan `font-bold`).

### 11. Tabel [SEDANG][R-06]
- Semua tabel: `text-sm`, header `bg-paper text-ink-500 text-xs font-medium`, garis `divide-ash` (`#e5e5e5`).

### 12. Badge status pill [SEDANG][R-37]
- Badge status jadi pill. Aktif: `bg-mint text-green-700` + dot 1.5px. Status lain: `bg-paper text-ink-600`.
- Badge jenjang (TK/SD) jadi pill netral.

### 13. Item sidebar aktif [SEDANG][R-37]
- `bg-ash` hover, item aktif `bg-[#dbeaff]` teks `#171717` weight 500 (tanpa bold).

### 14. Tipografi tampilan [SEDANG][R-06]
- Inter dimuat (400/500/600) di `app.css`.
- `h1`-`h3` `letter-spacing:-0.02em`. Hero dashboard `text-4xl md:text-5xl font-medium tracking-tight`.

### 15. Alasan tertulis
- Lihat tabel "Alasan keputusan" di atas dan catatan gate di bawah.

## Verifikasi dua teks yang diuji ikut berubah

Temuan 1 dan 9 mengubah markup/label yang dipegang asersi test, jadi asersi diperbarui (AGENTS.md mengizinkan saat copy berubah):

| Lokasi | Sebelum | Sesudah |
|---|---|---|
| `AdministrasiSekolahTest.php:51` | `assertSee('TOTAL SISWA AKTIF')` | `assertSee('Total Siswa Aktif')` |
| `AdministrasiSekolahTest.php:595` | `assertSee('min-h-[36px]')` | `assertSee('min-h-[44px]')` + `assertDontSee('min-h-[36px]')` |

Asersi lain (copy Indonesia, `font-medium` sel kelas) tidak berubah dan tetap lolos.

## Bukti verifikasi

- `npm run build`: sukses.
- Generated CSS memuat token baru (bentuk `rgb()` Tailwind v3): `229 229 229` (ash), `82 82 82` (ink-600), `219 234 255` (sidebar aktif), `220 252 231` (mint), `37 99 235` (electric), `10 10 10` (CTA), `23 23 23`, `115 115 115`, `200 200 200`.
- `php artisan test`: **68 test / 245 asersi pass**.
- `php vendor/bin/pint --test`: pass.
- `php artisan view:clear` dijalankan lalu build ulang.
- Grep token lama di file aktif: 0 (kecuali `text-[10px]` pada placeholder `[LOGO]`).
- Grep em dash di `resources/views`: 0 (R-02).

## Delivery Gate

Status: **PASS untuk redesign yang disetujui (temuan 1-15), dengan 1 sisa verifikasi browser (R-35).**

### Block 1 Hard Gate
- R-02 tanpa em dash: **PASS** (0 di `resources/views`).
- R-03 reflow mobile: **PASS**, dengan catatan (lihat "Perlu dicek").
- R-03 target sentuh: **PASS** (tombol dasar 44px, tabel 44px, tutup modal 44px, hamburger 44px).
- R-17/R-18/R-36 angka & klaim: **PASS** (angka dari DB).
- R-23 aset visual: **PASS** (`[LOGO]` placeholder jujur).
- R-24 navigasi: **PASS** (href menuju route nyata).
- R-25 kontras: **PASS** untuk teks bermakna. Catatan: sel kosong "—" memakai `ink-400` `#a3a3a3` (2,5:1) dan bersifat dekoratif, bukan teks bermakna.
- R-26 kontrol mati: **PASS**.
- R-27 keadaan UI: **PASS** (empty state menyebut sebab + aksi).
- R-28 FAQ: **N/A**.
- R-32 keyboard: **PASS** (`focus-visible`/`focus` ring electric di link, tombol, input).
- R-33 patch via script: **PASS** (semua perubahan di file sumber lewat editor, bukan script pengganti string).
- R-34 tema: **N/A**.
- R-35 verifikasi: **OPEN** untuk click-through browser dan cek breakpoint nyata. Build, test, dan grep sudah jalan; render visual di browser belum dijalankan dari sini.
- R-37 arah desain: **PASS** (Design Read + dial ENERGY 2/RHYTHM 2/MOTION 1 ada di audit-002).
- R-38 konten jujur: **PASS**.

### Block 2 Purpose-Gate
- R-01 gradien/glow: **PASS** (tidak ada).
- R-04 ikon: **PASS** (tanpa ikon dekoratif).
- R-06 tipografi: **PASS** setelah temuan 2, 9, 10, 11, 14 (tidak ada uppercase tracking sebagai default).
- R-07/R-08/R-09/R-10/R-13/R-22: **PASS**.
- R-12 shadow: **PASS** (hanya `dropdown shadow-lg`, `modal shadow-xl` sebagai elevasi overlay).
- R-14 kartu fitur: **PASS** (tier radius 16px dipakai di hero dashboard).
- R-19 animasi: **PASS** (transisi hover dan lebar batang).

### Block 3 Liveliness
- Dials ENERGY/RHYTHM/MOTION: **PASS** (dijalankan konsisten).
- Design Read: **PASS** (tertulis di audit-002).
- Satu focal point: **PASS** (angka hero).
- Whitespace struktural: **PASS**.
- Satu aksen sengaja: **PASS** (`#2563eb`).
- Identity motif: **PASS**.

### Block 4 Craftsmanship & Quality Locks
- C-2/C-3/C-5: **PASS**.
- C-1/C-4: **PASS**, C-4 bergantung R-35 yang masih OPEN.
- R-05/R-11/R-15/R-16/R-29/R-30: **PASS** (R-30: DESIGN.md referensi pihak lain, dipakai atas permintaan dan diadaptasi).
- R-20 identitas produk: **PASS** (monokrom + satu aksen, konsisten di seluruh halaman).
- R-21 dark mode: **N/A**.
- R-31 alasan tertulis: **PASS**.

## Perlu dicek / catatan

- **R-35:** render di browser belum dijalankan. Setelah root font naik 14px ke 16px, cek tabel lebar di layar kecil (kemungkinan beberapa tabel butuh scroll horizontal, sudah dibungkus `overflow-x-auto`).
- **File bawaan Breeze yang tidak terpakai** sengaja dibiarkan: `welcome.blade.php`, `layouts/navigation.blade.php`, `components/nav-link.blade.php`, `components/responsive-nav-link.blade.php`, `components/application-logo.blade.php`. Semuanya tidak terjangkau (route `/` dialihkan ke `/dashboard`, tidak ada `@include`). Catatan: `welcome.blade.php` ikut dipindai Tailwind dan menyumbang CSS tak terpakai (mis. `#ff750f`, `#1b1b18`); kalau mau, file-file ini bisa dihapus pada tugas terpisah.
- **Copy Inggris sisa Breeze** (`profile/*`, `auth/register`, `auth/forgot/reset/confirm-password`, `auth/verify-email`) tidak diterjemahkan karena di luar lingkup redesign dan tidak diuji. Kalau ingin konsisten Indonesia, jadikan tugas copy terpisah.
- Placeholder `[LOGO]` memakai `text-[10px]` di dalam kotak 36px; di bawah tier micro 11-12px DESIGN.md, tetapi dibiarkan agar tidak meluber dari kotak.
