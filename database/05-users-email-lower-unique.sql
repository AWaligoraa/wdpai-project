ALTER TABLE users DROP CONSTRAINT IF EXISTS users_email_unique;
DROP INDEX IF EXISTS users_email_idx;

CREATE UNIQUE INDEX users_email_unique
    ON users (LOWER(email));
