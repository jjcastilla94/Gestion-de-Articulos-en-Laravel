<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Article;

class DeleteAllArticles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'articles:delete-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Borra todos los artículos de la base de datos';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = Article::count();
        
        if ($count === 0) {
            $this->info('No hay artículos para borrar.');
            return 0;
        }

        if ($this->confirm("¿Estás seguro de que quieres borrar los {$count} artículos?")) {
            Article::truncate();
            $this->info("✓ Se han borrado {$count} artículos exitosamente.");
            return 0;
        }

        $this->info('Operación cancelada.');
        return 0;
    }
}

