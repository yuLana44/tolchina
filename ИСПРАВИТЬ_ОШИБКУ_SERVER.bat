@echo off
chcp 65001 >nul
echo Копирование server.php в vendor...
php "%~dp0create_server_php.php"
if %errorlevel% equ 0 (
    echo.
    echo Готово. Обновите страницу в браузере.
) else (
    echo.
    echo Если PHP не найден: откройте OSPanel, в меню найдите путь к php.exe
    echo и выполните в командной строке:
    echo   "ПУТЬ_К_php.exe" "%~dp0create_server_php.php"
    echo.
    echo Либо создайте файл вручную:
    echo 1. Скопируйте содержимое файла bootstrap\server.php
    echo 2. Сохраните как: vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
)
pause
