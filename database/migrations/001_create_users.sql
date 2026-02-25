-- ─────────────────────────────────────────────
-- 001: Kullanıcılar
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
    `id`              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `username`        VARCHAR(30)     NOT NULL,
    `email`           VARCHAR(255)    NOT NULL,
    `password_hash`   VARCHAR(255)    NOT NULL,
    `avatar`          VARCHAR(500)    NULL DEFAULT NULL,
    `bio`             TEXT            NULL DEFAULT NULL,
    `city`            VARCHAR(100)    NULL DEFAULT NULL,
    `age`             TINYINT UNSIGNED NULL DEFAULT NULL,
    `role`            ENUM('user','admin') NOT NULL DEFAULT 'user',
    `is_banned`       TINYINT(1)      NOT NULL DEFAULT 0,
    `email_verified`  TINYINT(1)      NOT NULL DEFAULT 0,
    `verify_token`    VARCHAR(64)     NULL DEFAULT NULL,
    `reset_token`     VARCHAR(64)     NULL DEFAULT NULL,
    `reset_token_at`  DATETIME        NULL DEFAULT NULL,
    `last_active`     DATETIME        NULL DEFAULT NULL,
    `last_login`      DATETIME        NULL DEFAULT NULL,
    `created_at`      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_username` (`username`),
    UNIQUE KEY `uq_users_email`    (`email`),
    KEY `idx_users_last_active`    (`last_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kullanıcı oyun tercihleri
CREATE TABLE IF NOT EXISTS `user_games` (
    `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`   INT UNSIGNED NOT NULL,
    `game_name` VARCHAR(100) NOT NULL,
    `platform`  ENUM('PC','PS','Xbox','Mobile','Switch','Other') NOT NULL DEFAULT 'PC',
    `rank`      VARCHAR(50)  NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_user_games_user` (`user_id`),
    CONSTRAINT `fk_user_games_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
