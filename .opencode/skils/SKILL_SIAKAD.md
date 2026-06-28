# SKILL: Pengembangan Sistem SIAKAD (Sistem Informasi Akademik)

> Dokumen ini adalah **panduan wajib** untuk AI agent (OpenCode) dalam membangun, mengembangkan, dan memodifikasi sistem SIAKAD. Agent **HARUS** membaca dan mengikuti dokumen ini sebelum menulis kode apapun. Tujuannya agar output agent terarah, konsisten, dan tidak berhalusinasi membuat fitur/struktur di luar konteks yang sudah ditentukan.

---

## 1. Tujuan & Konteks Project

SIAKAD adalah Sistem Informasi Akademik untuk mengelola data akademik kampus: fakultas, program studi, dosen, mahasiswa, mata kuliah, jadwal kuliah, KRS (Kartu Rencana Studi), nilai, dan presensi.

**Aturan dasar untuk agent:**
- Jangan menambah tabel, kolom, atau relasi baru di luar skema database yang sudah ditetapkan (lihat Bagian 3) tanpa konfirmasi eksplisit dari user.
- Jangan mengganti nama tabel/kolom yang sudah ada (gunakan bahasa Indonesia konsisten: `mahasiswa`, bukan `students`).
- Jangan membuat fitur "tambahan" yang tidak diminta (contoh: jangan tiba-tiba menambahkan modul keuangan/SPP kalau tidak diminta).
- Jika ada ambiguitas, **berhenti dan tanyakan**, jangan menebak/membuat asumsi besar sendiri.

---

## 2. Tech Stack (Wajib, Tidak Boleh Diganti)

| Layer | Teknologi |
|---|---|
| Backend Framework | Laravel (versi terbaru LTS yang tersedia) |
| Database | MySQL/MariaDB |
| Auth | Laravel Breeze / Laravel Sanctum (session-based untuk web) |
| Frontend | Blade + Tailwind CSS (atau stack yang sudah ada di project — cek dulu sebelum install baru) |
| Role & Permission | Custom middleware berbasis kolom `users.role`, **atau** Spatie Laravel-Permission jika kompleksitas hak akses bertambah |
| Migration | Laravel Migration (bukan raw SQL) |
| Testing | PHPUnit / Pest |

**Aturan:** Sebelum menambah package baru, agent wajib cek `composer.json` apakah sudah ada package serupa. Jangan install package duplikat fungsi.

---

## 3. Struktur Database (Sumber Kebenaran / Source of Truth)

Skema berikut adalah **acuan final**. Semua migration, model, dan relasi harus mengikuti ini persis.

### Tabel & Relasi

```
users (admin, dosen, mahasiswa)
 ├── dosen          (1:1 via user_id)
 └── mahasiswa      (1:1 via user_id)

fakultas
 └── program_studi  (1:N via fakultas_id)
      ├── mahasiswa     (1:N via program_studi_id)
      └── mata_kuliah   (1:N via program_studi_id)

dosen
 ├── mahasiswa (dosen_wali_id, nullable, 1:N — dosen sebagai wali)
 └── jadwal    (1:N via dosen_id)

mata_kuliah
 └── jadwal (1:N via mata_kuliah_id)

tahun_akademik
 ├── jadwal (1:N via tahun_akademik_id)
 └── krs    (1:N via tahun_akademik_id)

mahasiswa
 ├── krs       (1:N via mahasiswa_id)
 ├── nilai     (1:N via mahasiswa_id)
 └── presensi  (1:N via mahasiswa_id)

krs
 └── detail_krs (1:N via krs_id, unique dengan jadwal_id)

jadwal
 ├── detail_krs (1:N via jadwal_id)
 ├── nilai      (1:N via jadwal_id, unique dengan mahasiswa_id)
 └── presensi   (1:N via jadwal_id)
```

### Kolom penting per tabel (ringkas — jangan ubah tipe data ini)

- `users`: username, name, email, password, role(enum: admin/dosen/mahasiswa)
- `dosen`: user_id, nidn, nama, jenis_kelamin, tempat/tanggal lahir, alamat, no_hp, email
- `mahasiswa`: user_id, program_studi_id, dosen_wali_id, nim, nama, angkatan, jenis_kelamin, dll
- `mata_kuliah`: program_studi_id, kode, nama, semester, sks
- `jadwal`: mata_kuliah_id, dosen_id, tahun_akademik_id, kelas, hari(enum), jam_mulai, jam_selesai
- `krs`: mahasiswa_id, tahun_akademik_id, tanggal_pengisian, status(enum: Draft/Menunggu/Disetujui/Ditolak)
- `detail_krs`: krs_id, jadwal_id (unique pair)
- `nilai`: mahasiswa_id, jadwal_id, tugas, uts, uas, nilai_akhir, nilai_huruf(enum A–E)
- `presensi`: mahasiswa_id, jadwal_id, tanggal, status(enum: Hadir/Izin/Sakit/Alpha)
- `tahun_akademik`: tahun, semester(Ganjil/Genap), status(Aktif/Tidak Aktif)

