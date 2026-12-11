@echo off
cd /d "%~dp0"
set "PHP_DIR=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64"
if exist "%PHP_DIR%\php.exe" (
    set "PATH=%PHP_DIR%;%PATH%"
)
echo Menjalankan server Laravel di http://127.0.0.1:8000 ...
php artisan serve
pause
