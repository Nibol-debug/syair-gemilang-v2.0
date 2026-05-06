# 🧪 Panduan Testing — Phase 1 (Kesiswaan + RBAC)

Dokumen ini berisi langkah-langkah lengkap untuk menguji semua fitur yang telah dibangun di **Phase 1**.

---

## 📋 Daftar Isi
1. [Prasyarat](#1-prasyarat)
2. [Setup Environment Testing](#2-setup-environment-testing)
3. [Test Scenario 1: Setup Awal & Login Admin](#3-test-scenario-1-setup-awal--login-admin)
4. [Test Scenario 2: Manajemen Role & Permission](#4-test-scenario-2-manajemen-role--permission)
5. [Test Scenario 3: Tambah Siswa Manual](#5-test-scenario-3-tambah-siswa-manual)
6. [Test Scenario 4: Import Siswa Massal via Excel](#6-test-scenario-4-import-siswa-massal-via-excel)
7. [Test Scenario 5: CRUD Data Wali/Orang Tua](#7-test-scenario-5-crud-data-waliorang-tua)
8. [Test Scenario 6: Manajemen Rombel & Jurusan](#8-test-scenario-6-manajemen-rombel--jurusan)
9. [Test Scenario 7: Audit Trail](#9-test-scenario-7-audit-trail)
10. [Test Scenario 8: RBAC Enforcement](#10-test-scenario-8-rbac-enforcement)
11. [Load Testing (Opsional)](#11-load-testing-opsional)
12. [Troubleshooting](#12-troubleshooting)

---

## 1. Prasyarat

Sebelum mulai testing, pastikan:

- ✅ Server sudah running (OpenLiteSpeed + PHP 8.4+ + MariaDB)
- ✅ Database `syiar_gemilang` sudah dibuat dan migrasi dijalankan
- ✅ Seed data awal sudah dijalankan (role default, permission default, admin user)
- ✅ Akses ke aplikasi via browser (misal: `https://erp.syiar.local` atau `http://localhost:8080`)
- ✅ File template Excel untuk import siswa tersedia

### Command untuk cek status:

```bash
# Cek service OpenLiteSpeed
sudo systemctl status lsws

# Cek database
mysql -u root -p -e "SHOW DATABASES LIKE 'syiar_gemilang';"

# Cek tabel utama
mysql -u root -p syiar_gemilang -e "SHOW TABLES;"

# Cek admin user default
mysql -u root -p syiar_gemilang -e "SELECT username, role FROM users WHERE username='admin';"
```

---

## 2. Setup Environment Testing

### 2.1 Buat User Testing (Opsional)

Jika ingin testing dengan user selain admin default:

```sql
-- Tambah user guru untuk testing RBAC
INSERT INTO users (username, email, password_hash, full_name, is_active, created_at)
VALUES ('guru_test', 'guru@test.syiar.local', '$2y$10$...', 'Guru Testing', 1, NOW());

-- Mapping ke role 'guru'
INSERT INTO user_roles (user_id, role_id)
SELECT u.id, r.id 
FROM users u, roles r 
WHERE u.username = 'guru_test' AND r.name = 'guru';
```

### 2.2 Siapkan Data Dummy

Buat file Excel untuk import (lihat template di `/public/templates/siswa_import_template.xlsx`):

| nis | nisn | nama_lengkap | jenis_kelamin | tanggal_lahir | alamat | no_hp_wali | rombel |
|-----|------|--------------|---------------|---------------|--------|------------|--------|
| 2024001 | 0012345678 | Ahmad Fauzi | L | 2010-05-15 | Jl. Merdeka No.1 | 081234567890 | X-IPA-1 |
| 2024002 | 0012345679 | Siti Aminah | P | 2010-07-20 | Jl. Sudirman No.5 | 081234567891 | X-IPA-1 |

---

## 3. Test Scenario 1: Setup Awal & Login Admin

**Tujuan:** Memastikan sistem bisa diakses dan login berfungsi.

### Langkah Testing:

1. Buka browser, akses URL aplikasi (misal: `http://localhost:8080`)
2. Masukkan kredensial admin:
   - Username: `admin`
   - Password: `admin123` (atau sesuai seed data)
3. Klik **Login**

### Expected Result:
- ✅ Redirect ke dashboard admin
- ✅ Menu sidebar muncul lengkap (Kesiswaan, Akademik, dll)
- ✅ Nama user tampil di header
- ✅ Session aktif (tidak logout otomatis)

### Check via Database:
```sql
SELECT * FROM audit_logs 
WHERE action = 'login' 
AND user_id = (SELECT id FROM users WHERE username = 'admin')
ORDER BY created_at DESC LIMIT 1;
```

---

## 4. Test Scenario 2: Manajemen Role & Permission

**Tujuan:** Memastikan RBAC berfungsi (tambah role, assign permission).

### Langkah Testing:

#### A. Lihat Daftar Role
1. Login sebagai admin
2. Navigasi: **Settings → Roles & Permissions**
3. Verifikasi role default muncul: `admin`, `guru`, `siswa`, `orang_tua`, `bendahara`

#### B. Tambah Role Baru
1. Klik **Tambah Role**
2. Isi form:
   - Nama Role: `proktor`
   - Deskripsi: `Pengawas ujian CBT`
3. Simpan

#### C. Assign Permission ke Role
1. Klik role `proktor` yang baru dibuat
2. Centang permission:
   - `cbt.exam.monitor`
   - `cbt.token.generate`
   - `students.view` (hanya view, tidak edit)
3. Simpan

#### D. Test Role Baru
1. Logout
2. Login dengan user yang di-assign ke role `proktor`
3. Verifikasi:
   - ✅ Menu CBT Monitoring muncul
   - ✅ Menu Edit Siswa **tidak** muncul atau disabled

### Expected Result:
- ✅ Role baru tersimpan di database
- ✅ Permission mapping benar
- ✅ UI menyesuaikan berdasarkan role

### Check via Database:
```sql
-- Cek role baru
SELECT * FROM roles WHERE name = 'proktor';

-- Cek permission role
SELECT r.name as role, p.name as permission
FROM roles r
JOIN role_permissions rp ON r.id = rp.role_id
JOIN permissions p ON rp.permission_id = p.id
WHERE r.name = 'proktor';
```

---

## 5. Test Scenario 3: Tambah Siswa Manual

**Tujuan:** Memastikan CRUD siswa manual berfungsi dengan validasi.

### Langkah Testing:

1. Login sebagai admin
2. Navigasi: **Kesiswaan → Siswa → Tambah Siswa**
3. Isi form dengan data lengkap:
   - NIS: `20241001`
   - NISN: `0098765432`
   - Nama Lengkap: `Budi Santoso`
   - Jenis Kelamin: `L`
   - Tanggal Lahir: `2010-03-10`
   - Alamat: `Jl. Mawar No. 12`
   - Koordinat Maps (opsional): `-6.2088, 106.8456`
   - Nama Wali: `Ahmad Santoso`
   - No HP Wali: `081234567892`
   - Rombel: `X-IPA-1`
   - Upload Foto: pilih file JPG/PNG (< 2MB)
4. Klik **Simpan**

### Validasi yang Diuji:
- ✅ NIS harus unik (coba input NIS sama → error)
- ✅ NISN format 10 digit angka
- ✅ Email format valid (jika diisi)
- ✅ No HP format Indonesia (08xx)
- ✅ Foto hanya JPG/PNG, max 2MB

### Expected Result:
- ✅ Data tersimpan di database
- ✅ Redirect ke detail siswa
- ✅ QR Code kartu pelajar ter-generate otomatis
- ✅ Audit log tercatat

### Check via Database:
```sql
SELECT * FROM students WHERE nis = '20241001';
SELECT * FROM audit_logs WHERE entity_type = 'student' AND action = 'create' ORDER BY created_at DESC LIMIT 1;
```

### Uji Edit & Delete:
1. Klik **Edit** pada siswa yang baru dibuat
2. Ubah beberapa field (misal: alamat, no_hp_wali)
3. Simpan → verifikasi berubah
4. Klik **Delete** → konfirmasi → verifikasi terhapus (soft delete)

---

## 6. Test Scenario 4: Import Siswa Massal via Excel

**Tujuan:** Memastikan import massal berfungsi dengan validasi dan rollback on error.

### Persiapan:
- Siapkan file Excel dengan minimal 10 data siswa
- Pastikan format sesuai template

### Langkah Testing:

#### A. Import Berhasil
1. Login sebagai admin
2. Navigasi: **Kesiswaan → Siswa → Import Excel**
3. Download template (jika belum punya)
4. Upload file Excel yang sudah diisi
5. Klik **Preview**
6. Verifikasi preview data benar
7. Klik **Import**

#### B. Import dengan Error (Validasi)
1. Buat file Excel dengan data invalid:
   - NIS duplikat
   - NISN bukan 10 digit
   - Format tanggal salah
2. Upload file tersebut
3. Verifikasi sistem menampilkan error per baris

### Expected Result:
- ✅ Import berhasil → jumlah siswa bertambah sesuai data
- ✅ QR Code ter-generate otomatis untuk semua siswa baru
- ✅ Import gagal → error message jelas, tidak ada data corrupt
- ✅ Audit log mencatat import massal

### Check via Database:
```sql
-- Hitung siswa sebelum & sesudah
SELECT COUNT(*) as total_students FROM students;

-- Cek audit log import
SELECT * FROM audit_logs 
WHERE action = 'bulk_import' AND entity_type = 'student'
ORDER BY created_at DESC LIMIT 1;
```

---

## 7. Test Scenario 5: CRUD Data Wali/Orang Tua

**Tujuan:** Memastikan manajemen wali/orang tua terhubung dengan siswa.

### Langkah Testing:

1. Login sebagai admin
2. Navigasi: **Kesiswaan → Wali/Orang Tua → Tambah Wali**
3. Isi form:
   - Nama: `Rina Wijaya`
   - NIK: `3201234567890001`
   - No HP: `081234567893`
   - Email: `rina@example.com`
   - Alamat: `Jl. Anggrek No. 8`
   - Pilih Siswa: `Budi Santoso` (dari dropdown)
4. Simpan

### Expected Result:
- ✅ Data wali tersimpan
- ✅ Relasi wali-siswa terbentuk (tabel `student_parents`)
- ✅ Satu wali bisa linked ke multiple siswa (kakak-adik)

### Uji Link Multiple Siswa:
1. Edit wali `Rina Wijaya`
2. Tambah siswa lain (misal: adik kelas)
3. Simpan → verifikasi relasi banyak-ke-banyak

### Check via Database:
```sql
-- Cek relasi wali-siswa
SELECT w.nama_lengkap as wali, s.nama_lengkap as siswa
FROM parents w
JOIN student_parents sp ON w.id = sp.parent_id
JOIN students s ON sp.student_id = s.id
WHERE w.nama_lengkap = 'Rina Wijaya';
```

---

## 8. Test Scenario 6: Manajemen Rombel & Jurusan

**Tujuan:** Memastikan struktur kelas dan jurusan bisa dikelola.

### Langkah Testing:

#### A. Tambah Jurusan
1. Navigasi: **Kesiswaan → Jurusan → Tambah Jurusan**
2. Isi:
   - Kode: `IPA`
   - Nama: `Ilmu Pengetahuan Alam`
   - Aktif: ✓
3. Simpan

#### B. Tambah Rombel
1. Navigasi: **Kesiswaan → Rombel → Tambah Rombel**
2. Isi:
   - Nama: `X-IPA-1`
   - Tahun Ajaran: `2024/2025`
   - Semester: `Ganjil`
   - Jurusan: `IPA`
   - Wali Kelas: (pilih guru dari dropdown)
   - Kapasitas: `36`
3. Simpan

#### C. Assign Siswa ke Rombel
1. Buka detail rombel `X-IPA-1`
2. Klik **Tambah Siswa**
3. Pilih beberapa siswa → Simpan

### Expected Result:
- ✅ Jurusan dan rombel tersimpan
- ✅ Wali kelas ter-mapting
- ✅ Siswa ter-assign ke rombel
- ✅ Kapasitas rombel divalidasi (warning jika exceed)

### Check via Database:
```sql
-- Cek rombel + wali kelas
SELECT r.nama as rombel, g.nama_lengkap as wali_kelas
FROM rombels r
LEFT JOIN teachers g ON r.wali_kelas_id = g.id
WHERE r.nama = 'X-IPA-1';

-- Cek jumlah siswa per rombel
SELECT r.nama, COUNT(sr.student_id) as jumlah_siswa
FROM rombels r
LEFT JOIN student_rombels sr ON r.id = sr.rombel_id
GROUP BY r.id;
```

---

## 9. Test Scenario 7: Audit Trail

**Tujuan:** Memastikan semua aksi penting tercatat di audit log.

### Langkah Testing:

Lakukan berbagai aksi berikut sebagai admin:
1. Login/logout
2. Tambah siswa
3. Edit siswa
4. Delete siswa
5. Import Excel
6. Ubah role user
7. Assign permission

### Verifikasi Audit Log:
1. Navigasi: **Settings → Audit Logs**
2. Filter berdasarkan:
   - User
   - Entity type (student, role, dll)
   - Date range
   - Action type

### Expected Result:
- ✅ Semua aksi tercatat dengan detail:
  - Who (user_id, username)
  - What (entity_type, entity_id, action)
  - When (timestamp)
  - Details (old_value, new_value dalam JSON)
- ✅ Audit log tidak bisa diedit/delete (immutable)

### Check via Database:
```sql
-- Lihat 10 audit log terakhir
SELECT user_id, entity_type, action, details, created_at
FROM audit_logs
ORDER BY created_at DESC
LIMIT 10;

-- Count aksi per user
SELECT u.username, COUNT(a.id) as total_actions
FROM audit_logs a
JOIN users u ON a.user_id = u.id
GROUP BY u.id;
```

---

## 10. Test Scenario 8: RBAC Enforcement

**Tujuan:** Memastikan permission enforced di backend (bukan cuma UI).

### Langkah Testing:

#### A. Test Akses API Langsung (tanpa UI)
1. Login sebagai `guru` (role terbatas)
2. Coba akses endpoint admin via curl/browser:
   ```bash
   # Coba delete siswa (harus forbidden)
   curl -X DELETE http://localhost:8080/admin/students/1 \
     -H "Cookie: session_id=xxx"
   ```

#### B. Test Menu Visibility
1. Login sebagai `siswa`
2. Verifikasi menu admin/guru **tidak muncul**
3. Coba akses URL langsung (misal: `/admin/students`) → redirect 403

#### C. Test Permission Granular
1. Buat role custom (misal: `staff_akademik`)
2. Assign permission spesifik:
   - ✅ `students.view`
   - ✅ `students.edit`
   - ❌ `students.delete`
3. Login sebagai user dengan role tersebut
4. Verifikasi:
   - Bisa lihat daftar siswa
   - Bisa edit siswa
   - Tombol delete tidak muncul / akses ditolak

### Expected Result:
- ✅ Backend menolak akses tanpa permission (HTTP 403)
- ✅ UI menyesuaikan menu berdasarkan role
- ✅ Tidak ada privilege escalation

---

## 11. Load Testing (Opsional)

**Tujuan:** Memastikan performa saat banyak user akses bersamaan.

### Tools: Apache Bench (`ab`) atau k6

### Test Case: Login Concurrent Users

```bash
# Install ab (jika belum)
sudo apt-get install apache2-utils

# Simulasi 100 concurrent users, total 1000 requests
ab -n 1000 -c 100 -p login_payload.json -T application/json \
   http://localhost:8080/auth/login
```

**File `login_payload.json`:**
```json
{
  "username": "admin",
  "password": "admin123"
}
```

### Metrik yang Diperhatikan:
- Requests per second (minimal 50 req/s)
- Response time (p95 < 500ms)
- Error rate (< 1%)

### Expected Result:
- ✅ Response time halaman utama ≤ 2 detik
- ✅ Sistem stabil dengan 100 concurrent users
- ✅ Tidak ada crash atau timeout

---

## 12. Troubleshooting

### Masalah Umum & Solusi

| Masalah | Kemungkinan Penyebab | Solusi |
|---------|---------------------|--------|
| Login gagal | Password hash tidak match | Re-seed admin user, cek bcrypt cost |
| Import Excel error | Format file salah | Gunakan template resmi, cek ekstensi `.xlsx` |
| QR Code tidak muncul | Library GD tidak aktif | `sudo apt-get install php-gd` |
| Permission tidak berlaku | Cache role tidak clear | Clear session/cache, restart PHP-FPM |
| Audit log kosong | Trigger DB tidak jalan | Cek migration audit log, manual insert test |
| Slow query | Index missing | Tambah index di kolom foreign key |

### Command Berguna

```bash
# Tail log aplikasi
tail -f storage/logs/app.log

# Monitor query lambat
mysql -u root -p -e "SHOW PROCESSLIST;"

# Clear cache CodeIgniter
php spark cache:clear

# Reset session
mysql -u root -p syiar_gemilang -e "TRUNCATE sessions;"
```

---

## ✅ Checklist Final Testing

Sebelum declare Phase 1 DONE, pastikan semua ini ✅:

- [ ] Login/logout berfungsi untuk semua role
- [ ] CRUD siswa (manual + import) berjalan lancar
- [ ] CRUD wali/orang tua berfungsi
- [ ] Manajemen rombel & jurusan aktif
- [ ] RBAC enforced di backend
- [ ] Audit log mencatat semua aksi penting
- [ ] QR Code kartu pelajar ter-generate
- [ ] Validasi input bekerja (error message jelas)
- [ ] Performa response time < 2 detik
- [ ] Backup database berhasil

---

## 📞 Kontak Support

Jika menemukan bug atau issue saat testing:
- Catat langkah reproduce
- Screenshot error
- Attach log file (`storage/logs/app.log`)
- Kirim ke tim development

---

**Happy Testing! 🚀**
