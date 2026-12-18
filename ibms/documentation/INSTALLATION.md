# IBMS — Instalasi, Konfigurasi, Menjalankan

Kebutuhan: PHP 8.3 (ext intl, mbstring, mysqlnd, gd, zip), MariaDB/MySQL, Composer (folder `vendor/` sudah disertakan).

## 1. Database
Pilih salah satu:

**A. Data lama dipertahankan (upgrade, yang Anda pakai sekarang)**
1. Backup dulu: `mysqldump -uroot ibms_db > backup_ibms_db.sql`
2. Pakai database `ibms_db` yang sudah ada, lalu `php spark migrate`.
   Migrasi bersifat aman: tidak menghapus/TRUNCATE data. Baris lama tanpa `company_id` dipindahkan ke satu perusahaan khusus **"Perusahaan Lama"** (hanya jika ada baris NULL); baris yang sudah punya `company_id` tidak disentuh. Role lama (Admin Gudang, Keuangan, HRD, Karyawan) di-clone per perusahaan dengan izin setara; pemilik lama (Owner) menjadi Owner "Perusahaan Lama".

**B. Instalasi baru (kosong)**
1. `mysql -uroot -e "CREATE DATABASE ibms_db CHARACTER SET utf8mb4"`
2. `mysql -uroot ibms_db < database/schema/ibms_schema.sql` (struktur lengkap + catatan migrasi; migrasi bawaan proyek tidak membuat tabel customers/sales/employees/payroll dll, karena itu skema ini disediakan).
3. `php spark migrate` (tidak ada yang tertunda).

## 2. Konfigurasi `.env`
```
CI_ENVIRONMENT = development      # production di server nyata
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = ibms_db
database.default.username = root
database.default.password =
```
Di produksi: `CI_ENVIRONMENT=production`, user DB khusus (bukan root), HTTPS, dan web root diarahkan ke `public/`.

## 3. Menjalankan
`php spark serve --port 8080` lalu buka `http://localhost:8080/`.

## 4. Membuat perusahaan, Owner, role, user
- **Perusahaan + Owner**: halaman `/register` (satu transaksi: company, role Owner + semua izin, akun Owner, 5 kategori + 6 satuan standar; data operasional mulai 0).
- **Role kustom**: login sebagai Owner → menu *Roles* → tambah role, centang izin per modul (View/Create/Edit/Delete/Export).
- **User**: menu *Users* → pilih role milik perusahaan sendiri.
- Tidak ada Super Admin/Admin/Employee bawaan. Role Owner tidak bisa diubah/dihapus; Owner terakhir tidak bisa dinonaktifkan.

## 5. Izin
Modul: dashboard, inventory, categories, units, suppliers, purchasing, customers, sales, finance, reports, employees, attendance, my_attendance, payroll, payslip, users, roles. Izin dibaca dari database pada setiap request (perubahan langsung berlaku) dan diperiksa di server termasuk akses URL langsung/POST.

## 6. Pengujian otomatis
`tests/e2e/run_all.sh` — membuat DB uji `ibms_e2e` dari salinan dump asli (password semua user di salinan uji diset `Test12345!`, database asli tidak disentuh), menjalankan server dan 5 berkas tes. Hasil: `documentation/testing/e2e-results.md`.
