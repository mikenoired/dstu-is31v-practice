"use strict";


for (const image of document.querySelectorAll(".photo img")) {
    image.onclick = (event) => {
        event.stopPropagation();
        alert(image.getAttribute("src"));
    };
    image.parentElement.onclick = () => alert(image.getAttribute("src"));
}

function setTitle() {
    this.title = this.textContent;
}
function appendAddress() {
    this.append(" (" + this.getAttribute("href") + ")");
}
function appendAddressOnce() {
    appendAddress.call(this);
    this.removeEventListener("mouseover", appendAddressOnce);
}
for (const [selector, handler] of [
    [".with-title", setTitle], [".with-address", appendAddress], [".address-once", appendAddressOnce],
]) {
    for (const link of document.querySelectorAll(selector)) link.addEventListener("mouseover", handler);
}

function showValueOnce() {
    this.removeEventListener("click", showValueOnce);
    alert(this.value);
}
for (const input of document.querySelectorAll(".event-input")) {
    input.addEventListener("blur", () => { document.getElementById("test").textContent = input.value; });
    input.addEventListener("click", showValueOnce);
}

function setRed() {
    this.style.backgroundColor = "red";
    this.removeEventListener("click", setRed);
    this.addEventListener("click", setGreen);
}
function setGreen() {
    this.style.backgroundColor = "green";
    this.removeEventListener("click", setGreen);
    this.addEventListener("click", setRed);
}
for (const tile of document.querySelectorAll(".event-tile")) {
    tile.addEventListener("click", setRed);
    tile.addEventListener("keydown", (event) => {
        if (event.key === "Enter" || event.key === " ") {
            event.preventDefault();
            tile.click();
        }
    });
}

const paragraphs = document.getElementById("paragraphs");
const p = paragraphs.getElementsByTagName("p");
const one = paragraphs.getElementsByClassName("one");
for (const paragraph of p) paragraph.addEventListener("click", () => { paragraph.style.backgroundColor = "pink"; });
for (const paragraph of one) paragraph.addEventListener("click", () => { paragraph.style.fontWeight = "bold"; });
