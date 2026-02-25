-- ─────────────────────────────────────────────
-- 007: game_name nullable yapıldı (sosyal aktiviteler için)
-- ─────────────────────────────────────────────
ALTER TABLE `listings`
    MODIFY COLUMN `game_name` VARCHAR(200) NULL DEFAULT NULL;
