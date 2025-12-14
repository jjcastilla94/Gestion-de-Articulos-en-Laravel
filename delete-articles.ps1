Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Borrando todos los artículos" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Opción 1: Si usas Laravel Sail
# .\vendor\bin\sail artisan tinker --execute="App\Models\Article::truncate();"

# Opción 2: Si tienes PHP en el PATH
# php delete-all-articles.php

# Opción 3: Usar artisan directamente
Write-Host "Ejecutando comando para borrar artículos..." -ForegroundColor Yellow
Write-Host ""
Write-Host "Por favor, ejecuta uno de estos comandos:" -ForegroundColor Yellow
Write-Host ""
Write-Host "Si usas Laravel Sail:" -ForegroundColor Cyan
Write-Host "  .\vendor\bin\sail artisan tinker --execute=\"App\Models\Article::truncate();\"" -ForegroundColor White
Write-Host ""
Write-Host "Si tienes PHP local:" -ForegroundColor Cyan
Write-Host "  php artisan tinker --execute=\"App\Models\Article::truncate();\"" -ForegroundColor White
Write-Host ""
Write-Host "O ejecuta el script:" -ForegroundColor Cyan
Write-Host "  php delete-all-articles.php" -ForegroundColor White
Write-Host ""

