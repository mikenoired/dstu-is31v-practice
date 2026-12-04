<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';

function openData(string $path, string $mode)
{
    $file = @fopen($path, $mode);
    if ($file === false) {
        throw new RuntimeException('Не удалось открыть файл.');
    }
    return $file;
}

function readFileLines($file): string
{
    $text = '';
    while (($line = fgets($file)) !== false) {
        $text .= $line;
    }
    if (!feof($file)) {
        throw new RuntimeException('Не удалось прочитать файл полностью.');
    }
    return $text;
}

function writeAll($file, string $text): void
{
    if (fwrite($file, $text) !== strlen($text) || !fflush($file)) {
        throw new RuntimeException('Не удалось полностью записать данные.');
    }
}

function editData(string $operation, string $value): array
{
    $path = __DIR__ . '/f1_1.txt';
    // Отдельный файл блокировки сохраняет один и тот же inode при rename().
    $lock = openData($path . '.lock', 'c');
    try {
        if (!flock($lock, LOCK_EX)) {
            throw new RuntimeException('Не удалось заблокировать файл.');
        }
        if ($operation === 'append') {
            $file = openData($path, 'a+');
            try {
                rewind($file);
                $before = readFileLines($file);
                $separator = $before === '' || str_ends_with($before, "\n") ? '' : "\n";
                writeAll($file, $separator . $value . "\n");
            } finally {
                fclose($file);
            }
        } else {
            $file = openData($path, 'rb');
            try {
                $before = readFileLines($file);
            } finally {
                fclose($file);
            }
            $lines = $before === '' ? [] : explode("\n", $before);
            if ($before !== '' && str_ends_with($before, "\n")) {
                array_pop($lines);
            }
            $index = (int) $value - 1;
            if (!array_key_exists($index, $lines)) {
                throw new OutOfBoundsException('В файле нет строки с таким номером.');
            }
            unset($lines[$index]);
            $result = $lines ? implode("\n", $lines) . "\n" : '';
            $temp = tempnam(__DIR__, 'f1-');
            if ($temp === false) {
                throw new RuntimeException('Не удалось создать временный файл.');
            }
            try {
                $target = openData($temp, 'wb');
                try {
                    writeAll($target, $result);
                } finally {
                    fclose($target);
                }
                if (!@rename($temp, $path)) {
                    throw new RuntimeException('Не удалось заменить исходный файл.');
                }
            } finally {
                if (is_file($temp)) {
                    unlink($temp);
                }
            }
        }
        $file = openData($path, 'rb');
        try {
            return [$before, readFileLines($file)];
        } finally {
            fclose($file);
        }
    } finally {
        fclose($lock);
    }
}
