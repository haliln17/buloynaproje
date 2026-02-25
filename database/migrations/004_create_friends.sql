-- ─────────────────────────────────────────────
-- 004: Arkadaşlık Sistemi
-- ─────────────────────────────────────────────

-- Arkadaşlık istekleri
CREATE TABLE IF NOT EXISTS `friend_requests` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `from_user_id` INT UNSIGNED NOT NULL,
    `to_user_id`   INT UNSIGNED NOT NULL,
    `status`      ENUM('pending','accepted','rejected','canceled') NOT NULL DEFAULT 'pending',
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    -- Aynı çift için tek aktif istek
    UNIQUE KEY `uq_friend_req` (`from_user_id`, `to_user_id`),
    KEY `idx_freq_to`   (`to_user_id`, `status`),
    KEY `idx_freq_from` (`from_user_id`, `status`),
    CONSTRAINT `fk_freq_from` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_freq_to`   FOREIGN KEY (`to_user_id`)   REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Arkadaslar (tek yonlu kayit, sorguda iki taraf kontrol edilir)
-- Alternatif: iki yonlu kayit (daha hizli okuma). Biz single-row yapiyoruz.
CREATE TABLE IF NOT EXISTS `friends` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`        INT UNSIGNED NOT NULL,   -- her zaman küçük id
    `friend_user_id` INT UNSIGNED NOT NULL,   -- her zaman büyük id
    `created_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_friends` (`user_id`, `friend_user_id`),
    KEY `idx_friends_user`   (`user_id`),
    KEY `idx_friends_friend` (`friend_user_id`),
    CONSTRAINT `fk_friends_user`   FOREIGN KEY (`user_id`)        REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_friends_friend` FOREIGN KEY (`friend_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Engel listesi
CREATE TABLE IF NOT EXISTS `blocks` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `blocker_id` INT UNSIGNED NOT NULL,
    `blocked_id` INT UNSIGNED NOT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_block` (`blocker_id`, `blocked_id`),
    KEY `idx_block_blocker` (`blocker_id`),
    KEY `idx_block_blocked` (`blocked_id`),
    CONSTRAINT `fk_block_blocker` FOREIGN KEY (`blocker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_block_blocked` FOREIGN KEY (`blocked_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
