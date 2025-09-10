<?php
namespace App\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
use App\Infrastructure\Adapters\Database\Eloquent\Repository\EloquentPartidoPoliticoRepositoryAdapter;

class PartidoPoliticoServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(PartidoPoliticoRepositoryPort::class, EloquentPartidoPoliticoRepositoryAdapter::class);
    }

    public function boot() {}
}
