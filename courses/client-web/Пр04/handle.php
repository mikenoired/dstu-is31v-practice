<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';

function field(string $key): string
{
    $value = filter_input(INPUT_POST, $key);
    return is_string($value) ? trim($value) : '';
}

$surname = field('surname');
$name = field('name');
$patronymic = field('patronymic');
$message = field('message');
$addressee = match (field('type')) {
    'staff' => 'специалисту по кадровым вопросам',
    'technical' => 'специалисту технической поддержки',
    'study' => 'специалисту учебного отдела',
    default => null,
};
$valid = $surname !== '' && mb_strlen($surname) <= 80
    && $name !== '' && mb_strlen($name) <= 80
    && mb_strlen($patronymic) <= 80
    && $message !== '' && mb_strlen($message) <= 2000
    && $addressee !== null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
} elseif (!$valid) {
    http_response_code(422);
}

pageStart('Результат обработки обращения');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid): ?>
    <p class="notice">Здравствуйте, <?= e($name) ?>! Ваше сообщение будет передано <?= e($addressee) ?>.</p>
    <p><strong>Отправитель</strong> <?= e(trim("$surname $name $patronymic")) ?></p>
    <p><strong>Сообщение</strong><br><?= nl2br(e($message)) ?></p>
<?php else: ?>
    <p class="notice error">Заполните обязательные поля, выберите тип проблемы и проверьте длину текста.</p>
<?php endif; ?>
<p><a href="index.php">Вернуться к форме</a></p>
<?php pageEnd(); ?>
