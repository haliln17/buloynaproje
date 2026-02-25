-- Google OAuth için google_id sütunu
ALTER TABLE users
    ADD COLUMN google_id VARCHAR(100) NULL UNIQUE AFTER email;
