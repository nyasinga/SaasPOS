-- ---------------------------------------------------------------------------
-- salejcreative_schema_patch.sql
-- ---------------------------------------------------------------------------
-- Ensures the salejcreative tenant schema matches the Laravel migrations run
-- in this codebase. Run inside the tenant database (salejcreative) after
-- taking a backup:
--     mysql -u <user> -p salejcreative < salejcreative_schema_patch.sql
-- ---------------------------------------------------------------------------

START TRANSACTION;

-- 1. general_settings: add margin/timezone + detail flags
ALTER TABLE `general_settings`
    ADD COLUMN IF NOT EXISTS `default_margin_value` DECIMAL(10,2) NOT NULL DEFAULT 25 AFTER `is_zatca`,
    ADD COLUMN IF NOT EXISTS `show_products_details_in_sales_table` TINYINT(1) NOT NULL DEFAULT 0 AFTER `default_margin_value`,
    ADD COLUMN IF NOT EXISTS `show_products_details_in_purchase_table` TINYINT(1) NOT NULL DEFAULT 0 AFTER `show_products_details_in_sales_table`,
    ADD COLUMN IF NOT EXISTS `timezone` VARCHAR(191) NULL AFTER `show_products_details_in_purchase_table`;

-- 2. products: add combo / production / recipe metadata
ALTER TABLE `products`
    ADD COLUMN IF NOT EXISTS `wastage_percent` VARCHAR(50) NOT NULL DEFAULT '0' AFTER `price`,
    ADD COLUMN IF NOT EXISTS `combo_unit_id` VARCHAR(191) NULL AFTER `wastage_percent`,
    ADD COLUMN IF NOT EXISTS `production_cost` VARCHAR(191) NOT NULL DEFAULT '0' AFTER `combo_unit_id`,
    ADD COLUMN IF NOT EXISTS `profit_margin` DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER `production_cost`,
    ADD COLUMN IF NOT EXISTS `is_recipe` BIGINT UNSIGNED NOT NULL DEFAULT 0 AFTER `profit_margin`;

-- 3. product_purchases: add margin + net unit selling price
ALTER TABLE `product_purchases`
    ADD COLUMN IF NOT EXISTS `net_unit_margin` DECIMAL(15,4) NOT NULL DEFAULT 0 AFTER `net_unit_cost`,
    ADD COLUMN IF NOT EXISTS `net_unit_price` DECIMAL(15,4) NOT NULL DEFAULT 0 AFTER `net_unit_margin`;

-- 4. discount_plans: persist plan type
ALTER TABLE `discount_plans`
    ADD COLUMN IF NOT EXISTS `type` ENUM('generic','limited') NOT NULL DEFAULT 'limited' AFTER `name`;

-- 5. invoice_settings: allow long header/footer blocks
ALTER TABLE `invoice_settings`
    MODIFY `header_text` TEXT NULL,
    MODIFY `footer_text` TEXT NULL;

-- 6. sales + purchases: soft-delete support
ALTER TABLE `sales`
    ADD COLUMN IF NOT EXISTS `deleted_by` INT UNSIGNED NULL AFTER `updated_at`,
    ADD COLUMN IF NOT EXISTS `deleted_at` TIMESTAMP NULL AFTER `deleted_by`,
    ADD INDEX IF NOT EXISTS `sales_deleted_at_index` (`deleted_at`);

ALTER TABLE `purchases`
    ADD COLUMN IF NOT EXISTS `deleted_by` INT UNSIGNED NULL AFTER `updated_at`,
    ADD COLUMN IF NOT EXISTS `deleted_at` TIMESTAMP NULL AFTER `deleted_by`,
    ADD INDEX IF NOT EXISTS `purchases_deleted_at_index` (`deleted_at`);

-- 7. reward_points: table introduced July 2025
CREATE TABLE IF NOT EXISTS `reward_points` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `reward_point_type` ENUM('manual','automatic') NOT NULL DEFAULT 'automatic',
    `points` DECIMAL(15,4) NOT NULL DEFAULT 0,
    `deducted_points` DECIMAL(15,4) NOT NULL DEFAULT 0,
    `note` VARCHAR(255) NULL,
    `expired_at` DATETIME NULL,
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `reward_points_customer_id_idx` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
*** End Patch

