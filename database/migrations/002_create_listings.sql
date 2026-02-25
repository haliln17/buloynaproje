-- ─────────────────────────────────────────────
-- 002: İlanlar
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `listings` (
    `id`              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `user_id`         INT UNSIGNED    NOT NULL,
    `title`           VARCHAR(150)    NOT NULL,
    `game_name`       VARCHAR(100)    NOT NULL,
    `platform`        ENUM('PC','PS','Xbox','Mobile','Switch','Other') NOT NULL DEFAULT 'PC',
    `mode`            ENUM('duo','squad','team','custom') NOT NULL DEFAULT 'duo',
    `rank`            VARCHAR(50)     NULL DEFAULT NULL,
    `description`     TEXT            NULL DEFAULT NULL,
    `is_now`          TINYINT(1)      NOT NULL DEFAULT 1,   -- 1=şimdi aktif, 0=planlı
    `event_time`      DATETIME        NULL DEFAULT NULL,    -- is_now=0 ise dolu
    `duration_min`    SMALLINT UNSIGNED NULL DEFAULT NULL,  -- tahmini süre (dakika)
    `contact_pref`    ENUM('platform','discord','ingame','any') NOT NULL DEFAULT 'any',
    `contact_info`    VARCHAR(200)    NULL DEFAULT NULL,
    -- Konum
    `lat`             DECIMAL(10, 7)  NULL DEFAULT NULL,
    `lng`             DECIMAL(10, 7)  NULL DEFAULT NULL,
    `location_text`   VARCHAR(300)    NULL DEFAULT NULL,    -- "İstanbul, Kadıköy" gibi
    `location_approx` TINYINT(1)      NOT NULL DEFAULT 0,  -- yaklaşık konum mu?
    -- Durum
    `status`          ENUM('active','closed','deleted') NOT NULL DEFAULT 'active',
    `view_count`      INT UNSIGNED    NOT NULL DEFAULT 0,
    `created_at`      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_listings_user`     (`user_id`),
    KEY `idx_listings_game`     (`game_name`),
    KEY `idx_listings_platform` (`platform`),
    KEY `idx_listings_status`   (`status`),
    KEY `idx_listings_coords`   (`lat`, `lng`),
    KEY `idx_listings_created`  (`created_at`),
    CONSTRAINT `fk_listings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- İlan etiketleri (opsiyonel)
CREATE TABLE IF NOT EXISTS `listing_tags` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `listing_id` INT UNSIGNED NOT NULL,
    `tag`        VARCHAR(50)  NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_tags_listing` (`listing_id`),
    CONSTRAINT `fk_tags_listing` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
