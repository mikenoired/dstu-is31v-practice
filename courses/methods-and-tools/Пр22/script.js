"use strict";


const calculator = document.getElementById("calculator");
const out = document.getElementById("out");
const inputs = [document.getElementById("n1"), document.getElementById("n2")];

function plus(a, b) { return a + b; }
function minus(a, b) { return a - b; }
function times(a, b) { return a * b; }
function divide(a, b) { return a / b; }
const operations = { plus, minus, times, divide };

for (const input of inputs) {
    input.addEventListener("input", () => {
        input.removeAttribute("aria-invalid");
        out.textContent = "Результат:";
    });
}

calculator.addEventListener("submit", (event) => {
    event.preventDefault();
    const operation = event.submitter?.value ?? "plus";
    const numbers = [];
    for (const input of inputs) {
        const value = input.value.trim().replace(",", ".");
        const number = Number(value);
        if (!/^[+-]?(?:\d+(?:\.\d*)?|\.\d+)$/.test(value) || !Number.isFinite(number)) {
            input.setAttribute("aria-invalid", "true");
            out.textContent = "Заполните оба поля корректными числами.";
            input.focus();
            return;
        }
        numbers.push(number);
    }
    if (operation === "divide" && numbers[1] === 0) {
        inputs[1].setAttribute("aria-invalid", "true");
        out.textContent = "Деление на ноль невозможно.";
        inputs[1].focus();
        return;
    }
    const result = operations[operation](...numbers);
    out.textContent = Number.isFinite(result) ? "Результат: " + result : "Результат вне диапазона.";
});
