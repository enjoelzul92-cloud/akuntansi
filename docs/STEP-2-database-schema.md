# Step 2 - Draft Skema Database (MariaDB)

Dokumen ini adalah draft awal agar kita bisa review bersama secara bertahap.
Fokusnya: modul inti manufaktur + akuntansi dasar.

## 1) Master Data

### `companies`
- `id` (PK)
- `name`
- `address`
- `phone`
- `email`
- `created_at`, `updated_at`

### `roles`
- `id` (PK)
- `name` (Admin/Accountant/Sales/Purchasing/Warehouse/Production)
- `created_at`, `updated_at`

### `users`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `role_id` (FK -> roles.id)
- `name`
- `email` (unique per company)
- `password_hash`
- `is_active`
- `created_at`, `updated_at`

### `contacts`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `type` (customer/supplier/other)
- `name`
- `phone`
- `email`
- `address`
- `created_at`, `updated_at`

### `products`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `sku` (unique per company)
- `name`
- `type` (raw_material/wip/finished_goods)
- `uom` (unit of measure)
- `cost_method` (fifo/average)
- `created_at`, `updated_at`

## 2) Akuntansi Dasar

### `accounts`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `code` (unique per company)
- `name`
- `type` (asset/liability/equity/revenue/expense)
- `parent_id` (nullable, FK -> accounts.id)
- `is_active`
- `created_at`, `updated_at`

### `journal_entries`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `entry_date`
- `reference`
- `description`
- `created_by` (FK -> users.id)
- `created_at`, `updated_at`

### `journal_lines`
- `id` (PK)
- `journal_entry_id` (FK -> journal_entries.id)
- `account_id` (FK -> accounts.id)
- `debit`
- `credit`
- `memo`

## 3) Penjualan

### `sales_orders`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `contact_id` (FK -> contacts.id)
- `order_date`
- `status` (draft/confirmed/shipped/invoiced/closed)
- `created_by` (FK -> users.id)
- `created_at`, `updated_at`

### `sales_order_lines`
- `id` (PK)
- `sales_order_id` (FK -> sales_orders.id)
- `product_id` (FK -> products.id)
- `qty`
- `price`
- `total`

### `sales_invoices`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `contact_id` (FK -> contacts.id)
- `invoice_date`
- `status` (draft/posted/paid/void)
- `created_by` (FK -> users.id)
- `created_at`, `updated_at`

### `sales_invoice_lines`
- `id` (PK)
- `sales_invoice_id` (FK -> sales_invoices.id)
- `product_id` (FK -> products.id)
- `qty`
- `price`
- `total`

### `sales_deliveries`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `sales_order_id` (FK -> sales_orders.id)
- `delivery_date`
- `status` (draft/confirmed/delivered)
- `created_by` (FK -> users.id)
- `created_at`, `updated_at`

## 4) Pembelian

### `purchase_orders`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `contact_id` (FK -> contacts.id)
- `order_date`
- `status` (draft/confirmed/received/billed/closed)
- `created_by` (FK -> users.id)
- `created_at`, `updated_at`

### `purchase_order_lines`
- `id` (PK)
- `purchase_order_id` (FK -> purchase_orders.id)
- `product_id` (FK -> products.id)
- `qty`
- `price`
- `total`

### `purchase_invoices`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `contact_id` (FK -> contacts.id)
- `invoice_date`
- `status` (draft/posted/paid/void)
- `created_by` (FK -> users.id)
- `created_at`, `updated_at`

### `purchase_invoice_lines`
- `id` (PK)
- `purchase_invoice_id` (FK -> purchase_invoices.id)
- `product_id` (FK -> products.id)
- `qty`
- `price`
- `total`

### `purchase_deliveries`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `purchase_order_id` (FK -> purchase_orders.id)
- `delivery_date`
- `status` (draft/confirmed/received)
- `created_by` (FK -> users.id)
- `created_at`, `updated_at`

## 5) Produksi & Inventory (Draft Minimal)

### `production_orders`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `product_id` (FK -> products.id) -- barang jadi
- `planned_qty`
- `status` (draft/released/in_progress/done)
- `start_date`
- `end_date`
- `created_by` (FK -> users.id)
- `created_at`, `updated_at`

### `inventory_movements`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `product_id` (FK -> products.id)
- `movement_date`
- `type` (in/out/adjustment)
- `qty`
- `reference`
- `created_by` (FK -> users.id)
- `created_at`, `updated_at`

## 6) Aset Tetap (Draft Minimal)

### `fixed_assets`
- `id` (PK)
- `company_id` (FK -> companies.id)
- `name`
- `purchase_date`
- `purchase_cost`
- `useful_life_months`
- `salvage_value`
- `status` (active/sold)
- `created_at`, `updated_at`

### `fixed_asset_depreciations`
- `id` (PK)
- `fixed_asset_id` (FK -> fixed_assets.id)
- `period_date`
- `amount`
- `created_at`

---

## Langkah Selanjutnya
1. Review draft ini bersama.
2. Kita pilih 3-5 tabel inti untuk dibuat SQL migrasi awal.
3. Bangun halaman UI sederhana untuk satu modul (misal: Produk) terlebih dulu.
