<?php

namespace Modules\Leads\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Leads\Repositories\Interfaces\LeadRepositoryInterface;
use Modules\Leads\Repositories\LeadRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->bind(
            abstract: LeadRepositoryInterface::class,
            concrete: LeadRepository::class
        );
    }
}
