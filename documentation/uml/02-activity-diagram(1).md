# Activity Diagram

## Registrasi perusahaan (satu transaksi DB)
```mermaid
flowchart TD
    A([Isi form registrasi]) --> B{Validasi + CSRF}
    B -- gagal --> A
    B -- ok --> C[BEGIN TRANSACTION]
    C --> D[Insert companies]
    D --> E[Insert role Owner is_owner=1 + semua izin]
    E --> F[Insert user Owner, password di-hash]
    F --> G[Seed 5 kategori dan 6 satuan]
    G --> H{Semua berhasil?}
    H -- tidak --> I[ROLLBACK] --> A
    H -- ya --> J[COMMIT] --> K([Login; data operasional kosong])
```

## Login dan otorisasi setiap request
```mermaid
flowchart TD
    A([Request]) --> B{CSRF valid?}
    B -- tidak --> X[403]
    B -- ya --> C{Session ada?}
    C -- tidak --> L[Redirect login]
    C -- ya --> D[Muat user, company, role dari DB]
    D --> E{User aktif dan role milik company yang sama?}
    E -- tidak --> L
    E -- ya --> F{Owner?}
    F -- ya --> G[Izinkan dalam company sendiri]
    F -- tidak --> H{Izin modul.aksi ada?}
    H -- tidak --> Y[403 / redirect dashboard]
    H -- ya --> G
    G --> Z[Query selalu memakai Tenant::id]
```

## Pembelian -> stok
```mermaid
flowchart TD
    A([Buat PO]) --> B[PO status ordered + item]
    B --> C([Terima barang])
    C --> D{Qty tidak melebihi sisa?}
    D -- tidak --> E[Tolak]
    D -- ya --> F[BEGIN; kunci PO]
    F --> G[Catat goods receipt + item]
    G --> H[Tambah stok, hitung rata-rata tertimbang]
    H --> I[Catat stock_movements]
    I --> J[Status PO partially_received / received]
    J --> K[COMMIT]
```

## Penjualan -> stok -> pembayaran
```mermaid
flowchart TD
    A([Buat penjualan]) --> B{Stok cukup dan diskon valid?}
    B -- tidak --> X[Tolak]
    B -- ya --> C[BEGIN; kunci produk]
    C --> D[Insert sales + items]
    D --> E[Kurangi stok + catat movement]
    E --> F[COMMIT]
    F --> G([Pembayaran])
    G --> H{Jumlah <= sisa tagihan?}
    H -- tidak --> Y[Tolak]
    H -- ya --> I[Insert payments; status partial/paid]
    F --> J([Pembatalan; izin sales.delete])
    J --> K{Sudah ada pembayaran / sudah batal?}
    K -- ya --> Z[Tolak]
    K -- tidak --> L[Kembalikan stok sekali + movement balik]
```
