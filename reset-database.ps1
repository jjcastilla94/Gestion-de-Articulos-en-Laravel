Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Reseteando Base de Datos Laravel" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Borrando base de datos existente..." -ForegroundColor Yellow
if (Test-Path "database\database.sqlite") {
    Remove-Item "database\database.sqlite" -Force
    Write-Host "Base de datos borrada." -ForegroundColor Green
}

Write-Host ""
Write-Host "Ejecutando migraciones y seeders..." -ForegroundColor Yellow
Write-Host ""

# Si usas Laravel Sail, descomenta la siguiente línea:
# .\vendor\bin\sail artisan migrate:fresh --seed

# Si tienes PHP en el PATH, usa:
# php artisan migrate:fresh --seed

# O ejecuta manualmente:
Write-Host "Por favor, ejecuta manualmente:" -ForegroundColor Yellow
Write-Host "  php artisan migrate:fresh --seed" -ForegroundColor White
Write-Host ""
Write-Host "O si usas Laravel Sail:" -ForegroundColor Yellow
Write-Host "  .\vendor\bin\sail artisan migrate:fresh --seed" -ForegroundColor White
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Base de datos lista para resetear!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan

