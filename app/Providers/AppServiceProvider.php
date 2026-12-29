<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Support\Facades\View;
use App\Models\Brand;
use App\Models\Categories as CategoriesModel;
use App\Models\Collection;
use App\Models\ProductVariant;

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

            $navCollections = Collection::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'slug']);

            $view->with(compact('cartCount', 'navCategories', 'navCollections'));
        });

        View::composer('products', function ($view) {
            $filterCategories = CategoriesModel::orderBy('name')->get(['id', 'name', 'slug']);
            $filterBrands = Brand::orderBy('name')->get(['id', 'name', 'slug']);
            $filterCollections = Collection::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);
            $filterSizes = ProductVariant::query()
                ->whereNotNull('size')
                ->where('size', '!=', '')
                ->distinct()
                ->orderBy('size')
                ->pluck('size');
            $filterColors = ProductVariant::query()
                ->whereNotNull('color')
                ->where('color', '!=', '')
                ->distinct()
                ->orderBy('color')
                ->pluck('color');

            $view->with(compact('filterCategories', 'filterBrands', 'filterCollections', 'filterSizes', 'filterColors'));
        });
        View::composer('index', function ($view) {
            $categories = CategoriesModel::withCount('products')
                ->orderByDesc('products_count')
                ->take(3)
                ->get();

            $view->with('categories', $categories);
        });



    }
}
