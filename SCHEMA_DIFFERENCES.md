# Schema Differences: Backup SQL vs Migrations

This document compares the schema structure in `joskithbackup.sql` with the expected schema from Laravel migrations.

## Summary

The backup database is missing several columns that should be added by recent migrations. These need to be added to match the current application schema.

---

## 1. `general_settings` Table

### Missing Columns in Backup:

| Column Name | Migration File | Type | Default | Notes |
|------------|----------------|------|---------|-------|
| `default_margin_value` | `2025_08_17_222302_add_default_margin_value_to_general_settings_table.php` | `decimal` | `25` | Default margin value for products |
| `show_products_details_in_sales_table` | `2025_08_14_095517_add_column_show_product_details_in_salse_and_purchase_list_to_general_settings_table.php` | `tinyInteger` | `0` | Show product details in sales table |
| `show_products_details_in_purchase_table` | `2025_08_14_095517_add_column_show_product_details_in_salse_and_purchase_list_to_general_settings_table.php` | `tinyInteger` | `0` | Show product details in purchase table |
| `timezone` | `2025_08_19_120849_add_timezone_to_general_settings_table.php` | `string` | `NULL` | Timezone setting |

### SQL to Add Missing Columns:

```sql
ALTER TABLE `general_settings`
    ADD COLUMN `default_margin_value` DECIMAL(10,2) DEFAULT 25 AFTER `is_zatca`,
    ADD COLUMN `show_products_details_in_sales_table` TINYINT(1) DEFAULT 0,
    ADD COLUMN `show_products_details_in_purchase_table` TINYINT(1) DEFAULT 0,
    ADD COLUMN `timezone` VARCHAR(255) NULL;
```

---

## 2. `products` Table

### Missing Columns in Backup:

| Column Name | Migration File | Type | Default | Notes |
|------------|----------------|------|---------|-------|
| `wastage_percent` | `2025_07_15_152647_add_combo_wastage_percent_product_unit_production_cost__to_products_table.php` | `string` | `0` | Wastage percentage |
| `combo_unit_id` | `2025_07_15_152647_add_combo_wastage_percent_product_unit_production_cost__to_products_table.php` | `string` | `NULL` | Combo unit ID |
| `production_cost` | `2025_07_15_152647_add_combo_wastage_percent_product_unit_production_cost__to_products_table.php` | `string` | `0` | Production cost |
| `profit_margin` | `2025_08_17_121821_add_profit_margin_to_products_table.php` | `decimal` | `0` | Profit margin (after `price` column) |
| `is_recipe` | `2025_07_17_130815_add_column_is_recipe_to_products_table.php` | `unsignedBigInteger` | `0` | Recipe flag |

### SQL to Add Missing Columns:

```sql
ALTER TABLE `products`
    ADD COLUMN `wastage_percent` VARCHAR(255) DEFAULT '0',
    ADD COLUMN `combo_unit_id` VARCHAR(255) NULL,
    ADD COLUMN `production_cost` VARCHAR(255) DEFAULT '0',
    ADD COLUMN `profit_margin` DECIMAL(10,2) DEFAULT 0 AFTER `price`,
    ADD COLUMN `is_recipe` INT UNSIGNED DEFAULT 0;
```

---

## 3. `product_purchases` Table

### Missing Columns in Backup:

| Column Name | Migration File | Type | Default | Notes |
|------------|----------------|------|---------|-------|
| `net_unit_margin` | `2025_08_19_105100_add_margin_price_to_product_purchases_table.php` | `decimal` | `0` | Net unit margin (after `net_unit_cost`) |
| `net_unit_price` | `2025_08_19_105100_add_margin_price_to_product_purchases_table.php` | `decimal` | `0` | Net unit price (after `net_unit_margin`) |

**Note:** `return_qty` column exists in backup (line 1831), so that migration was already applied.

### SQL to Add Missing Columns:

```sql
ALTER TABLE `product_purchases`
    ADD COLUMN `net_unit_margin` DECIMAL(10,2) DEFAULT 0 AFTER `net_unit_cost`,
    ADD COLUMN `net_unit_price` DECIMAL(10,2) DEFAULT 0 AFTER `net_unit_margin`;
```

---

## 4. `sales` Table

