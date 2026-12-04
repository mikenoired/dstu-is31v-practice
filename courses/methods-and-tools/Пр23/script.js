"use strict";


function cube(number) {
    return number ** 3;
}

function weekday(number) {
    const days = ["понедельник", "вторник", "среда", "четверг", "пятница", "суббота", "воскресенье"];
    return days[number - 1] ?? "Укажите целое число от 1 до 7";
}

function isHttp(text) {
    return text.substr(0, 7) === "http://";
}

function equal(first, second) {
    return first === second;
}

function product(values) {
    let result = 1;
    for (let index = 0; index < values.length; index++) result *= values[index];
    return result;
}

function describeCities(countries) {
    const descriptions = [];
    for (const city in countries) {
        if (Object.hasOwn(countries, city)) descriptions.push(`${city} - это ${countries[city]}.`);
    }
    return descriptions;
}

function visitNumbers(values, visit, index = 0) { // Принимаем массив, обработчик и номер элемента.
    if (index >= values.length) return; // Базовый случай завершает рекурсию.
    visit(values[index]); // Выводим текущий элемент через обработчик.
    visitNumbers(values, visit, index + 1); // Переходим к следующему элементу.
} // Массив сохраняется без изменений.

const cities = { "Минск": "Беларусь", "Москва": "Россия", "Киев": "Украина" };
const sequence = [];
visitNumbers([2, 3, 4, 5], (number) => sequence.push(number));
document.getElementById("result").textContent = [
    `Куб 4: ${cube(4)}`,
    `День недели 2: ${weekday(2)}`,
    `Строка http://example.org начинается с http://: ${isHttp("http://example.org")}`,
    `Строка https://example.org начинается с http://: ${isHttp("https://example.org")}`,
    `Равенство 2 и 2: ${equal(2, 2)}`,
    `Равенство 2 и 3: ${equal(2, 3)}`,
    `Произведение [2, 3, 4, 5]: ${product([2, 3, 4, 5])}`,
    ...describeCities(cities),
    `Рекурсивный обход: ${sequence.join(" → ")}`,
].join("\n");
