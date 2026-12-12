<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Project-specific wiring. The SaaS core (edisonfv/saas-core) registers
 * itself through package discovery; register here only what belongs to this
 * project, e.g. its own morph map aliases with Relation::morphMap([...]).
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
