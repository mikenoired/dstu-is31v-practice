"use strict";


const appended = [1, 2, 3];
appended.push(4, 5, 6);
const prepended = [1, 2, 3];
prepended.unshift(4, 5, 6);
const values = [1, 2, 3, 4, 5];
const removed = [...values];
removed.splice(1, 2);
const extracted = [...values].splice(1, 3);
const inserted = [...values];
inserted.splice(3, 0, "a", "b", "c");
const multiple = [...values];
multiple.splice(1, 0, "a", "b");
multiple.splice(6, 0, "c");
multiple.splice(multiple.length, 0, "e");

const examples = {
    "concat": [1, 2, 3].concat([4, 5, 6]),
    "reverse": [1, 2, 3].reverse(),
    "push": appended,
    "unshift": prepended,
    "shift": ["js", "css", "jq"].shift(),
    "pop": ["js", "css", "jq"].pop(),
    "slice 1–3": values.slice(0, 3),
    "slice 4–5": values.slice(3),
    "splice — удалить": removed,
    "splice — извлечь": extracted,
    "splice — вставить": inserted,
    "splice — три вставки": multiple,
    "sort": [3, 4, 1, 2, 7].sort((a, b) => a - b),
    "Object.keys": Object.keys({ js: "test", jq: "hello", css: "world" }),
};
document.getElementById("result").textContent = Object.entries(examples)
    .map(([label, value]) => `${label}: ${JSON.stringify(value)}`)
    .join("\n");
