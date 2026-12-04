<?php
declare(strict_types=1);

require __DIR__ . '/connection.php';

function escape(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$input = $_POST['zk'] ?? '';
$recordBook = is_string($input) ? trim($input) : '';
$inputError = !is_string($input) || ($recordBook !== '' && !preg_match('/\A[0-9]{6}\z/', $recordBook));
$databaseError = false;
$students = [];

if ($inputError) {
    http_response_code(400);
} else {
    try {
        $database = connectDatabase();
        $select = 'SELECT stud_ID, no_zk, FIO, Gruppa FROM Students_info';
        if ($recordBook === '') {
            $statement = $database->query($select . ' ORDER BY stud_ID');
        } else {
            $statement = $database->prepare($select . ' WHERE no_zk = :record_book');
            $statement->execute(['record_book' => $recordBook]);
        }
        $students = $statement->fetchAll();
    } catch (PDOException $error) {
        error_log($error->getMessage());
        http_response_code(503);
        $databaseError = true;
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Информация о студентах — Управление данными</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <header>
        <p>Управление данными · Лабораторная работа № 1</p>
        <h1>Информация о студентах</h1>
    </header>
    <search>
        <form action="index.php" method="post">
            <label for="zk">Номер зачётной книжки</label>
            <p class="hint" id="zk-help">Шесть цифр. Пустое поле покажет всех студентов.</p>
            <div class="controls">
                <input id="zk" name="zk" type="text" inputmode="numeric" pattern="[0-9]{6}"
                       maxlength="6" autocomplete="off" spellcheck="false"
                       aria-describedby="<?= $inputError ? 'zk-help zk-error' : 'zk-help' ?>"
                       <?= $inputError ? 'aria-invalid="true"' : '' ?> value="<?= escape($recordBook) ?>">
                <button type="submit">Найти</button>
                <a href="index.php">Все студенты</a>
            </div>
            <?php if ($inputError): ?>
                <p class="error" id="zk-error">Введите номер из шести цифр.</p>
            <?php endif; ?>
        </form>
    </search>

    <?php if ($databaseError): ?>
        <p class="error">Не удалось загрузить список. Проверьте подключение к MySQL и импорт базы.</p>
    <?php elseif (!$inputError && $students === []): ?>
        <p>Студенты по этому запросу не найдены.</p>
    <?php elseif (!$inputError): ?>
        <div class="table-wrap" role="region" aria-labelledby="student-list" tabindex="0">
            <table>
                <caption id="student-list">Найдено записей: <?= count($students) ?></caption>
                <thead>
                <tr>
                    <th scope="col">Код</th>
                    <th scope="col">Зачётная книжка</th>
                    <th scope="col">Фамилия и инициалы</th>
                    <th scope="col">Группа</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= escape($student['stud_ID']) ?></td>
                        <td><?= escape($student['no_zk']) ?></td>
                        <td><?= escape($student['FIO']) ?></td>
                        <td><?= escape($student['Gruppa']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <footer>Веткаль Михаил Максимович · ИС31В</footer>
</main>
</body>
</html>
