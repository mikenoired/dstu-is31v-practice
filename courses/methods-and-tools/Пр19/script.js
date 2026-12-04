"use strict";


const result = document.getElementById("result");

document.getElementById("greet").onclick = () => alert("Привет,\njavascript!");
document.getElementById("ask").onclick = () => {
    const name = prompt("Как Вас зовут?");
    if (name?.trim()) alert(name.trim());
    else result.textContent = "Имя не введено.";
};
document.getElementById("choice").onclick = () => {
    const accepted = confirm("Нажмите ОК или Отмена");
    alert(accepted ? "ОК" : "Отмена");
};
document.getElementById("confirm-name").onclick = () => {
    const name = prompt("Введите свое имя");
    if (!name?.trim()) {
        result.textContent = "Имя не введено.";
        return;
    }
    if (confirm("Введенное имя правильное?")) alert("Здравствуйте, " + name.trim());
    else result.textContent = "Имя не подтверждено.";
};