### Missing Columns in Backup:

| Column Name | Migration File | Type | Default | Notes |
|------------|----------------|------|---------|-------|
| `deleted_at` | `2025_07_14_104219_add_deleted_by_and_softdeletes_to_sales_table.php` | `timestamp` | `NULL` | Soft delete timestamp |
| `deleted_by` | `2025_07_14_104219_add_deleted_by_and_softdeletes_to_sales_table.php` | `unsignedInteger` | `NULL` | User who deleted the record |

### SQL to Add Missing Columns:

```sql
ALTER TABLE `sales`
    ADD COLUMN `deleted_by` INT UNSIGNED NULL AFTER `updated_at`,
    ADD COLUMN `deleted_at` TIMESTAMP NULL;
```

---

## 5. `purchases` Table

### Missing Columns in Backup:

Based on migration `2025_07_14_104047_add_deleted_by_and_softdeletes_to_purchases_table.php`, the `purchases` table should also have:

| Column Name | Migration File | Type | Default | Notes |
|------------|----------------|------|---------|-------|
| `deleted_at` | `2025_07_14_104047_add_deleted_by_and_softdeletes_to_purchases_table.php` | `timestamp` | `NULL` | Soft delete timestamp |
| `deleted_by` | `2025_07_14_104047_add_deleted_by_and_softdeletes_to_purchases_table.php` | `unsignedInteger` | `NULL` | User who deleted the record |

### SQL to Add Missing Columns:

```sql
ALTER TABLE `purchases`
    ADD COLUMN `deleted_by` INT UNSIGNED NULL AFTER `updated_at`,
    ADD COLUMN `deleted_at` TIMESTAMP NULL;
```

---

## Complete SQL Script to Fix All Differences

```sql
-- Fix general_settings table
ALTER TABLE `general_settings`
    ADD COLUMN `default_margin_value` DECIMAL(10,2) DEFAULT 25 AFTER `is_zatca`,
    ADD COLUMN `show_products_details_in_sales_table` TINYINT(1) DEFAULT 0,
    ADD COLUMN `show_products_details_in_purchase_table` TINYINT(1) DEFAULT 0,
    ADD COLUMN `timezone` VARCHAR(255) NULL;

-- Fix products table
ALTER TABLE `products`
    ADD COLUMN `wastage_percent` VARCHAR(255) DEFAULT '0',
    ADD COLUMN `combo_unit_id` VARCHAR(255) NULL,
    ADD COLUMN `production_cost` VARCHAR(255) DEFAULT '0',
    ADD COLUMN `profit_margin` DECIMAL(10,2) DEFAULT 0 AFTER `price`,
    ADD COLUMN `is_recipe` INT UNSIGNED DEFAULT 0;

-- Fix product_purchases table
ALTER TABLE `product_purchases`
    ADD COLUMN `net_unit_margin` DECIMAL(10,2) DEFAULT 0 AFTER `net_unit_cost`,
    ADD COLUMN `net_unit_price` DECIMAL(10,2) DEFAULT 0 AFTER `net_unit_margin`;

-- Fix sales table
ALTER TABLE `sales`
    ADD COLUMN `deleted_by` INT UNSIGNED NULL AFTER `updated_at`,
    ADD COLUMN `deleted_at` TIMESTAMP NULL;

-- Fix purchases table
ALTER TABLE `purchases`
    ADD COLUMN `deleted_by` INT UNSIGNED NULL AFTER `updated_at`,
    ADD COLUMN `deleted_at` TIMESTAMP NULL;
```

---

## How to Apply

### Option 1: Run Migrations (Recommended)
```bash
php artisan migrate
```

### Option 2: Run SQL Manually
Connect to your database and run the SQL script above.

### Option 3: For Multi-Tenant Setup
If using Tenancy for Laravel:
```bash
php artisan tenancy:run --artisan="migrate"
```

Or for a specific tenant:
```bash
php artisan tenancy:run --tenants=joskith --artisan="migrate"
```

---

## Notes

- The backup appears to be from before these migrations were applied
- These columns are required for the application to function correctly
- Missing columns will cause errors when the application tries to update records
- The `return_qty` column in `product_purchases` already exists in the backup, so that migration was applied

