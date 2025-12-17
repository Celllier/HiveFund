<?php

namespace App\Providers;

use App\Models\Campaign;
use App\Models\Account;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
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
        Blade::if('admin', function () {
            return Auth::check() && Auth::user()->isAdmin();
        });

        Blade::if('user', function () {
            return Auth::check() && Auth::user()->isUser();
        });

        Blade::if('org', function () {
            return Auth::check() && Auth::user()->isOrganization();
        });

        View::composer('layouts.app', function ($view) {
            $categories = Category::orderBy('name')->get();
            $view->with('categories', $categories);
        });

    }
}
