-- Migration: Bổ sung cấp địa chỉ (2 cấp / 3 cấp) và tọa độ bản đồ cho bảng address
SET @col_level_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'address'
      AND COLUMN_NAME = 'AddressLevel'
);

SET @sql_level = IF(
    @col_level_exists = 0,
    'ALTER TABLE `address` ADD COLUMN `AddressLevel` ENUM(''2_level'', ''3_level'') NOT NULL DEFAULT ''3_level'' AFTER `Ward`',
    'SELECT ''Column AddressLevel already exists'' AS `MigrationMessage`'
);
PREPARE stmt_level FROM @sql_level;
EXECUTE stmt_level;
DEALLOCATE PREPARE stmt_level;

SET @col_lat_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'address'
      AND COLUMN_NAME = 'Latitude'
);

SET @sql_lat = IF(
    @col_lat_exists = 0,
    'ALTER TABLE `address` ADD COLUMN `Latitude` DECIMAL(10,7) NULL DEFAULT NULL AFTER `AddressLevel`',
    'SELECT ''Column Latitude already exists'' AS `MigrationMessage`'
);
PREPARE stmt_lat FROM @sql_lat;
EXECUTE stmt_lat;
DEALLOCATE PREPARE stmt_lat;

SET @col_lng_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'address'
      AND COLUMN_NAME = 'Longitude'
);

SET @sql_lng = IF(
    @col_lng_exists = 0,
    'ALTER TABLE `address` ADD COLUMN `Longitude` DECIMAL(10,7) NULL DEFAULT NULL AFTER `Latitude`',
    'SELECT ''Column Longitude already exists'' AS `MigrationMessage`'
);
PREPARE stmt_lng FROM @sql_lng;
EXECUTE stmt_lng;
DEALLOCATE PREPARE stmt_lng;
