# Entity Relationship Diagram

Sesuai `database/schema/ibms_schema.sql`. Semua tabel operasional membawa `company_id` (FK ke `companies`, NOT NULL) dan setiap query memfilter dengan `company_id` hasil verifikasi login. Kolom hanya yang penting ditampilkan.

```mermaid
erDiagram
    companies ||--o{ roles : has
    companies ||--o{ users : has
    roles ||--o{ users : "RESTRICT"
    roles ||--o{ role_permissions : "CASCADE"
    companies ||--o{ categories : has
    companies ||--o{ units : has
    categories ||--o{ products : "RESTRICT"
    units ||--o{ products : "RESTRICT"
    products ||--o{ stock_movements : "CASCADE"
    users ||--o{ stock_movements : "created_by SET NULL"
    suppliers ||--o{ purchase_orders : "RESTRICT"
    purchase_orders ||--o{ purchase_order_items : "CASCADE"
    products ||--o{ purchase_order_items : "RESTRICT"
    purchase_orders ||--o{ goods_receipts : "RESTRICT"
    goods_receipts ||--o{ goods_receipt_items : "CASCADE"
    purchase_order_items ||--o{ goods_receipt_items : "RESTRICT"
    products ||--o{ goods_receipt_items : "RESTRICT"
    customers ||--o{ sales : "RESTRICT"
    sales ||--o{ sales_items : "RESTRICT"
    products ||--o{ sales_items : "RESTRICT"
    sales ||--o{ payments : "RESTRICT"
    users ||--o| employees : "user_id SET NULL"
    employees ||--o{ attendances : "RESTRICT"
    employees ||--o{ payrolls : "RESTRICT"

    companies { bigint id PK
        varchar name }
    roles { bigint id PK
        bigint company_id FK
        varchar role_name "unik per company"
        tinyint is_owner }
    role_permissions { bigint id PK
        bigint role_id FK
        varchar module "unik per role"
        tinyint can_view
        tinyint can_create
        tinyint can_edit
        tinyint can_delete
        tinyint can_export }
    users { bigint id PK
        bigint company_id FK
        bigint role_id FK
        varchar username
        varchar password_hash
        varchar status }
    products { bigint id PK
        bigint company_id FK
        bigint category_id FK
        bigint unit_id FK
        decimal current_stock
        decimal average_cost }
    stock_movements { bigint id PK
        bigint company_id FK
        bigint product_id FK
        varchar movement_type
        decimal balance_qty }
    purchase_orders { bigint id PK
        bigint company_id FK
        bigint supplier_id FK
        varchar status }
    sales { bigint id PK
        bigint company_id FK
        bigint customer_id FK
        decimal grand_total
        decimal paid_amount
        varchar payment_status
        varchar status }
    payments { bigint id PK
        bigint company_id FK
        bigint sales_id FK
        decimal amount }
    employees { bigint id PK
        bigint company_id FK
        bigint user_id FK }
    attendances { bigint id PK
        bigint company_id FK
        bigint employee_id FK }
    payrolls { bigint id PK
        bigint company_id FK
        bigint employee_id FK
        decimal net_salary
        varchar status }
```
Tabel lain: `categories`, `units`, `suppliers`, `customers`, `purchase_order_items`, `goods_receipts`, `goods_receipt_items`, `sales_items` (semuanya punya `company_id`), `migrations`.
