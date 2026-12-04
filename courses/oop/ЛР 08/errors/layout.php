<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <style>
    body { font: 1rem/1.6 system-ui, sans-serif; color: #202734; background: #f1f3f6; margin: 0; }
    main { background: white; max-width: 46rem; margin: 3rem auto; padding: 1.5rem; border-radius: .75rem; }
    h1 { line-height: 1.25; }
    dt { font-weight: bold; }
    dd { margin: 0 0 .75rem; overflow-wrap: anywhere; }
    a { color: #1248a1; }
  </style>
</head>
<body>
<main>
  <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
  <?php if (!isset($status)): ?>
  <ul>
    <li><a href="/exception">Исключение RuntimeException</a></li>
    <li><a href="/warning">Неопределённая переменная</a></li>
    <li><a href="/undefined">Неопределённая функция</a></li>
    <li><a href="/fatal">Фатальная ошибка повторного объявления</a></li>
    <li><a href="/missing">Отсутствующая страница</a></li>
  </ul>
  <?php elseif ($status === 404): ?>
  <p>Проверьте адрес и вернитесь к списку демонстраций.</p>
  <?php elseif (DEBUG === 1): ?>
  <dl>
    <dt>Тип и код</dt><dd><?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>, <?= $code ?></dd>
    <dt>Сообщение</dt><dd><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></dd>
    <dt>Файл и строка</dt><dd><?= htmlspecialchars($file, ENT_QUOTES, 'UTF-8') ?>, <?= $line ?></dd>
  </dl>
  <?php else: ?>
  <p>Не удалось обработать запрос. Попробуйте ещё раз позже.</p>
  <?php endif; ?>
  <?php if (isset($status)): ?><p><a href="/">К списку демонстраций</a></p><?php endif; ?>
</main>
</body>
</html>
