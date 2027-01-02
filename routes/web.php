<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoiesController;
use App\Http\Controllers\ProductController; 
use App\Http\Controllers\User\ProductController as UserProductController; 
use App\Http\Controllers\User\CartController as CartController;
use App\Http\Controllers\User\AddressController as UserAddressController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\ProfileController as ProfileProfileController;
use App\Http\Controllers\User\WishlistController as UserWishlistController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\CollectionController as CollectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OderController as AdminOrderController;
use App\Http\Controllers\InventoryController as InventoryController;
use App\Http\Controllers\ReviewController as AdminReviewController;
use App\Http\Controllers\UserController as AdminUserController;
use App\Http\Controllers\VoiceAgentController;
use App\Http\Controllers\CollectionBuilderController;
use App\Http\Controllers\User\CollectionController as UserCollectionController;


Route::get('/', [HomeController::class,'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::view('/about', 'about')->name('about');
Route::get('/collections/{slug}', [UserCollectionController::class, 'show'])
    ->name('collections.show');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
});

Route::prefix('admin')
->name('admin.')
->middleware(['auth', 'can:admin'])
->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');
    Route::get('/categories',  [CategoiesController::class,'index'])->name('category');
    Route::view('/category', 'admin.categories')->name('view-category');
    Route::post('/categories-create', [CategoiesController::class,'post'])->name('categoriescreate');
    Route::delete('/category/{id}', [CategoiesController::class,'delete'])->name('delete-category');
    Route::put('/category/{id}', [CategoiesController::class, 'put'])->name('category.update');

    // product
    Route::get('/product', [ProductController::class,'index'])->name('product');
    Route::post('/products', [ProductController::class,'store'])->name('product.post');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.delete');
    Route::view('/create-product','admin.product-create')->name('create-product');
    Route::get('/product/{id}', [ProductController::class,'get'])->name('product.getProduct');
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('admin.update-product');


    // Xem trước BST trước khi treo lên trang chủ
    Route::get('collections/{collection}/preview', [CollectionController::class, 'preview'])
        ->name('collections.preview');

    // Toàn bộ route CRUD: index, create, store, edit, update, destroy
    Route::resource('collections', CollectionController::class)->except(['show']);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('/orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');


    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/{product}', [InventoryController::class, 'show'])->name('inventory.show');
    Route::post('/inventory/{product}/variants', [InventoryController::class, 'storeVariant'])->name('inventory.variants.store');
    Route::patch('/inventory/variants/{variant}', [InventoryController::class, 'updateVariantStock'])->name('inventory.variants.update');

    // Reviews
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/toggle', [AdminReviewController::class, 'toggleApproval'])->name('reviews.toggle');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/roles', [AdminUserController::class, 'updateRoles'])->name('users.update-roles');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Collection Builder routes
    Route::get('/collections/{collection}/builder', [CollectionBuilderController::class, 'edit'])
        ->name('collections.builder');
    Route::post('/collections/{collection}/builder', [CollectionBuilderController::class, 'save'])
        ->name('collections.builder.save');
    Route::post('/collections/{collection}/builder/products', [CollectionBuilderController::class, 'attachProduct'])
        ->name('collections.builder.attach-product');
    Route::post('/builder/upload', [CollectionBuilderController::class, 'uploadImage'])
        ->name('builder.upload');

    });

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// });
// Trang giao diện (không cần controller, không cần function)
Route::view('/products', 'products')->name('view-products');

// API lấy dữ liệu (gọi vào controller)
Route::get('/api/products', [UserProductController::class, 'index'])->name('products.index');
Route::get('/api/search-index', function () {
    $items = cache()->remember('luxe_search_index', now()->addHours(6), function () {
        return \App\Models\Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['name', 'slug']);
    });

    return response()->json($items);
})->name('search.index');
Route::get('/categories',  [CategoiesController::class,'index'])->name('category');
Route::get('/product/{slug}', [UserProductController::class,'getProductSlug'])->name('get-product-by-slug');
Route::middleware(['auth'])
->name('user.')
->group(function () {
    Route::post('/product-detail/add-cart', [UserProductController::class,'addCart'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('view.cart');
    Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'removeCart'])->name('cart.remove');
    Route::get('/addresses', [UserAddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [UserAddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [UserAddressController::class, 'update'])->name('addresses.update');
    Route::patch('/addresses/{address}/default', [UserAddressController::class, 'setDefault'])->name('addresses.default');
    Route::delete('/addresses/{address}', [UserAddressController::class, 'destroy'])->name('addresses.destroy');
    Route::get('/profile', [ProfileProfileController::class,'index'])->name('profile.get');
    Route::put('/profile', [ProfileProfileController::class,'updateInfo'])->name('profile.update');
    Route::put('/profile/changepass', [ProfileProfileController::class,'updatePassword'])->name('profile.password');

    Route::get('/orders', [UserOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [UserOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [UserOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/cancel', [UserOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/review', [UserOrderController::class, 'review'])->name('orders.review');

    Route::get('/wishlist', [UserWishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [UserWishlistController::class, 'toggle'])->name('wishlist.toggle');
});


// AI Shopping Assistant "Luxu"
Route::post('/agent/command', [VoiceAgentController::class, 'command'])
    ->middleware('throttle:30,1')
    ->name('agent.command');

require __DIR__.'/auth.php';
