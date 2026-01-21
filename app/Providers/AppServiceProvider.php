<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Alternative;
use App\Models\Variabel;
use App\Models\Penilaian;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrap();

        View::composer('dashboard', function ($view) {
            $view->with([
                'totalAlternatives' => Alternative::count(),
                'totalVariabel'   => Variabel::count(),
                'totalPenilaian'  => Penilaian::count(),
            ]);
        });
    }

}
