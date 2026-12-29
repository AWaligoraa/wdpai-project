ALTER TABLE users
    ADD COLUMN IF NOT EXISTS role VARCHAR(20) NOT NULL DEFAULT 'USER';

ALTER TABLE users
    DROP CONSTRAINT IF EXISTS users_role_check;

ALTER TABLE users
    ADD CONSTRAINT users_role_check
        CHECK (role IN ('USER', 'ADMIN'));

INSERT INTO users (name, email, password_hash, role)
SELECT
    'Administrator Grani',
    'admin@gran.local',
    '$2y$10$GrK6qtFI6bTmNaD2hsTDheaFEDKK7VK/9baMcGuXY9sbwqc6LIOGW',
    'ADMIN'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE LOWER(email) = 'admin@gran.local'
);
