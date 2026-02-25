-- ─────────────────────────────────────────────
-- 006: Aktivite tipi (sanal / sosyal)
-- ─────────────────────────────────────────────
ALTER TABLE `listings`
    ADD COLUMN IF NOT EXISTS `activity_type`
        ENUM('virtual','social') NOT NULL DEFAULT 'virtual'
        AFTER `user_id`,
    ADD COLUMN IF NOT EXISTS `activity_name`
        VARCHAR(150) NULL DEFAULT NULL
        AFTER `activity_type`;

ALTER TABLE `listings`
    MODIFY COLUMN `platform`
        ENUM('PC','PS','Xbox','Mobile','Switch','Other') NULL DEFAULT NULL;

ALTER TABLE `listings`
    MODIFY COLUMN `mode`
        ENUM('duo','squad','team','custom') NULL DEFAULT NULL;
