<?php

namespace App\Providers;

use App\Models\Menu;
use Illuminate\Support\Facades\View;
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
    public function boot()
{
    // Share data menu ke semua view
    View::composer('*', function ($view) {
        $menus = Menu::whereNull('parent_id')
                    ->with(['children' => function($q) {
                        $q->orderBy('position');
                    }])
                    ->orderBy('position')
                    ->get();
        $view->with('menus', $menus);
    });
}
}
