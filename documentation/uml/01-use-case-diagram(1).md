# Use Case Diagram

Hanya ada dua aktor. Tidak ada Super Admin, Admin bawaan atau Employee bawaan. Role selain Owner dibuat sendiri oleh Owner; kemampuannya = matriks izin (View/Create/Edit/Delete/Export per modul).

```mermaid
flowchart LR
    Owner([Owner])
    User([User dengan Role Kustom])

    subgraph Perusahaan_sendiri[Sistem IBMS - dibatasi ke company_id milik sendiri]
        UC1(Registrasi perusahaan + akun Owner)
        UC2(Login / Logout)
        UC3(Kelola user)
        UC4(Kelola role dan izin)
        UC5(Dashboard sesuai izin)
        UC6(Inventory, kategori, satuan, penyesuaian stok)
        UC7(Supplier dan Pembelian + penerimaan barang)
        UC8(Pelanggan dan Penjualan + pembayaran + pembatalan)
        UC9(Finance dan Laporan + export)
        UC10(Karyawan, Absensi, Payroll)
        UC11(Absensi saya dan Slip gaji saya)
    end

    Owner --> UC1
    Owner --> UC2
    Owner --> UC3
    Owner --> UC4
    Owner --> UC5
    Owner --> UC6
    Owner --> UC7
    Owner --> UC8
    Owner --> UC9
    Owner --> UC10
    Owner --> UC11
    User --> UC2
    User -. "hanya jika diberi izin" .-> UC3
    User -. "hanya jika diberi izin" .-> UC4
    User -. "hanya jika diberi izin" .-> UC5
    User -. "hanya jika diberi izin" .-> UC6
    User -. "hanya jika diberi izin" .-> UC7
    User -. "hanya jika diberi izin" .-> UC8
    User -. "hanya jika diberi izin" .-> UC9
    User -. "hanya jika diberi izin" .-> UC10
    User -. "hanya jika diberi izin" .-> UC11
```

Catatan: User tidak dapat memberi izin yang tidak ia miliki, tidak dapat memberi role Owner, tidak dapat mengubah akun Owner dan tidak dapat mengubah rolenya sendiri.
