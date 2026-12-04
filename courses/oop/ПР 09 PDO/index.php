<?php
declare(strict_types=1);

require __DIR__ . '/Db.php';

$mode = $_GET['mode'] ?? 'all';
$inserting = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && $mode === 'insert';
$sections = [];
$failed = false;
if (PHP_SAPI !== 'cli') {
    session_start();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

try {
    $db = new Db();
    if ($mode === 'first') {
        $first = $db->getRow('posts', 'ORDER BY id LIMIT 1');
        $sections['Первый пост'] = $first === null ? [] : [$first];
    } elseif ($mode === 'insert') {
        if ($inserting) {
            $token = $_POST['csrf'] ?? null;
            if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
                http_response_code(400);
                exit('Откройте страницу добавления и повторите запрос.');
            }
            $sections['До вставки'] = $db->getAll('posts', 'ORDER BY id');
            $db->query('INSERT INTO posts (title, autor) VALUES (:title, :autor)', [
                'title' => 'Заголовок через PHP',
                'autor' => 'Автор через PHP',
            ]);
            $sections['После вставки'] = $db->getAll('posts', 'ORDER BY id');
        } else {
            $sections['Текущие записи'] = $db->getAll('posts', 'ORDER BY id');
        }
    } else {
        $sections['Все посты'] = $db->getAll('posts', 'ORDER BY id');
    }
} catch (PDOException $error) {
    http_response_code(500);
    $failed = true;
    error_log($error->getMessage());
}

function escape(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if (PHP_SAPI === 'cli') {
    if ($failed) {
        exit(1);
    }
    print_r($sections);
    exit;
}
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Практическая работа № 9 — PDO</title>
  <style>
    body { font: 1rem/1.5 system-ui, sans-serif; color: #202734; margin: 0; background: #f1f3f6; }
    main { background: white; max-width: 48rem; margin: 2rem auto; padding: 1.5rem; border-radius: .75rem; }
    nav ul { display: flex; flex-wrap: wrap; gap: .75rem 1.5rem; list-style: none; padding: 0; }
    a { color: #1248a1; }
    table { border-collapse: collapse; width: 100%; }
    caption { font-weight: bold; text-align: left; padding: .5rem 0; }
    th, td { padding: .55rem; border-bottom: 1px solid #dfe4ea; text-align: left; overflow-wrap: anywhere; }
    th { background: #edf2f8; }
    form { margin-top: 1.25rem; }
    button { font: inherit; padding: .35rem .8rem; }
  </style>
</head>
<body>
<main>
  <h1>Практическая работа № 9. PDO</h1>
  <nav aria-label="Операции с базой данных">
    <ul>
      <li><a href="?mode=all">Все посты</a></li>
      <li><a href="?mode=first">Первый пост</a></li>
      <li><a href="?mode=insert">Вставка</a></li>
    </ul>
  </nav>

  <?php if ($failed): ?>
    <p>Не удалось прочитать данные. Проверьте подключение к MySQL и импорт файла schema.sql.</p>
  <?php else: ?>
    <?php foreach ($sections as $caption => $rows): ?>
    <table>
      <caption><?= escape($caption) ?></caption>
      <thead><tr><th scope="col">ID</th><th scope="col">Заголовок</th><th scope="col">Автор</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
        <tr><td><?= escape($row['id']) ?></td><td><?= escape($row['title']) ?></td><td><?= escape($row['autor']) ?></td></tr>
        <?php endforeach; ?>
        <?php if ($rows === []): ?><tr><td colspan="3">Записей пока нет.</td></tr><?php endif; ?>
      </tbody>
    </table>
    <?php endforeach; ?>

    <?php if ($mode === 'insert' && !$inserting): ?>
    <form method="post" action="?mode=insert">
      <input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>">
      <button type="submit">Добавить пример через PDO</button>
    </form>
    <?php endif; ?>
  <?php endif; ?>
</main>
</body>
</html>
