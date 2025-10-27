<?php

namespace Modules\Clients\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Clients\Repositories\ClientRepository;
use Modules\Clients\Repositories\Interfaces\ClientRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->bind(
            abstract: ClientRepositoryInterface::class,
            concrete: ClientRepository::class
        );
    }
}
