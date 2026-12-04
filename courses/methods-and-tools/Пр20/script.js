"use strict";


document.getElementById("compare").onclick = () => {
    const first = prompt("Введите значение x");
    if (first === null) return;
    const second = prompt("Введите значение y");
    if (second === null) return;
    if (!/^[+-]?\d+$/.test(first.trim()) || !/^[+-]?\d+$/.test(second.trim())) {
        alert("Введите два целых числа.");
        return;
    }
    const x = parseInt(first, 10);
    const y = parseInt(second, 10);
    if (!Number.isSafeInteger(x) || !Number.isSafeInteger(y)) alert("Число выходит за допустимые пределы.");
    else if (x === y) alert("Введенные числа равны!");
    else alert("Максимальное число — " + (x > y ? x : y));
};

document.getElementById("password").onclick = () => {
    const password = "js20";
    const answer = prompt("Введите пароль");
    if (answer !== null) alert(answer === password ? "Пароль верен." : "Неверный пароль.");
};

const lines = document.getElementById("lines");
for (let width = 10; width <= 100; width += 10) {
    const line = document.createElement("hr");
    line.style.width = width + "px";
    lines.append(line);
}
