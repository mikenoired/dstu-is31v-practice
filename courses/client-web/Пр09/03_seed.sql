USE vetkal_web;

-- Учебный пароль для всех пяти пользователей: DemoWeb!2026
INSERT INTO users (id, login, password, name, email) VALUES
    (1, 'north', '$2y$12$g4RxqwAavgD7pQPYIkBATu3TnDoBL6rJXejLj8annHgTsNNU389fy', 'Михаил', 'north@example.test'),
    (2, 'volna', '$2y$12$gK0wJJKJEPcE4umXyKPI2OCWb694aN3.aI3vtn0/.cE5qbWi0Xz7C', 'Анна', 'volna@example.test'),
    (3, 'river', '$2y$12$nLbmv89rNRqfUfGukUEz7Oeu.JKRAtT2G8P/ON3RDkx5VwW2wAA.W', 'Илья', 'river@example.test'),
    (4, 'birch', '$2y$12$7Y/KPNx26C4i/n5XQBud7.pWg8uC070muneoxBnsScK7Bk5D86T8m', 'Ольга', 'birch@example.test'),
    (5, 'stone', '$2y$12$AygCHrvnl32PB4D5S0mGweg1lSyOha.g5fT6YkGBIEi2uy29LFFdG', 'Денис', 'stone@example.test');

INSERT INTO posts (id, user_id, title, body) VALUES
    (1, 1, 'Новый учебный семестр', 'Опубликовано расписание занятий для группы.'),
    (2, 2, 'Открыта запись в медиалабораторию', 'Участники смогут работать над учебными проектами.'),
    (3, 1, 'Обновление практикума', 'Добавлены примеры работы PHP с MySQL.'),
    (4, 3, 'Встреча проектных команд', 'Команды представят планы на следующий месяц.');

SELECT id, login, name, email FROM users ORDER BY id;
SELECT p.id, p.title, u.login AS author
FROM posts AS p JOIN users AS u ON u.id = p.user_id
ORDER BY p.id;
