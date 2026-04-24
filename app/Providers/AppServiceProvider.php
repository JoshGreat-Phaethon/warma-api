<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\Interfaces\FoodInterface;
use App\Contracts\Repositories\FoodRepo;
use App\Contracts\Interfaces\UserInterface;
use App\Contracts\Repositories\UserRepo;

class AppServiceProvider extends ServiceProvider
{
    private array $register = [
        FoodInterface::class => FoodRepo::class,
        UserInterface::class => UserRepo::class
    ];


    


    /**
     * Register any application services.
     */
    public function register(): void
    {
        foreach ($this->register as $abstract => $concrete) {
            $this->app->bind($abstract, $concrete);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
