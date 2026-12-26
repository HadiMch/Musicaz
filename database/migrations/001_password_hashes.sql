-- Run once against the existing Musicaz "authen" database before deploying
-- the updated PHP registration/login handlers.
--
-- The application now stores password_hash() output. VARCHAR(255) is required
-- to hold future PHP password-hash formats without truncation.
ALTER TABLE login
    MODIFY COLUMN password VARCHAR(255) NOT NULL;
