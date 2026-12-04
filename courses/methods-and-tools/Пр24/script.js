"use strict";


function extract(text, start, length) {
    const end = start + length;
    return [text.substr(start, length), text.substring(start, end), text.slice(start, end)].join(" / ");
}

const date = "2025-12-31";
const [year, month, day] = date.split("-");
const phrase = "я учу javascript!";
const study = phrase.indexOf("учу");

document.getElementById("result").textContent = [
    `Глобальная замена: ${"aaa@bbb@ccc".replace(/@/g, "!")}`,
    `Извлечение bbb (substr / substring / slice): ${extract("aaa bbb ccc", 4, 3)}`,
    `Дата: ${day}/${month}/${year}`,
    `Верхний регистр: ${"js".toUpperCase()}`,
    `Нижний регистр: ${"JS".toLowerCase()}`,
    `join: ${["я", "учу", "javascript", "!"].join("+")}`,
    `Длина строки: ${phrase.length}`,
    `Извлечение «учу»: ${extract(phrase, study, 3)}`,
    `Извлечение «javascript»: ${extract(phrase, phrase.indexOf("javascript"), 10)}`,
    `Индекс «учу» (от нуля): ${study}`,
].join("\n");
