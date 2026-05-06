# 🏫 SyIAR Gemilang
> Sistem Informasi Akademik & ERP Sekolah — Rumah Gemilang Indonesia

**Status:** ✅ Phase 1 — Kesiswaan & RBAC Foundation SELESAI  
**Stack:** CodeIgniter 4 • MariaDB • PHP 8.4 • Node.js • Alpine.js/Tailwind  
**Arsitektur:** Modular • RBAC • API-Ready

---

## 🎯 Status Pengembangan

### ✅ Phase 0 — Foundation (COMPLETED)
- Environment development siap
- Struktur project modular
- Database migration dasar
- Testing pipeline dengan PHPUnit

### ✅ Phase 1 — Kesiswaan & RBAC (COMPLETED)
- CRUD Siswa lengkap (Create, Read, Update, Delete)
- Migration tabel: users, roles, siswa
- Validasi backend & CSRF protection
- UI responsif dengan Tailwind CSS
- Routing terstruktur per modul

### 🚧 Next: Phase 2 — Kepegawaian (UPCOMING)
- CRUD Guru & Staf
- Mapping guru ke mata pelajaran
- Dokumen digital kepegawaian

---

## ⚡ Quick Start

### Prerequisites
```bash
# OS: Ubuntu/Linux (WSL compatible)
PHP >= 8.4 • Composer • Node.js 20.x • MariaDB 11.x
```

### 1. Clone & Install Dependencies
```bash
composer create-project codeigniter4/appstarter syiar-gemilang
cd syiar-gemilang
composer install
npm install
```

### 2. Konfigurasi Environment
```bash
cp env .env
# Edit .env: set CI_ENVIRONMENT, database, baseURL
```

### 3. Setup Database
```bash
# Buat database terlebih dahulu:
# CREATE DATABASE syiar_gemilang;

php spark migrate
php spark db:seed InitialSeeder  # opsional, jika ada seeder
```

### 4. Jalankan Development Server
```bash
php spark serve
# Akses: http://localhost:8080
```

---

## 📁 Struktur Modular
```
app/
├── Modules/
│   ├── Auth/          # Login, RBAC, Permission
│   ├── Kesiswaan/     # CRUD Siswa, Wali, Rombel
│   ├── Shared/        # Helpers, Traits, Base Components
│   └── [Modul Baru]/  # Tambah modul di sini!
├── Filters/           # AuthFilter, RoleFilter, AuditFilter
├── Libraries/         # AuditLogger.php, Custom Helpers
└── Config/
    ├── Routes.php     # Group routes per modul
    └── Autoload.php   # Namespace 'Modules' terdaftar
```

> ⚠️ **PENTING:** Semua fitur baru WAJIB dibuat di `app/Modules/`. Jangan gunakan `app/Controllers/` default agar skalabilitas terjaga.

---

## 🔐 RBAC & Security Baseline
- Password hashing: `PASSWORD_BCRYPT`
- CSRF protection: **aktif** di `.env`
- RBAC enforcement: di backend via `Filters/RoleFilter.php`
- Audit trail: siap di `app/Libraries/AuditLogger.php` (implementasi bertahap)

### Contoh Permission Check (Controller)
```php
public function index() {
    if (!auth()->user()->can('siswa.view')) {
        return redirect()->back()->with('error', 'Akses ditolak');
    }
    // ...
}
```

---

## 🧪 Testing
```bash
# Jalankan semua test
./vendor/bin/phpunit

# Test spesifik modul
./vendor/bin/phpunit tests/modules/Kesiswaan/

# Coverage report (opsional)
./vendor/bin/phpunit --coverage-html writable/coverage
```

Struktur test:
```
tests/
├── unit/          # Logic murni (Auth, Helpers)
├── feature/       # HTTP request/response
└── modules/       # Test per modul
```

---

## 📦 Commands Penting
| Command | Deskripsi |
|---------|-----------|
| `php spark make:module Kesiswaan` | Scaffold modul baru* |
| `php spark make:migration CreateSiswaTable` | Buat migration |
| `php spark migrate` | Jalankan migration |
| `php spark migrate:rollback` | Rollback terakhir |
| `php spark db:seed` | Jalankan seeder |
| `php spark routes` | Lihat daftar route |

> *Catatan: `make:module` perlu custom command atau manual copy template.

---

## 🚀 Next Steps (Phase 2 — Kepegawaian)
- [ ] CRUD Guru & Staf
- [ ] Mapping guru ke mata pelajaran
- [ ] Dokumen digital kepegawaian
- [ ] Dashboard personalia sederhana

### 🔧 Extension Phase 1 (Backlog)
- [ ] Import Excel massal untuk siswa (`phpoffice/phpspreadsheet`)
- [ ] Pagination + search + filter di daftar siswa
- [ ] Upload foto siswa
- [ ] QR code generator untuk kartu pelajar
- [ ] Data wali/orang tua (one-to-many relationship)
- [ ] Fix typo: `from.php` → `form.php`

---

## 📄 Dokumentasi Lengkap

### Laporan Phase 1
Untuk detail lengkap implementasi Phase 1 (Kesiswaan & RBAC), lihat:
- **[📊 PHASE1_REPORT.md](./PHASE1_REPORT.md)** — Laporan lengkap dengan ERD, test scenario, dan deployment guide

### Modul yang Sudah Selesai
| Modul | Status | Deskripsi |
|-------|--------|-----------|
| Kesiswaan | ✅ DONE | CRUD siswa, validasi, UI responsif |
| RBAC Foundation | ✅ DONE | Tabel users, roles, permissions |
| Routing Modular | ✅ DONE | Group routes per modul |

### Modul dalam Rencana
| Modul | Target | Prioritas |
|-------|--------|-----------|
| Kepegawaian (HRM) | Phase 2 | 🔴 High |
| PPDB Online | Phase 3 | 🔴 High |
| Akademik Core | Phase 4 | 🟡 Medium |
| CBT Ujian Online | Phase 5 | 🟡 Medium |
| Penilaian & E-Rapor | Phase 6 | 🟡 Medium |
| Keuangan (SPP) | Phase 7 | 🟢 Low |
| Inventaris (Asset) | Phase 8 | 🟢 Low |

---

## 🤝 Kontribusi
1. Buat branch fitur: `git checkout -b feature/nama-fitur`
2. Commit dengan pesan jelas: `feat(kesiswaan): add import excel`
3. Push & buat Pull Request
4. Pastikan semua test lolos sebelum merge

---

## 📄 Lisensi
Internal Use Only — Rumah Gemilang Indonesia  
*Dilarang mendistribusikan tanpa izin resmi.*



---

### 💡 Tips Tambahan untuk Step Selanjutnya:

1. **Simpan README ini di root project**, nanti bisa ditambahkan section baru tanpa ubah struktur awal.
2. **Gunakan checklist** (`- [ ]`) di bagian "Next Steps" biar progress terlihat di GitHub/GitLab.
3. **Commit message convention**:  
   - `feat(modul): deskripsi` → fitur baru  
   - `fix(modul): deskripsi` → bug fix  
   - `docs: update README` → dokumentasi  
   - `refactor: nama` → perbaikan kode tanpa ubah fungsi

4. **Backup `.env.example`** agar tim lain mudah setup tanpa kebocoran credential.

Mau saya bantu buatkan juga template untuk `InitialSeeder.php` atau `AuditLogger.php` sebagai langkah berikutnya? 🛠️