**Aturan:** Migration harus dibuat dengan urutan dependency FK yang benar (lihat urutan di atas — parent dulu baru child). Setiap migration menambah FK harus pakai `onDelete()` sesuai relasi yang sudah ditentukan (CASCADE untuk relasi wajib, SET NULL untuk `dosen_wali_id`).

---

## 4. Role & Hak Akses (RBAC)

Hanya ada **3 role**: `admin`, `dosen`, `mahasiswa`. Jangan membuat role baru tanpa diminta.

| Role | Bisa akses |
|---|---|
| **admin** | Semua modul master data (fakultas, prodi, dosen, mahasiswa, mata kuliah, tahun akademik, jadwal). Approve/reject KRS. Lihat semua nilai & presensi (read). Reporting. |
| **dosen** | Lihat jadwal mengajar sendiri. Input/edit nilai mahasiswa pada jadwal yang diampu. Input/edit presensi pada jadwal yang diampu. Jika dosen wali: lihat data akademik mahasiswa bimbingan (read-only). |
| **mahasiswa** | Lihat profil sendiri. Isi/edit KRS (saat status Draft). Lihat jadwal kuliah sesuai KRS yang disetujui. Lihat nilai sendiri. Lihat presensi sendiri. |

**Aturan keamanan wajib:**
- Setiap controller/route HARUS dibungkus middleware role (`role:admin`, `role:dosen`, `role:mahasiswa`).
- Dosen hanya boleh mengubah `nilai`/`presensi` untuk `jadwal` di mana `jadwal.dosen_id` = dosen yang login. **Validasi ini wajib di level Controller/Policy, bukan hanya disembunyikan di UI.**
- Mahasiswa hanya boleh mengubah data miliknya sendiri (`mahasiswa_id` = mahasiswa yang login). Gunakan Laravel Policy untuk ini, jangan andalkan hidden input di form.
- Gunakan Laravel Policy (`php artisan make:policy`) untuk resource: KrsPolicy, NilaiPolicy, PresensiPolicy.

---

## 5. Daftar Modul & Fitur Lengkap (Scope Wajib)

Agent membangun modul **sesuai urutan ini** (urutan = prioritas pengembangan, modul awal jadi dependency modul berikutnya).

### Modul 1 — Autentikasi & User Management
- [ ] Login (username/email + password)
- [ ] Logout
- [ ] Lupa password (opsional, hanya jika diminta)
- [ ] Redirect otomatis ke dashboard sesuai role setelah login
- [ ] CRUD user oleh admin (khusus akun admin/dosen baru — akun mahasiswa dibuat otomatis saat CRUD data mahasiswa)

### Modul 2 — Master Data (Admin Only)
- [ ] CRUD Fakultas (kode, nama)
- [ ] CRUD Program Studi (kode, nama, jenjang, fakultas)
- [ ] CRUD Dosen (otomatis membuat user baru dengan role=dosen)
- [ ] CRUD Mahasiswa (otomatis membuat user baru dengan role=mahasiswa, assign dosen wali opsional)
- [ ] CRUD Mata Kuliah (per program studi, dengan semester & SKS)
- [ ] CRUD Tahun Akademik (hanya 1 tahun akademik yang bisa status "Aktif" pada satu waktu — lihat Bagian 9)
- [ ] CRUD Jadwal Kuliah (mata kuliah + dosen + tahun akademik + kelas + hari + jam, dengan validasi bentrok jadwal — lihat Bagian 9)

### Modul 3 — KRS (Kartu Rencana Studi)
- [ ] Mahasiswa membuat KRS baru per tahun akademik aktif (status awal: Draft)
- [ ] Mahasiswa menambah/menghapus mata kuliah (via jadwal) ke dalam KRS selama status Draft
- [ ] Mahasiswa submit KRS → status berubah ke "Menunggu"
- [ ] Admin/Kaprodi approve/reject KRS → status "Disetujui"/"Ditolak"
- [ ] Validasi: total SKS tidak melebihi batas maksimal (default 24 SKS, definisikan sebagai konstanta/config, jangan hardcode di banyak tempat)
- [ ] Validasi: tidak boleh ada jadwal bentrok waktu dalam 1 KRS yang sama

