<?php

namespace App\Providers;

use App\Models\Subscriber; // Імпортуйте модель
use App\Policies\SubscriberPolicy; // Імпортуйте політику
use Illuminate\Support\Facades\Gate; // Додайте цей фасад
use Illuminate\Support\ServiceProvider;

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
        // Явна реєстрація політики
        Gate::policy(Subscriber::class, SubscriberPolicy::class);
    }
}