<?php
declare(strict_types=1);

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function pageStart(string $title, string $style = 'style.css'): void
{
    $heading = e($title);
    $css = e($style);
    echo <<<HTML
    <!doctype html>
    <html lang="ru"><head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$heading}</title>
    <link rel="stylesheet" href="{$css}">
    </head><body><main>
    <h1>{$heading}</h1>
    HTML;
}

function pageEnd(): void
{
    echo '</main></body></html>';
}
