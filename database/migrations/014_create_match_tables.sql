-- Match queue: kullanıcılar eşleşme beklerken buraya girer
CREATE TABLE IF NOT EXISTS match_queue (
    user_id     INT UNSIGNED NOT NULL,
    joined_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Match rooms: eşleşen 2 kişilik odalar
CREATE TABLE IF NOT EXISTS match_rooms (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user1_id    INT UNSIGNED NOT NULL COMMENT 'offerer  (sırada bekleyen)',
    user2_id    INT UNSIGNED NOT NULL COMMENT 'answerer (bulan)',
    status      ENUM('active','ended') NOT NULL DEFAULT 'active',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ended_at    DATETIME NULL,
    INDEX idx_u1     (user1_id),
    INDEX idx_u2     (user2_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- WebRTC sinyalleşme mesajları (offer / answer / ice)
CREATE TABLE IF NOT EXISTS match_signals (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    room_id      INT UNSIGNED NOT NULL,
    from_user_id INT UNSIGNED NOT NULL,
    to_user_id   INT UNSIGNED NOT NULL,
    signal_type  VARCHAR(10)  NOT NULL,
    payload      MEDIUMTEXT   NOT NULL,
    consumed     TINYINT(1)   NOT NULL DEFAULT 0,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pending (to_user_id, consumed, room_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
