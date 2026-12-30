INSERT INTO users (name, email, password_hash, role)
SELECT
    'Użytkownik Demo',
    'user@gran.local',
    '$2y$10$YE9PpZb6P1lOFx8/FFEJS.iFSudQXqXP9h7ymlFQfO5W.Sz9Z9os6',
    'USER'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE LOWER(email) = 'user@gran.local'
);
