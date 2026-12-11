CREATE DATABASE IF NOT EXISTS todolist
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE todolist;

DROP TABLE IF EXISTS tasks;

CREATE TABLE tasks (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(255) NOT NULL,
    done       TINYINT(1)   NOT NULL DEFAULT 0,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO tasks (title, done) VALUES
    ('Installer XAMPP / Laragon', 1),
    ('Importer le script todolist.sql', 1),
    ('Écrire le modèle Task avec PDO', 0),
    ('Rendre le projet', 0);
