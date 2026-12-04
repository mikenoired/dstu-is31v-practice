USE vetkal_web;

-- Выполнить один раз после подготовки базы по практической работе № 9.
ALTER TABLE posts ADD COLUMN datamess DATETIME NULL;

UPDATE posts
SET datamess = CASE id
    WHEN 1 THEN '2026-09-01 09:00:00'
    WHEN 2 THEN '2026-09-04 14:30:00'
    WHEN 3 THEN '2026-09-10 11:15:00'
    WHEN 4 THEN '2026-09-12 16:00:00'
END
WHERE id IN (1, 2, 3, 4);

SELECT id, title, datamess FROM posts ORDER BY id;

SELECT u.login, p.title, p.datamess
FROM posts AS p JOIN users AS u ON u.id = p.user_id
WHERE p.datamess >= '2026-09-04 00:00:00'
ORDER BY p.datamess DESC;

SELECT u.login, COUNT(p.id) AS post_count
FROM users AS u LEFT JOIN posts AS p ON p.user_id = u.id
GROUP BY u.id, u.login ORDER BY post_count DESC, u.login;
