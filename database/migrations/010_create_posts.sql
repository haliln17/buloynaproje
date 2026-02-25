-- Posts tablosu (anasayfa paylaşımları)
CREATE TABLE IF NOT EXISTS posts (
    id         INT UNSIGNED     AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED     NOT NULL,
    body       TEXT             DEFAULT NULL,
    media_json JSON             DEFAULT NULL,  -- [{"type":"image","url":"/uploads/posts/..."}]
    created_at DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_posts_created (created_at DESC),
    INDEX idx_posts_user    (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
