# Laporan Bug — sebelum dan sesudah

| # | Temuan (sebelum) | Perbaikan (sesudah) | Berkas |
|---|---|---|---|
| 1 | Migrasi tenant lama memberikan SEMUA data lama + akun Owner ke perusahaan pertama yang punya user (terbukti pada salinan DB) | Data tanpa company_id masuk ke perusahaan "Perusahaan Lama"; anak mewarisi dari induk; baris yang sudah bertanda tidak disentuh | Migrations/2026-12-08-… |
| 2 | Owner lama (company_id NULL) tidak bisa login | Owner lama dipetakan ke perusahaannya + role Owner | Migrations/2026-12-17-…, Auth.php |
| 3 | Users: Owner perusahaan B dapat melihat/ubah/reset user perusahaan A | Semua query dibatasi `Tenant::id()`, company_id dipaksa di server | Users.php |
| 4 | Finance, Reports, StockAdjustment, Attendance, Payroll tanpa filter company (Payroll::generate memproses karyawan semua perusahaan) | Filter company di semua query/JOIN/insert/update/delete | Finance, Reports, StockAdjustment, Attendance, EmployeeAttendance, Payroll |
| 5 | Role global tetap (Owner/Admin/HRD/…) berbasis nama | Role per perusahaan + matriks izin per modul, dicek di backend dan route | Roles.php, Permission.php, PermissionFilter, Routes.php |
| 6 | CSRF tidak aktif (filter terkomentar) | CSRF global + secureheaders; POST tanpa token = 403 | Config/Filters.php |
| 7 | Tabel anak (items, payments, movements) tanpa company_id saat insert | company_id ikut disimpan; kolom NOT NULL + FK | Purchasing, Sales, models |
| 8 | Stok awal produk gagal disimpan (movement tanpa company_id → rollback, ditemukan oleh tes) | company_id ditambahkan | Products.php |
| 9 | FK berbahaya: hapus role menghapus user (CASCADE) | RESTRICT; created_by SET NULL | Migrations/2026-12-17-… |
| 10 | Route export stok mengarah ke method yang tidak ada | Export Excel/PDF dibuat, tombol dibatasi izin export | Inventory.php, stock_report.php |
| 11 | Dashboard karyawan menaut ke halaman admin attendance | Menaut ke `attendance/me` dan tombol dibatasi izin | dashboard/employee.php |
| 12 | Tombol aksi tampil untuk semua | Tombol dibatasi `can()` di view daftar (keamanan tetap di server) | views |
| 13 | Migrasi bawaan tidak membuat customers/sales/employees/dll (instalasi baru mustahil) | `database/schema/ibms_schema.sql` | database/schema |
| 14 | Registrasi tidak membuat role/izin | `CompanyProvisioner` dalam satu transaksi | CompanyProvisioner.php |

## Tambahan: data demo
Lihat `DEMO_DATA.md` (seeder `DemoDataSeeder`, perintah `demo:remove`, tes di `tests/e2e/test_06_demo_data.py`).

## Keterbatasan yang diketahui
- Tidak ada tabel pembayaran pembelian/biaya; Finance dihitung dari penjualan, PO dan pembayaran.
- Role global lama tetap ada di tabel `roles` dengan company_id NULL (tidak dipakai).
- Form role: pengguna non-Owner tidak dapat mencentang izin yang tidak ia miliki (kotak dinonaktifkan), sehingga mengedit role yang punya izin lebih luas darinya akan menolak/menghilangkan izin tersebut.
- Belum ada pembatasan percobaan login (rate limiting).
- Pengujian dijalankan di PHP built-in server + MariaDB 10.11 lokal, bukan di lingkungan produksi. Tes UI hanya memeriksa HTML (bukan render browser/responsif visual).
- Uji transaksi pada data lama dilakukan di salinan uji, bukan di database Anda.
