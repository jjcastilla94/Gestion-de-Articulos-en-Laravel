<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Article;

echo "========================================\n";
echo "Borrando todos los artículos...\n";
echo "========================================\n\n";

$count = Article::count();
echo "Artículos encontrados: $count\n\n";

if ($count > 0) {
    Article::truncate();
    echo "✓ Todos los artículos han sido borrados exitosamente.\n";
} else {
    echo "No hay artículos para borrar.\n";
}

echo "\n========================================\n";
echo "Proceso completado.\n";
echo "========================================\n";

