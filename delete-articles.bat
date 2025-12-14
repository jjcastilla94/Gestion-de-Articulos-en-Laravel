@echo off
echo ========================================
echo Borrando todos los articulos
echo ========================================
echo.

REM Si usas Laravel Sail:
REM .\vendor\bin\sail artisan tinker --execute="App\Models\Article::truncate();"

REM Si tienes PHP en el PATH:
php delete-all-articles.php

echo.
pause

