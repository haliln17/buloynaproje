-- ─────────────────────────────────────────────
-- 003: Konuşmalar & Mesajlar
-- ─────────────────────────────────────────────

-- user1_id < user2_id şartı uygulama katmanında sağlanmalı (normalize)
CREATE TABLE IF NOT EXISTS `conversations` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `listing_id`      INT UNSIGNED NULL DEFAULT NULL,   -- hangi ilan üzerinden başlandı
    `user1_id`        INT UNSIGNED NOT NULL,
    `user2_id`        INT UNSIGNED NOT NULL,
    `last_message_at` DATETIME     NULL DEFAULT NULL,
    `created_at`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    -- Aynı iki kullanıcı + aynı ilan için tek conversation
    UNIQUE KEY `uq_conv` (`listing_id`, `user1_id`, `user2_id`),
    KEY `idx_conv_user1` (`user1_id`),
    KEY `idx_conv_user2` (`user2_id`),
    KEY `idx_conv_listing` (`listing_id`),
    CONSTRAINT `fk_conv_user1`   FOREIGN KEY (`user1_id`)   REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_conv_user2`   FOREIGN KEY (`user2_id`)   REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_conv_listing` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `messages` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `conversation_id` INT UNSIGNED NOT NULL,
    `sender_id`       INT UNSIGNED NOT NULL,
    `body`            TEXT         NOT NULL,
    `is_read`         TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_msg_conv`   (`conversation_id`, `created_at`),
    KEY `idx_msg_sender` (`sender_id`),
    CONSTRAINT `fk_msg_conv`   FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_msg_sender` FOREIGN KEY (`sender_id`)       REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
