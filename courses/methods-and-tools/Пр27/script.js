"use strict";


const byId = (id) => document.getElementById(id);
function paragraph(text) {
    const element = document.createElement("p");
    element.textContent = text;
    return element;
}

byId("append").onclick = () => byId("page-end").appendChild(paragraph("Строка добавлена в конец страницы."));
byId("insert").onclick = () => byId("insert-area").insertBefore(paragraph("Вставленная строка"), byId("reference"));

const removable = byId("removable");
byId("create").onclick = () => {
    if (!removable.firstElementChild) removable.appendChild(paragraph("Этот узел можно удалить."));
};
byId("remove-known").onclick = () => {
    if (removable.firstElementChild) removable.removeChild(removable.firstElementChild);
};
byId("remove-parent").onclick = () => {
    const node = removable.firstElementChild;
    if (node) node.parentNode.removeChild(node);
};

const items = byId("items");
byId("list-form").onsubmit = (event) => {
    event.preventDefault();
    const input = byId("item");
    const text = input.value.trim();
    if (!text) return;
    const item = document.createElement("li");
    const button = document.createElement("button");
    button.type = "button";
    button.textContent = "Удалить";
    item.append(text + " ", button);
    items.appendChild(item);
    event.currentTarget.reset();
};
items.onclick = (event) => {
    if (event.target.matches("button")) items.removeChild(event.target.closest("li"));
};

const table = byId("table");
byId("row-form").onsubmit = (event) => {
    event.preventDefault();
    const row = table.tBodies[0].insertRow();
    row.insertCell().textContent = row.rowIndex;
    row.insertCell().textContent = byId("entry").value.trim() || "default";
    const checkbox = document.createElement("input");
    checkbox.type = "checkbox";
    checkbox.setAttribute("aria-label", `Отметить строку ${row.rowIndex}`);
    row.insertCell().append(checkbox);
    event.currentTarget.reset();
};

byId("delete-rows").onclick = () => {
    for (let index = table.rows.length - 1; index > 0; index--) {
        if (table.rows[index].cells[2].firstElementChild.checked) table.deleteRow(index);
    }
    for (let index = 1; index < table.rows.length; index++) {
        const row = table.rows[index];
        row.cells[0].textContent = index;
        row.cells[2].firstElementChild.setAttribute("aria-label", `Отметить строку ${index}`);
    }
};
