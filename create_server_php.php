<?php

/**
 * Однократный скрипт: копирует bootstrap/server.php в vendor,
 * чтобы исчезла ошибка "не удалось открыть требуемый файл ... server.php"
 *
 * Запуск из корня проекта: php create_server_php.php
 */

$source = __DIR__ . '/bootstrap/server.php';
$dest   = __DIR__ . '/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';

if (!is_file($source)) {
    echo "Файл не найден: $source\n";
    exit(1);
}

$dir = dirname($dest);
if (!is_dir($dir)) {
    echo "Папка не найдена: $dir\n";
    exit(1);
}

if (copy($source, $dest)) {
    echo "Готово: server.php создан в vendor.\n";
    echo "Можно удалить этот скрипт: create_server_php.php\n";
    exit(0);
}

echo "Ошибка: не удалось записать файл. Запустите скрипт от имени администратора или создайте файл вручную.\n";
echo "Путь: $dest\n";
exit(1);
