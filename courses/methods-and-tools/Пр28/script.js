"use strict";


document.querySelector(".text").classList.add("size-40", "color-red", "bg-yellow");

const first = document.getElementById("first");
const second = document.getElementById("second");
const status = document.getElementById("status");
let firstTimeout;
let secondTimeout;

function run() {
    clearTimeout(firstTimeout);
    clearTimeout(secondTimeout);
    first.classList.remove("changed");
    second.classList.remove("changed");
    status.textContent = "Оба прямоугольника в исходном состоянии.";
    firstTimeout = setTimeout(() => {
        first.classList.add("changed");
        status.textContent = "Прошло 2 секунды. Изменился первый прямоугольник.";
    }, 2000);
    secondTimeout = setTimeout(() => {
        first.classList.remove("changed");
        second.classList.add("changed");
        status.textContent = "Прошло 4 секунды. Изменился второй прямоугольник.";
    }, 4000);
}

document.getElementById("restart").onclick = run;
run();
