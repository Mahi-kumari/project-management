<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\UserRepositoryInterface;
use App\Contracts\EmployeeRepositoryInterface;
use App\Contracts\ProjectRepositoryInterface;
use App\Contracts\EmployeeProjectRepositoryInterface;
use App\Repositories\UserRepository;
use App\Repositories\EmployeeRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\EmployeeProjectRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(EmployeeRepositoryInterface::class, EmployeeRepository::class);
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(EmployeeProjectRepositoryInterface::class, EmployeeProjectRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
