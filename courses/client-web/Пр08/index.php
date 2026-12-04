<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';

date_default_timezone_set('Europe/Moscow');
$filePath = __DIR__ . '/gb.txt';
$separator = "\n***\n";
$error = null;
$nameInput = filter_input(INPUT_POST, 'name');
$textInput = filter_input(INPUT_POST, 'text');
$name = is_string($nameInput) ? $nameInput : '';
$text = is_string($textInput) ? $textInput : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($name);
    $text = trim($text);
    if ($name === '' || mb_strlen($name) > 80 || $text === '' || mb_strlen($text) > 2000) {
        http_response_code(422);
        $error = 'Введите имя до 80 символов и сообщение до 2000 символов.';
    } else {
        try {
            $entry = json_encode([
                'name' => $name,
                'text' => $text,
                'date' => date(DATE_ATOM),
            ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) . $separator;
            if (@file_put_contents($filePath, $entry, FILE_APPEND | LOCK_EX) !== strlen($entry)) {
                throw new RuntimeException('Не удалось сохранить сообщение.');
            }
            header('Location: index.php?saved=1', true, 303);
            exit;
        } catch (RuntimeException | JsonException) {
            http_response_code(500);
            $error = 'Не удалось сохранить сообщение.';
        }
    }
}

$messages = [];
if (is_file($filePath)) {
    $file = @fopen($filePath, 'rb');
    $content = false;
    if ($file !== false) {
        try {
            if (flock($file, LOCK_SH)) {
                $content = stream_get_contents($file);
            }
        } finally {
            fclose($file);
        }
    }
    if ($content === false) {
        http_response_code(500);
        $error = 'Не удалось прочитать гостевую книгу.';
    } else {
        foreach (array_reverse(explode($separator, $content)) as $entry) {
            $decoded = json_decode($entry, true);
            if (is_array($decoded) && isset($decoded['name'], $decoded['text'], $decoded['date'])) {
                $messages[] = $decoded;
            }
        }
    }
}

pageStart('Практическая работа № 8. Гостевая книга');
if ($error !== null): ?>
    <p class="notice error"><?= e($error) ?></p>
<?php elseif (filter_input(INPUT_GET, 'saved') === '1'): ?>
    <p class="notice">Сообщение опубликовано.</p>
<?php endif; ?>
<form action="index.php" method="post">
    <label for="name">Имя *</label>
    <input id="name" name="name" required maxlength="80" autocomplete="name" value="<?= e($name) ?>">
    <label for="text">Сообщение *</label>
    <textarea id="text" name="text" required maxlength="2000"><?= e($text) ?></textarea>
    <button type="submit">Опубликовать</button>
</form>
<h2>Сообщения</h2>
<?php if (!$messages): ?>
    <p>Пока нет сообщений.</p>
<?php endif; ?>
<?php foreach ($messages as $index => $entry): ?>
    <?php if ($index > 0): ?><p aria-hidden="true">***</p><?php endif; ?>
    <article>
        <h3><?= e($entry['name']) ?></h3>
        <time datetime="<?= e($entry['date']) ?>"><?= e((new DateTimeImmutable($entry['date']))->format('d.m.Y H:i:s')) ?> МСК</time>
        <p><?= nl2br(e($entry['text'])) ?></p>
    </article>
<?php endforeach; ?>
<?php pageEnd(); ?>
