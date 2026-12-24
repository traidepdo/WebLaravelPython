<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Support\Facades\View;
use App\Models\Categories as CategoriesModel;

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
        Gate::define("admin", function (User $user) {
            return $user->hasRole("admin");
        });
        View::composer('components.user.components.header-user', function ($view) {
            $cart = session('cart', []);
            $cartCount = array_sum(array_column($cart, 'quantity'));
            $view->with('cartCount', $cartCount);
        });
        View::composer('components.user.components.header-user', function ($view) {
            $cart = session('cart', []);
            $cartCount = collect($cart)->sum('quantity');

            $navCategories = CategoriesModel::whereNull('parent_id')
                ->with('children')
                ->orderBy('name')
                ->get();

            $view->with(compact('cartCount', 'navCategories'));
        });

    }
}
