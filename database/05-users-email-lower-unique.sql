ALTER TABLE users DROP CONSTRAINT IF EXISTS users_email_unique;
DROP INDEX IF EXISTS users_email_idx;
DROP INDEX IF EXISTS users_email_unique;

CREATE UNIQUE INDEX users_email_unique
    ON users (LOWER(email));
