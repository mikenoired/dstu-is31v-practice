<?php
require __DIR__ . '/layout.php';

pageStart('Практическая работа № 4. Обращение');
?>
<form action="handle.php" method="post">
    <label for="surname">Фамилия *</label>
    <input id="surname" name="surname" required maxlength="80" autocomplete="family-name">
    <label for="name">Имя *</label>
    <input id="name" name="name" required maxlength="80" autocomplete="given-name">
    <label for="patronymic">Отчество</label>
    <input id="patronymic" name="patronymic" maxlength="80" autocomplete="additional-name">
    <label for="type">Тип проблемы *</label>
    <select id="type" name="type" required>
        <option value="">Выберите тип проблемы</option>
        <option value="staff">Кадровый вопрос</option>
        <option value="technical">Техническая проблема</option>
        <option value="study">Организация обучения</option>
    </select>
    <label for="message">Текст сообщения *</label>
    <textarea id="message" name="message" required maxlength="2000"></textarea>
    <button type="submit">Отправить обращение</button>
</form>
<?php pageEnd(); ?>
