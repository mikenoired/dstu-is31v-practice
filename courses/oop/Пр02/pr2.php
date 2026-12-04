<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';

$var = 'hello';
$a = 17;
$b = 10;
$c = $a - $b;
$d = 7;
$result = $c + $d;
$name = 'Михаил';
$ageInput = filter_input(INPUT_GET, 'age', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 125],
]);
$age = is_int($ageInput) ? $ageInput : 20; // Демонстрационное значение.
$num = '12345';
$sum = array_sum(str_split($num));
$lang = filter_input(INPUT_GET, 'lang') ?? 'ru';

if ($lang === 'ru') {
    $languageByIf = 'Русский';
} elseif ($lang === 'en') {
    $languageByIf = 'Английский';
} elseif ($lang === 'fr') {
    $languageByIf = 'Французский';
} elseif ($lang === 'de') {
    $languageByIf = 'Немецкий';
} else {
    $languageByIf = 'Язык неизвестен';
}

switch ($lang) {
    case 'ru':
        $languageBySwitch = 'Русский';
        break;
    case 'en':
        $languageBySwitch = 'Английский';
        break;
    case 'fr':
        $languageBySwitch = 'Французский';
        break;
    case 'de':
        $languageBySwitch = 'Немецкий';
        break;
    default:
        $languageBySwitch = 'Язык неизвестен';
}

$greeting = $lang === 'ru' ? 'Привет' : ($lang === 'en' ? 'Hello' : 'Язык неизвестен');
pageStart('Практическая работа № 2. Основы PHP');
?>
<form action="pr2.php" method="get">
    <label for="lang">Код языка</label>
    <input id="lang" name="lang" value="<?= e(is_string($lang) ? $lang : '') ?>" maxlength="20">
    <label for="age">Возраст для примера</label>
    <input id="age" name="age" value="<?= $age ?>" type="number" min="1" max="125">
    <button type="submit">Выполнить</button>
</form>
<ol>
    <li>Символы строки hello: <?= $var[0] ?>, <?= $var[1] ?>, <?= $var[4] ?>.</li>
    <li>Результат (17 − 10) + 7: <?= $result ?>.</li>
    <li>Привет, <?= e($name) ?>!</li>
    <li>Мне <?= $age ?> лет!</li>
    <li>Сумма цифр числа <?= e($num) ?>: <?= $sum ?>.</li>
    <li>Название языка через if / elseif / else: <?= e($languageByIf) ?>.</li>
    <li>Название языка через switch: <?= e($languageBySwitch) ?>.</li>
    <li>Приветствие через тернарный оператор: <?= e($greeting) ?>.</li>
</ol>
<?php pageEnd(); ?>