### Modul 4 — Nilai
- [ ] Dosen input nilai (tugas, UTS, UAS) untuk mahasiswa pada jadwal yang diampu
- [ ] Sistem otomatis menghitung `nilai_akhir` berdasarkan formula bobot (default: 30% tugas + 30% UTS + 40% UAS — buat ini configurable, bukan hardcode)
- [ ] Sistem otomatis mengonversi `nilai_akhir` ke `nilai_huruf` (A/AB/B/BC/C/CD/D/E) berdasarkan rentang skala yang standar — buat tabel konversi sebagai config
- [ ] Mahasiswa lihat nilai (read-only), bisa per semester / per mata kuliah
- [ ] Admin lihat transkrip nilai semua mahasiswa (read-only, untuk laporan)

### Modul 5 — Presensi
- [ ] Dosen input presensi per jadwal per tanggal pertemuan (Hadir/Izin/Sakit/Alpha)
- [ ] Mahasiswa lihat rekap presensi sendiri per mata kuliah
- [ ] Hitung otomatis persentase kehadiran per mata kuliah (untuk validasi syarat UAS, jika diminta nanti)

### Modul 6 — Dashboard & Laporan
- [ ] Dashboard Admin: jumlah mahasiswa aktif, dosen, jadwal aktif tahun ini, KRS menunggu approval
- [ ] Dashboard Dosen: daftar jadwal mengajar minggu ini, jumlah mahasiswa yang belum dinilai
- [ ] Dashboard Mahasiswa: status KRS, jadwal kuliah minggu ini, ringkasan nilai (IPK/IPS jika diminta)
- [ ] Export laporan (PDF/Excel) — **hanya buat jika diminta secara eksplisit**, jangan asumsi

> **Aturan:** Jangan mulai modul berikutnya sebelum modul sebelumnya selesai dan tervalidasi (migration jalan, seeder jalan, CRUD basic berfungsi). Agent harus melaporkan progress per modul, bukan langsung generate semua modul sekaligus dalam satu commit besar.

---

## 6. Struktur Folder Project (Laravel Standard + Konvensi Tambahan)

```
app/
 ├── Http/
 │   ├── Controllers/
 │   │   ├── Admin/          # Controller khusus role admin
 │   │   ├── Dosen/          # Controller khusus role dosen
 │   │   ├── Mahasiswa/      # Controller khusus role mahasiswa
 │   │   └── Auth/           # Login/logout
 │   ├── Middleware/
 │   │   └── CheckRole.php
 │   └── Requests/           # Form Request untuk setiap validasi (WAJIB, jangan validasi inline di controller untuk form kompleks)
 ├── Models/                 # 1 model per tabel, nama singular PascalCase
 ├── Policies/                # 1 policy per resource yang butuh otorisasi granular
 └── Services/                # Logika bisnis kompleks (kalkulasi nilai, validasi bentrok jadwal, dll) — JANGAN taruh logika bisnis besar di controller

database/
 ├── migrations/
 ├── seeders/
 └── factories/

resources/
 └── views/
     ├── layouts/             # app.blade.php per role atau 1 layout dengan slot navigasi dinamis
     ├── admin/
     ├── dosen/
     ├── mahasiswa/
     └── components/          # Blade component reusable (card, table, alert, badge status)

routes/
 ├── web.php                  # Group per role dengan prefix + middleware
 └── (jangan taruh semua route di 1 file tanpa grouping)
```

**Aturan penamaan:**
- Model: singular, PascalCase → `Mahasiswa`, `MataKuliah`, `DetailKrs`
- Tabel: sudah given, snake_case plural → `mahasiswa` (tetap singular krn bahasa Indonesia, Laravel akan butuh `protected $table` manual di model)
- Controller: PascalCase + suffix `Controller` → `MahasiswaController`
- Route name: `role.modul.aksi` → `admin.mahasiswa.index`, `mahasiswa.krs.store`
- View: snake_case sesuai folder role → `admin/mahasiswa/index.blade.php`

---

## 7. Aturan & Konvensi Kode (Coding Standards)

