"use strict";


const byId = (id) => document.getElementById(id); // Получаем DOM-элемент по id.
const strip = byId("strip"); // Находим ручную полосу.
const automaticStrip = byId("automatic-strip"); // Находим автоматическую полосу.
automaticStrip.append(...Array.from(strip.children, (image) => image.cloneNode(true))); // Копируем изображения во вторую полосу.
const step = 128; // Ширина одного изображения в пикселях.
let manualPosition = 0; // Ручная полоса начинается с первого изображения.
let automaticPosition = 0; // Автоматическая полоса имеет собственную позицию.
let stripTimer; // Здесь хранится идентификатор таймера полосы.

function shift(element, position, direction) { // Сдвигаем полосу и возвращаем новую позицию.
    const visible = Math.ceil(element.parentElement.clientWidth / step); // Считаем полные и частично видимые изображения.
    const positions = element.children.length - visible + 1; // Находим число допустимых положений.
    const next = (position + direction + positions) % positions; // Зацикливаем сдвиг на границах.
    element.style.left = `${-next * step}px`; // Задаём отступ полосы в пикселях.
    return next; // Запоминаем положение для следующего шага.
} // Завершаем функцию сдвига.

byId("left").onclick = () => { manualPosition = shift(strip, manualPosition, 1); }; // Левый сдвиг открывает следующий кадр.
byId("right").onclick = () => { manualPosition = shift(strip, manualPosition, -1); }; // Правый сдвиг открывает предыдущий кадр.

function nextStripFrame() { // Выполняем очередной автоматический сдвиг.
    automaticPosition = shift(automaticStrip, automaticPosition, 1); // Двигаем полосу на один кадр.
    stripTimer = setTimeout(nextStripFrame, 1000); // Планируем следующий шаг через секунду.
} // Завершаем обработчик таймера.

const names = ["Земля", "Марс", "Юпитер", "Сатурн", "Луна"]; // Подписи пяти фотографий.
const gallery = byId("gallery"); // Элемент большого слайда.
let photoIndex = 0; // Первым показываем Землю.
let galleryTimer; // Здесь хранится идентификатор таймера фотографий.

function showPhoto(direction) { // Переключаем одну широкую фотографию.
    photoIndex = (photoIndex + direction + names.length) % names.length; // Переходим по кругу.
    gallery.src = `gallery/${photoIndex + 1}.jpg`; // Подставляем адрес локальной фотографии.
    gallery.alt = names[photoIndex]; // Обновляем альтернативный текст.
    byId("caption").textContent = `${photoIndex + 1} из ${names.length} · ${names[photoIndex]}`; // Выводим номер и подпись.
} // Завершаем обновление кадра.

function nextGalleryFrame() { // Показываем следующий слайд автоматически.
    showPhoto(1); // Сдвигаемся на одну позицию.
    galleryTimer = setTimeout(nextGalleryFrame, 3000); // Ждём перед следующим слайдом.
} // Завершаем обработчик автопоказа.

byId("prev").onclick = () => showPhoto(-1); // Кнопка переключает на предыдущее фото.
byId("next").onclick = () => showPhoto(1); // Кнопка переключает на следующее фото.
byId("toggle-strip").onclick = (event) => { // Кнопка управляет таймером полосы.
    if (stripTimer === undefined) { // Если автопоказ остановлен, запускаем задержку.
        stripTimer = setTimeout(nextStripFrame, 1000); // Назначаем таймер.
        event.currentTarget.textContent = "Приостановить полосу"; // Обновляем подпись кнопки.
    } else { // Если таймер активен, отменяем его.
        clearTimeout(stripTimer); // Удаляем ожидающий вызов.
        stripTimer = undefined; // Запоминаем, что таймер выключен.
        event.currentTarget.textContent = "Продолжить полосу"; // Обновляем подпись кнопки.
    } // Завершаем выбор режима.
}; // Завершаем обработчик кнопки полосы.
byId("toggle-gallery").onclick = (event) => { // Кнопка управляет таймером фотографий.
    if (galleryTimer === undefined) { // Если показ остановлен, запускаем его.
        galleryTimer = setTimeout(nextGalleryFrame, 3000); // Назначаем таймер.
        event.currentTarget.textContent = "Приостановить фото"; // Обновляем подпись кнопки.
    } else { // Если показ активен, останавливаем его.
        clearTimeout(galleryTimer); // Отменяем ожидающий переход.
        galleryTimer = undefined; // Запоминаем состояние паузы.
        event.currentTarget.textContent = "Продолжить фото"; // Обновляем подпись кнопки.
    } // Завершаем выбор режима.
}; // Завершаем обработчик кнопки галереи.

stripTimer = setTimeout(nextStripFrame, 1000); // Планируем первый сдвиг полосы.
galleryTimer = setTimeout(nextGalleryFrame, 3000); // Планируем первое переключение фото.
