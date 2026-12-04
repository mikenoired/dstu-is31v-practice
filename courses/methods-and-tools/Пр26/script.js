"use strict";


const byId = (id) => document.getElementById(id);
const intervalValue = byId("interval-value");
const intervalStart = byId("interval-start");
const intervalStop = byId("interval-stop");
let intervalId;

intervalStart.onclick = () => {
    intervalId = setInterval(() => { intervalValue.value = Number(intervalValue.value) + 1; }, 1000);
    intervalStart.disabled = true;
    intervalStop.disabled = false;
};
intervalStop.onclick = () => {
    clearInterval(intervalId);
    intervalStart.disabled = false;
    intervalStop.disabled = true;
};

const schedule = byId("schedule");
schedule.onclick = () => {
    schedule.disabled = true;
    setTimeout(() => {
        alert("!");
        schedule.disabled = false;
    }, 3000);
};

const recursiveValue = byId("recursive-value");
const recursiveStart = byId("recursive-start");
const recursiveStop = byId("recursive-stop");
let recursiveId;

function stopRecursive() {
    clearTimeout(recursiveId);
    recursiveStart.disabled = false;
    recursiveStop.disabled = true;
}

function tick() {
    recursiveValue.value = Number(recursiveValue.value) + 1;
    if (Number(recursiveValue.value) < 10) recursiveId = setTimeout(tick, 1000);
    else stopRecursive();
}

recursiveStart.onclick = () => {
    if (Number(recursiveValue.value) === 10) recursiveValue.value = 1;
    recursiveStart.disabled = true;
    recursiveStop.disabled = false;
    tick();
};
recursiveStop.onclick = stopRecursive;

const texts = ["Первый текст", "Второй текст", "Третий текст"];
const slides = byId("slides");
let slideIndex = 0;
let slideTimeout;

function nextText() {
    slideIndex = (slideIndex + 1) % texts.length;
    byId("slide").textContent = texts[slideIndex];
    slideTimeout = setTimeout(nextText, 1000);
}

slides.onclick = () => {
    if (slideTimeout === undefined) {
        slideTimeout = setTimeout(nextText, 1000);
        slides.textContent = "Приостановить";
    } else {
        clearTimeout(slideTimeout);
        slideTimeout = undefined;
        slides.textContent = "Продолжить";
    }
};
slideTimeout = setTimeout(nextText, 1000);
