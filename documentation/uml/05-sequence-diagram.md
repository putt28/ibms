# Sequence Diagram

## Login
```mermaid
sequenceDiagram
    actor U as User
    participant A as Auth
    participant DB
    U->>A: POST /login (username, password, CSRF)
    A->>DB: user + role + company
    A->>A: verifikasi hash; role milik company user
    A->>A: session regenerate, simpan identitas
    A-->>U: redirect /dashboard
```

## Request yang dilindungi izin
```mermaid
sequenceDiagram
    actor U as User
    participant F as AuthFilter
    participant P as PermissionFilter
    participant C as Controller
    participant DB
    U->>F: request /sales/cancel/12
    F->>DB: user aktif, company, role (setiap request)
    F->>F: Permission::boot
    F->>P: lanjut
    P->>P: can("sales","delete")?
    alt tidak punya izin
        P-->>U: 403 / redirect dashboard
    else punya izin
        P->>C: jalankan
        C->>DB: WHERE id=12 AND company_id = Tenant::id()
        C-->>U: hasil / tidak ditemukan bila milik company lain
    end
```

## Penerimaan barang
```mermaid
sequenceDiagram
    actor G as User Gudang
    participant P as Purchasing
    participant DB
    G->>P: POST /purchasing/receive/{po}
    P->>DB: BEGIN; SELECT PO FOR UPDATE (company_id)
    P->>DB: insert goods_receipt + items
    P->>DB: update products (stok, rata-rata biaya)
    P->>DB: insert stock_movements
    P->>DB: update status PO
    P->>DB: COMMIT
    P-->>G: sukses
```

## Penjualan dan pembayaran
```mermaid
sequenceDiagram
    actor S as User Sales
    participant C as Sales
    participant DB
    S->>C: POST /sales/store
    C->>DB: BEGIN; kunci produk milik company
    C->>DB: cek stok; insert sales + items; kurangi stok; movement
    C->>DB: COMMIT
    S->>C: POST /sales/payment/{id}
    C->>DB: cek sisa tagihan; insert payment; update status
    C-->>S: partial / paid
```
