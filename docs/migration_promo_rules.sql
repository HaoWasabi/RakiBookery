-- ============================================================
-- Migration: bổ sung quy tắc khuyến mãi (MySQL 8.0 / RDS)
-- Yêu cầu: đã có bảng `promo`, `order`, `user`
--          (xem bookstoredb.sql hoặc migration_promo_and_order.sql).
-- Schema khớp với DB local mà code khuyến mãi đã được test.
-- Chạy lặp lại nhiều lần an toàn: cột/bảng đã có thì bỏ qua.
-- File KHÔNG có lệnh USE: chọn database khi chạy, ví dụ
--   mysql -h <rds-endpoint> -u <user> -p bookstoredb < migration_promo_rules.sql
--
-- Thêm vào `promo`: Type, Scope, ExpiryDate, UsageLimit,
--                   UsedCount, MilestoneAmount,
--                   DiscountType, MaxDiscount, MinOrderAmount,
--                   StartDate, PerUserLimit, Version
-- Nới `Discounted` từ DECIMAL(5,2) lên DECIMAL(15,2).
-- UsedCount không tính đơn đã hủy.
-- Tạo bảng `user_promo` (mã gán cho từng người dùng).
-- ============================================================

-- 1. Type
SET @col_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'Type'
);
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `Type` ENUM(''manual'',''auto_milestone'') NOT NULL DEFAULT ''manual'' AFTER `Status`',
    'SELECT ''Column promo.Type already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

-- 2. Scope
SET @col_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'Scope'
);
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `Scope` ENUM(''public'',''personal'') NOT NULL DEFAULT ''public'' AFTER `Type`',
    'SELECT ''Column promo.Scope already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

-- 3. ExpiryDate: NULL = không hết hạn
SET @col_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'ExpiryDate'
);
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `ExpiryDate` DATE NULL DEFAULT NULL AFTER `Scope`',
    'SELECT ''Column promo.ExpiryDate already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

-- 4. UsageLimit: NULL = không giới hạn lượt dùng
SET @col_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'UsageLimit'
);
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `UsageLimit` INT NULL DEFAULT NULL AFTER `ExpiryDate`',
    'SELECT ''Column promo.UsageLimit already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

-- 5. UsedCount: số lần mã đã được dùng.
--    Chỉ điền lại từ lịch sử đơn hàng ngay lúc cột vừa được tạo.
SET @usedcount_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'UsedCount'
);
SET @migration_sql = IF(@usedcount_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `UsedCount` INT NOT NULL DEFAULT 0 AFTER `UsageLimit`',
    'SELECT ''Column promo.UsedCount already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @migration_sql = IF(@usedcount_exists = 0,
    'UPDATE `promo` p SET p.`UsedCount` = (SELECT COUNT(*) FROM `order` o WHERE o.`PromoID` = p.`PromoID` AND o.`Status` <> ''canceled'') WHERE p.`PromoID` > 0',
    'SELECT ''promo.UsedCount backfill skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

-- 6. MilestoneAmount: mốc chi tiêu (VND) để tự động tặng mã auto_milestone
SET @col_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'MilestoneAmount'
);
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `MilestoneAmount` DECIMAL(15,2) NULL DEFAULT NULL AFTER `UsedCount`',
    'SELECT ''Column promo.MilestoneAmount already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

-- 6b. Cột cho loại giảm, giới hạn và phiên bản (đợt 2).
--     Mỗi cột chỉ thêm khi chưa có.
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'DiscountType');
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `DiscountType` ENUM(''percent'',''fixed'') NOT NULL DEFAULT ''percent'' COMMENT ''percent: Discounted là %; fixed: Discounted là số tiền (VND)'' AFTER `Discounted`',
    'SELECT ''Column promo.DiscountType already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql; EXECUTE migration_stmt; DEALLOCATE PREPARE migration_stmt;

-- Discounted ban đầu là DECIMAL(5,2), chỉ chứa tối đa 999.99: nới ra để chứa số tiền cố định.
SET @col_precision = (SELECT NUMERIC_PRECISION FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'Discounted');
SET @migration_sql = IF(@col_precision < 15,
    'ALTER TABLE `promo` MODIFY COLUMN `Discounted` DECIMAL(15,2) NOT NULL COMMENT ''% giảm (1-100) hoặc số tiền giảm, tùy DiscountType''',
    'SELECT ''Column promo.Discounted already widened; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql; EXECUTE migration_stmt; DEALLOCATE PREPARE migration_stmt;

SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'MaxDiscount');
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `MaxDiscount` DECIMAL(15,2) NULL DEFAULT NULL COMMENT ''Giảm tối đa (VND) cho mã %; NULL = không giới hạn'' AFTER `DiscountType`',
    'SELECT ''Column promo.MaxDiscount already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql; EXECUTE migration_stmt; DEALLOCATE PREPARE migration_stmt;

SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'MinOrderAmount');
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `MinOrderAmount` DECIMAL(15,2) NULL DEFAULT NULL COMMENT ''Giá trị đơn tối thiểu (VND); NULL = không yêu cầu'' AFTER `MaxDiscount`',
    'SELECT ''Column promo.MinOrderAmount already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql; EXECUTE migration_stmt; DEALLOCATE PREPARE migration_stmt;

SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'StartDate');
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `StartDate` DATE NULL DEFAULT NULL COMMENT ''Ngày bắt đầu (giờ VN); NULL = áp dụng ngay'' AFTER `Scope`',
    'SELECT ''Column promo.StartDate already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql; EXECUTE migration_stmt; DEALLOCATE PREPARE migration_stmt;

-- Mặc định 1 lượt/người: giữ đúng hành vi của các mã đã có.
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'PerUserLimit');
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `PerUserLimit` INT NULL DEFAULT 1 COMMENT ''Số lần mỗi user được dùng; NULL = không giới hạn'' AFTER `UsageLimit`',
    'SELECT ''Column promo.PerUserLimit already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql; EXECUTE migration_stmt; DEALLOCATE PREPARE migration_stmt;

-- Tăng mỗi lần admin sửa mã; checkout so sánh để phát hiện mã vừa bị sửa.
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'promo' AND COLUMN_NAME = 'Version');
SET @migration_sql = IF(@col_exists = 0,
    'ALTER TABLE `promo` ADD COLUMN `Version` INT NOT NULL DEFAULT 1 COMMENT ''Tăng mỗi lần admin sửa mã'' AFTER `MilestoneAmount`',
    'SELECT ''Column promo.Version already exists; skipped'' AS `MigrationMessage`');
PREPARE migration_stmt FROM @migration_sql; EXECUTE migration_stmt; DEALLOCATE PREPARE migration_stmt;

-- 7. Bảng user_promo. UNIQUE (UserID, PromoID) giúp INSERT IGNORE
--    không tạo bản ghi trùng khi gán cùng một mã cho cùng một người.
CREATE TABLE IF NOT EXISTS `user_promo` (
    `ID`         INT      NOT NULL AUTO_INCREMENT,
    `UserID`     INT      NOT NULL,
    `PromoID`    INT      NOT NULL,
    `IsUsed`     TINYINT  NOT NULL DEFAULT 0,
    `ReceivedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `UsedAt`     DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`ID`),
    UNIQUE KEY `uq_user_promo` (`UserID`, `PromoID`),
    KEY `up_ibfk_promo` (`PromoID`),
    CONSTRAINT `up_ibfk_promo` FOREIGN KEY (`PromoID`) REFERENCES `promo` (`PromoID`),
    CONSTRAINT `up_ibfk_user`  FOREIGN KEY (`UserID`)  REFERENCES `user`  (`UserID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
