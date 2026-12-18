> **DIGANTI**: dokumen ini sudah usang (menjelaskan migrasi lama yang memindahkan semua data ke satu perusahaan). Lihat `documentation/INSTALLATION.md` dan `documentation/BUG_REPORT.md`.

# IBMS – Multi-Tenant Update

## Tujuan
Setiap registrasi Owner membuat perusahaan baru dengan ruang data operasional sendiri. Data perusahaan lama dipertahankan dan tidak dihapus. Owner baru memulai tanpa produk, kategori, satuan, supplier, pelanggan, transaksi, karyawan, absensi, maupun payroll milik perusahaan lain.

## File penting yang diperbarui
- Migration `app/Database/Migrations/2026-12-08-000001_AddCompanyTenantIsolation.php`
- Registrasi dan login Owner
- Users dan Employees
- Inventory, Products, Categories, Units, Stock Adjustment
- Suppliers dan Purchasing
- Sales, Customers, Finance, Reports
- Attendance, Employee Attendance, Payroll, Dashboard
- Model-model yang menyimpan `company_id`

## Langkah pemasangan
1. **Backup database `ibms_db` terlebih dahulu** melalui phpMyAdmin → Export.
2. Ekstrak ZIP ini dan salin folder project `ibms` ke lokasi project lokal, atau salin file yang berubah ke project yang sedang digunakan.
3. Pastikan `.env` tetap menggunakan konfigurasi database lokal milikmu.
4. Jalankan dari terminal pada folder project:
   ```bash
   php spark migrate
   ```
5. Logout lalu login kembali. Session login sekarang menyimpan `company_id` dan nama perusahaan.
6. Login sebagai Owner lama: data lama tetap berada di perusahaan lama.
7. Daftarkan Owner baru: perusahaan baru dibuat, dan modul operasionalnya akan kosong.
8. Untuk membuat karyawan yang dapat login: Owner buka User Management, buat akun dengan role **Karyawan**, lalu buka Employees Management dan hubungkan akun tersebut ke data karyawan. Karyawan tanpa akun login juga dapat dibuat jika form mengizinkannya.

## Cara kerja migrasi
- Kolom `company_id` ditambahkan ke tabel tenant yang belum memilikinya.
- Data lama yang belum memiliki perusahaan dipetakan ke perusahaan lama (atau perusahaan yang sudah terhubung ke akun lama).
- Data anak seperti detail penjualan, pembayaran, detail pembelian, penerimaan barang, absensi, dan payroll mewarisi perusahaan dari data induknya.
- Kode unik bisnis diubah menjadi unik per perusahaan bila indeks lama tersedia.
- Migrasi tidak menghapus data lama. `down()` sengaja tidak menghapus kolom tenant agar informasi kepemilikan tidak hilang.

## Pengujian setelah migrasi
- Daftarkan Owner kedua dan pastikan Products, Categories, Units, Suppliers, Customers, Sales, Employees, Attendance, dan Payroll kosong.
- Buat kategori, satuan, produk, supplier, dan customer dari Owner kedua.
- Buat akun role Karyawan, lalu buat data Employee dan hubungkan akunnya.
- Login sebagai Owner lama dan pastikan data lamanya masih ada.
- Coba buka ID detail/invoice/PO milik perusahaan lain; akses harus ditolak atau data tidak ditemukan.

## Catatan penting
- Backup database wajib dilakukan sebelum migrasi.
- Migrasi ini ditulis berdasarkan struktur kode dan migration yang disertakan dalam ZIP. Database lokal pengguna tidak dapat dijalankan atau diverifikasi dari sini.
- Jika database memiliki beberapa perusahaan lama dengan record `company_id` NULL, periksa dan petakan data NULL secara manual sebelum migrasi. Backfill otomatis ditujukan untuk skenario instalasi lama satu perusahaan.
- Jangan menghapus data lama untuk membuat Owner baru kosong. Pemisahan dilakukan dengan `company_id`, bukan dengan mengosongkan tabel.
- Jalankan pengujian alur transaksi dan stok di database salinan sebelum dipakai pada data operasional.
