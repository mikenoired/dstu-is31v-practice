CREATE TABLE IF NOT EXISTS posts (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title TEXT NOT NULL,
    autor TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO posts (id, title, autor) VALUES
    (1, 'Заголовок 1', 'Автор 1'),
    (2, 'Заголовок 2', 'Автор 2'),
    (3, 'Заголовок 3', 'Автор 3')
ON DUPLICATE KEY UPDATE id = posts.id;
