-- ─────────────────────────────────────────────
-- 008: Sesli Arama Tablosu
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `voice_calls` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `conversation_id` INT UNSIGNED NOT NULL,
    `caller_id`       INT UNSIGNED NOT NULL,
    `callee_id`       INT UNSIGNED NOT NULL,
    `caller_peer_id`  VARCHAR(100) NULL,
    `callee_peer_id`  VARCHAR(100) NULL,
    `status`          ENUM('calling','accepted','rejected','ended','missed','canceled') NOT NULL DEFAULT 'calling',
    `started_at`      DATETIME NULL,
    `ended_at`        DATETIME NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_vc_conv`          (`conversation_id`),
    KEY `idx_vc_callee_status` (`callee_id`, `status`),
    KEY `idx_vc_caller`        (`caller_id`),
    CONSTRAINT `fk_vc_conv`   FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_vc_caller` FOREIGN KEY (`caller_id`)       REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_vc_callee` FOREIGN KEY (`callee_id`)       REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
