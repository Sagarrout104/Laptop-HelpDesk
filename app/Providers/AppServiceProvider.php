<?php

namespace App\Providers;

use App\Models\Laptop;
use App\Models\Ticket;
use App\Policies\LaptopPolicy;
use App\Policies\TicketPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Laptop::class, LaptopPolicy::class);
        Gate::policy(Ticket::class, TicketPolicy::class);
    }
}
