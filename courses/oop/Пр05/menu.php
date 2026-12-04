<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';

function navigation(string $current): void
{
    $menu = [
        'Главная' => 'index.php',
        'Контакты' => 'contact.php',
        'О работе' => 'about.php',
        'Проект' => 'project.php',
        'Карта сайта' => 'map.php',
    ];
    echo '<nav aria-label="Основное меню"><ul>';
    foreach ($menu as $label => $href) {
        $active = $current === $href ? ' aria-current="page"' : '';
        echo '<li><a href="' . e($href) . '"' . $active . '>' . e($label) . '</a></li>';
    }
    echo '</ul></nav>';
}
