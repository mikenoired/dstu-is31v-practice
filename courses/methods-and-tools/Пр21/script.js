"use strict";


const a = 10;
const b = 3;
const remainder = a % b;
const st = Math.pow(2, 10);
let cubeSum = 0;
for (const value of [4, 2, 5, 19, 13, 0, 10]) {
    cubeSum += Math.pow(value, 3);
}
const root379 = Math.sqrt(379);
const root587 = Math.sqrt(587);
const values = [4, -2, 5, 19, -130, 0, 10];

function randomInteger(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

function render() {
    const sample = [];
    for (let index = 0; index < 10; index++) sample.push(randomInteger(1, 100));

    document.getElementById("result").textContent = [
        remainder ? `${a} / ${b}: Делится с остатком ${remainder}` : `${a} / ${b}: Делится, результат ${a / b}`,
        `2¹⁰ = ${st}`,
        `√245 = ${Math.sqrt(245)}`,
        `Корень суммы кубов (${cubeSum}) = ${Math.sqrt(cubeSum)}`,
        `√379: до целых ${Math.round(root379)}, десятых ${root379.toFixed(1)}, сотых ${root379.toFixed(2)}`,
        `√587: вверх ${Math.ceil(root587)}, вниз ${Math.floor(root587)}`,
        `Минимум ${Math.min(...values)}, максимум ${Math.max(...values)}`,
        `Случайное целое от 1 до 100: ${randomInteger(1, 100)}`,
        `10 случайных чисел: ${sample.join(", ")}`,
    ].join("\n");
}

document.getElementById("refresh").onclick = render;
render();
