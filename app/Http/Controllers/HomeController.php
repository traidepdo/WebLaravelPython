<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $homeCollections = Collection::where('is_active', true)
            ->where('show_on_home', true)
            ->with(['featuredProducts', 'products'])
            ->latest()
            ->get();

        $productTrend = Product::query()->with(['primaryimage'])->orderByDesc('id')->take(4)->get();

        $wishlistIds = auth()->check()
            ? auth()->user()->wishlists()->pluck('product_id')->all()
            : [];

        return view('index', compact('homeCollections', 'productTrend', 'wishlistIds'));
    }
}
