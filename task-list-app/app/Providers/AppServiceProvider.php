<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Contracts\Services\TaskServiceInterface::class, \App\Services\TaskService::class);
        $this->app->bind(\App\Contracts\Dao\TaskDaoInterface::class, \App\Dao\TaskDao::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
