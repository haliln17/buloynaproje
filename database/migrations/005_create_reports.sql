-- ─────────────────────────────────────────────
-- 005: Raporlar
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `reports` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reporter_id`  INT UNSIGNED NOT NULL,
    `target_type`  ENUM('listing','user') NOT NULL,
    `target_id`    INT UNSIGNED NOT NULL,
    `reason`       ENUM(
        'spam',
        'offensive',
        'fake',
        'inappropriate',
        'cheating',
        'other'
    ) NOT NULL DEFAULT 'other',
    `description`  TEXT         NULL DEFAULT NULL,
    `status`       ENUM('open','reviewed','dismissed') NOT NULL DEFAULT 'open',
    `admin_note`   TEXT         NULL DEFAULT NULL,
    `reviewed_by`  INT UNSIGNED NULL DEFAULT NULL,
    `reviewed_at`  DATETIME     NULL DEFAULT NULL,
    `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_reports_reporter` (`reporter_id`),
    KEY `idx_reports_target`   (`target_type`, `target_id`),
    KEY `idx_reports_status`   (`status`),
    CONSTRAINT `fk_reports_reporter`  FOREIGN KEY (`reporter_id`)  REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reports_reviewer`  FOREIGN KEY (`reviewed_by`)  REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Audit log (ilan oluşturma/silme vs.)
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NULL DEFAULT NULL,
    `action`     VARCHAR(100) NOT NULL,
    `entity`     VARCHAR(50)  NULL DEFAULT NULL,
    `entity_id`  INT UNSIGNED NULL DEFAULT NULL,
    `meta`       JSON         NULL DEFAULT NULL,
    `ip`         VARCHAR(45)  NULL DEFAULT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_audit_user`   (`user_id`),
    KEY `idx_audit_action` (`action`),
    KEY `idx_audit_entity` (`entity`, `entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