1. **Gunakan Eloquent relationship**, jangan raw query manual kecuali untuk laporan kompleks (gunakan query builder dengan alasan jelas).
2. **Form Request** wajib untuk semua form create/update yang punya >2 field atau ada validasi kompleks (unique, exists, custom rule).
3. **Tidak ada logika bisnis di Blade view.** View hanya untuk presentasi.
4. **Tidak ada query di Blade view.** Semua data harus sudah disiapkan controller/service sebelum dikirim ke view.
5. **Gunakan Resource Controller** (`Route::resource`) untuk CRUD standar, bukan route manual satu-satu kecuali ada kebutuhan khusus.
6. **Soft delete** TIDAK digunakan kecuali diminta eksplisit (skema asli tidak punya kolom `deleted_at`).
7. **Setiap perubahan skema database harus lewat migration baru**, jangan edit migration lama yang sudah pernah dijalankan/di-commit.
8. **Seeder wajib** untuk data dummy testing (minimal: 1 admin, beberapa dosen, mahasiswa, mata kuliah, tahun akademik aktif) agar fitur bisa langsung dites.
9. **Penamaan variabel & komentar boleh Bahasa Indonesia** mengikuti konteks domain (akademik), tapi nama method/function tetap konvensi Laravel (camelCase).
10. **Jangan generate kode yang tidak dipakai** (dead code, controller kosong, route placeholder tanpa fungsi).

---

## 8. Struktur UI/UX

### 8.1 Layout Dasar
- 1 layout utama per role (atau 1 layout dinamis dengan sidebar menu berbeda sesuai role login).
- Komponen wajib: Sidebar navigasi, Topbar (nama user + logout), Breadcrumb, Alert/Flash message (success/error), Pagination konsisten di semua tabel.

### 8.2 Halaman per Role

**Admin:**
- Dashboard
- Master Data: Fakultas, Program Studi, Dosen, Mahasiswa, Mata Kuliah, Tahun Akademik, Jadwal (masing-masing: index/list dengan search+filter+pagination, create, edit, delete dengan konfirmasi)
- Approval KRS (list KRS status "Menunggu" + detail + tombol approve/reject)
- Laporan (read-only views)

**Dosen:**
- Dashboard
- Jadwal Mengajar (list, read-only)
- Input Nilai (pilih jadwal → list mahasiswa di jadwal itu → form input tugas/UTS/UAS per mahasiswa, atau bulk input table)
- Input Presensi (pilih jadwal + tanggal → list mahasiswa → tandai status kehadiran)
- Mahasiswa Bimbingan (read-only, hanya jika dosen = dosen_wali)

**Mahasiswa:**
- Dashboard
- KRS (form pilih jadwal yang tersedia di tahun akademik aktif, sesuai program studi & semester, submit untuk approval)
- Jadwal Kuliah (read-only, hasil dari KRS yang disetujui)
- Nilai (read-only, per semester)
- Presensi (read-only, rekap per mata kuliah)
- Profil (lihat & edit data pribadi non-akademik: no_hp, alamat, email)

### 8.3 Komponen UI Wajib (reusable, jangan duplikat markup)
- `<x-table>` atau partial tabel standar (dengan slot header & body)
- `<x-badge-status>` untuk status enum (Draft/Menunggu/Disetujui/Ditolak, Hadir/Izin/Sakit/Alpha, dll) dengan warna berbeda per status
- `<x-form-input>`, `<x-form-select>` reusable agar styling konsisten
- `<x-confirm-delete>` modal konfirmasi sebelum delete

---

## 9. Business Rules (Logika Bisnis Penting — Wajib Diimplementasi)

1. **Tahun akademik aktif**: hanya 1 baris `tahun_akademik` yang boleh berstatus `Aktif` dalam satu waktu. Saat admin mengaktifkan satu tahun akademik, sistem otomatis menonaktifkan yang lain (gunakan transaction).
2. **Validasi bentrok jadwal**: sebelum menyimpan `jadwal` baru, cek apakah dosen yang sama punya jadwal lain di hari & jam yang overlap pada tahun akademik yang sama. Tolak jika bentrok.
3. **Validasi bentrok KRS**: saat mahasiswa menambah jadwal ke KRS, cek apakah jadwal tersebut bentrok waktu dengan jadwal lain yang sudah ada di KRS yang sama.
4. **Batas SKS KRS**: total SKS dari semua `mata_kuliah` (via `jadwal`) dalam satu `krs` tidak boleh melebihi batas maksimal (config, default 24).
5. **Kalkulasi nilai akhir & huruf**: dilakukan otomatis (di Service/Observer/Model event), tidak boleh diinput manual oleh dosen.
6. **Hak ubah nilai/presensi**: hanya dosen pengampu jadwal terkait yang bisa input/edit (lihat Bagian 4).
7. **KRS hanya bisa diedit mahasiswa saat status = Draft.** Setelah submit (Menunggu/Disetujui/Ditolak), mahasiswa tidak bisa edit lagi (kecuali jika Ditolak, boleh direvisi kembali ke Draft — definisikan ini sebagai flow eksplisit, bukan asumsi sendiri jika belum diminta).
8. **Presensi hanya bisa diinput dosen untuk tanggal yang sesuai jadwal hari tersebut** (tidak boleh input presensi untuk hari yang tidak sesuai `jadwal.hari`).

