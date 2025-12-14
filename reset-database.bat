@echo off
echo ========================================
echo Reseteando Base de Datos Laravel
echo ========================================
echo.

echo Borrando base de datos existente...
if exist "database\database.sqlite" del "database\database.sqlite"

echo.
echo Ejecutando migraciones y seeders...
echo.

REM Si usas Laravel Sail:
REM .\vendor\bin\sail artisan migrate:fresh --seed

REM Si tienes PHP en el PATH:
php artisan migrate:fresh --seed

echo.
echo ========================================
echo Base de datos reseteada exitosamente!
echo ========================================
pause

