# Data Demo IBMS

Data demo dibuat untuk **satu perusahaan terpisah**: `PT Demo Sejahtera (DEMO)`. Tidak pernah ditambahkan ke perusahaan lain dan tidak otomatis ke perusahaan baru. Perusahaan lama dan perusahaan yang Anda daftarkan tidak disentuh.

## Memasukkan data demo
```
php spark db:seed DemoDataSeeder
```
- Password akun demo (sama untuk semua) **ditampilkan sekali** di layar, atau tentukan sendiri: `set DEMO_PASSWORD=PasswordAnda123!` (PowerShell: `$env:DEMO_PASSWORD="PasswordAnda123!"`) sebelum menjalankan perintah.
- Aman dijalankan berulang: bila data demo sudah ada, seeder berkata "dilewati" dan tidak membuat duplikat.
- Seeder menolak berjalan jika `CI_ENVIRONMENT = production` (kecuali `DEMO_ALLOW_PRODUCTION=1`).
- Seeder membatalkan diri (dan membersihkan sisanya) bila terjadi error di tengah jalan.

Akun demo (login di halaman login): `demo_owner` (Owner), `demo_penjualan`, `demo_gudang`, `demo_keuangan`, `demo_hrd`, `demo_karyawan`. Role contoh (Staf Penjualan, Staf Gudang, Staf Keuangan, Staf HRD, Karyawan Self-Service) dibuat sebagai role kustom di perusahaan demo dan bisa diubah Owner. Tidak ada Super Admin/Admin/Employee bawaan.

## Isi data demo
| Modul | Isi |
|---|---|
| Kategori, Satuan | 5 kategori dan 6 satuan standar |
| Produk | 18 produk (kode PRD-DEMO-xxx), harga beli/jual, stok minimum |
| Supplier / Customer | 5 supplier, 10 customer |
| Pembelian | 14 PO: 10 diterima penuh, 1 diterima sebagian, 2 dipesan, 1 dibatalkan; penerimaan barang menambah stok dan menghitung biaya rata-rata tertimbang |
| Penjualan | 46 penjualan (lunas, sebagian, belum dibayar, 3 dibatalkan dengan stok dikembalikan), diskon, pembayaran tunai/transfer, ada cicilan |
| Inventory | riwayat mutasi stok lengkap (masuk, keluar, pembalikan, 1 penyesuaian stok) |
| Finance / Reports | dihitung dari penjualan, pembayaran, dan PO di atas (tidak ada angka statis) |
| Karyawan | 8 karyawan, 5 terhubung ke akun demo |
| Absensi | sekitar 3 bulan hari kerja (hadir, cuti, sakit, absen) |
| Payroll | 2 bulan lalu final, bulan berjalan draft |
| User dan Role | 6 akun, 5 role kustom + Owner |

Tanggal dibuat relatif terhadap hari Anda menjalankan seeder (sekitar 90 hari terakhir). Stok tidak pernah negatif dan total keuangan konsisten (diuji).

## Menghapus data demo
```
php spark demo:remove
```
Ketik `hapus demo` saat diminta (atau tambahkan `--yes`). Perintah ini hanya menghapus baris milik perusahaan bernama persis `PT Demo Sejahtera (DEMO)` (semua query memakai `company_id` perusahaan itu). Perintah ditolak jika nama perusahaan tidak cocok. Perusahaan lain tidak berubah (diuji dengan checksum).

## Catatan
- Dashboard bawaan aplikasi tidak memiliki komponen grafik; yang ada adalah kartu angka dan daftar terbaru, dan semuanya terisi dari database. Saya tidak menambah grafik karena itu fitur baru.
- Halaman daftar tidak punya kolom pencarian; filter yang ada hanya filter tanggal di laporan. Itu bagian dari aplikasi asli dan tidak diubah.
- Ini bukan data untuk produksi. Hapus sebelum dipakai sungguhan, atau jangan jalankan di database produksi.