> Jika ada business rule yang tidak jelas/tidak disebut di sini, **agent wajib bertanya ke user**, bukan menebak sendiri.

---

## 10. Validasi & Keamanan (Checklist Wajib)

- [ ] Semua input form divalidasi server-side (Form Request), tidak cukup hanya validasi HTML5/JS.
- [ ] Password di-hash (`Hash::make`), tidak pernah disimpan plain text.
- [ ] CSRF protection aktif (default Laravel — jangan dimatikan).
- [ ] Mass assignment protection: gunakan `$fillable` di setiap Model, jangan `$guarded = []`.
- [ ] Setiap query yang melibatkan ID dari request (route parameter) harus dicek ownership/otorisasi (gunakan Policy/`authorize()`), bukan trust langsung dari URL.
- [ ] Rate limiting untuk login (default Laravel throttle).
- [ ] Tidak menampilkan stack trace/error detail ke user di environment production (`APP_DEBUG=false`).

---

## 11. Roadmap Pengembangan (Urutan Eksekusi untuk Agent)

1. Setup project Laravel + konfigurasi `.env` + koneksi database
2. Migration semua tabel (urutan sesuai Bagian 3)
3. Model + relasi Eloquent semua tabel
4. Seeder data dummy (admin, dosen, mahasiswa, mata kuliah, tahun akademik aktif, beberapa jadwal)
5. Auth (login/logout) + middleware role
6. Modul Master Data (CRUD admin) — selesaikan satu per satu, test tiap CRUD sebelum lanjut
7. Modul KRS
8. Modul Nilai
9. Modul Presensi
10. Dashboard masing-masing role
11. Polish UI (komponen reusable, validasi pesan error, empty state)
12. Testing manual end-to-end per role
13. (Opsional, hanya jika diminta) Laporan/export, notifikasi email, dsb.

**Aturan eksekusi:** Agent mengerjakan **per langkah**, melaporkan hasil/menunjukkan file yang dibuat sebelum lanjut ke langkah berikutnya jika diminta user secara bertahap. Jangan generate seluruh aplikasi dalam satu output besar tanpa checkpoint, kecuali user secara eksplisit minta "buat semua sekaligus".

---

## 12. Checklist "Definition of Done" per Fitur

Sebuah fitur dianggap selesai jika:
- [ ] Migration berjalan tanpa error (`php artisan migrate:fresh --seed`)
- [ ] Model & relasi terbukti berfungsi (bisa diakses via `php artisan tinker` atau test)
- [ ] Route terdaftar dan dibungkus middleware role yang benar
- [ ] Form Request validasi mencegah input invalid
- [ ] View menampilkan data dengan benar dan tidak ada query/logika di Blade
- [ ] Otorisasi (Policy) mencegah user lain mengakses/mengubah data yang bukan miliknya
- [ ] Tidak ada hardcoded value yang seharusnya jadi config/constant (batas SKS, bobot nilai, dll)

---

## 13. Larangan Eksplisit untuk Agent

Agent **TIDAK BOLEH**:
- Mengubah struktur tabel yang sudah given tanpa konfirmasi
- Menambahkan role baru selain admin/dosen/mahasiswa tanpa diminta
- Menaruh logika bisnis (kalkulasi nilai, validasi bentrok) di Blade view
- Skip validasi otorisasi dengan alasan "biar simpel dulu"
- Membuat fitur ekspor/laporan/notifikasi tanpa diminta eksplisit
- Mengasumsikan formula nilai/bobot SKS/skala huruf tanpa konfirmasi — **selalu jadikan ini config yang mudah diubah**, dan tanyakan nilai default jika belum ditentukan
- Menulis ulang/menghapus migration yang sudah pernah dijalankan — buat migration baru jika perlu ubah struktur
- Generate halaman/menu yang tidak ada di Bagian 5 & 8 tanpa diminta

---

*Dokumen ini adalah acuan utama. Jika instruksi user di chat bertentangan dengan dokumen ini, ikuti instruksi user terbaru tapi catat penyimpangannya agar konsisten ke depan.*
