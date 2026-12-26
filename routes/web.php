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
use App\Http\Controllers\CollectionController as CollectionController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class,'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::prefix('admin')
->name('admin.')
->middleware(['auth', 'can:admin'])
->group(function () {
    Route::get('/dashboard', function () {return view('admin.dashboard');})->name('index');
    Route::get('/categories',  [CategoiesController::class,'index'])->name('category');
    Route::view('/category', 'admin.categories')->name('view-category');
    Route::post('/categories-create', [CategoiesController::class,'post'])->name('categoriescreate');
    Route::delete('/category/{id}', [CategoiesController::class,'delete'])->name('delete-category');

    // product
    Route::get('/products', [ProductController::class,'index'])->name('products');
    Route::post('/products', [ProductController::class,'store'])->name('product.post');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.delete');
    Route::view('/product', 'admin.product')->name('product');
    Route::view('/create-product','admin.product-create')->name('create-product');
    // 1. Route mở giao diện trang sửa (GET)
    Route::view('/product/{id}/edit', 'admin.product-edit')->name('admin.edit-product');
    Route::get('/product/{id}', [ProductController::class,'get'])->name('product.getProduct');
    // 2. Route nhận dữ liệu cập nhật (PUT)
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('admin.update-product');


    // Xem trước BST trước khi treo lên trang chủ
    Route::get('collections/{collection}/preview', [CollectionController::class, 'preview'])
        ->name('collections.preview');

    // Toàn bộ route CRUD: index, create, store, edit, update, destroy
    Route::resource('collections', CollectionController::class)->except(['show']);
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
Route::get('/categories',  [CategoiesController::class,'index'])->name('category');
Route::view('/product-detail','product-detail')->name('product-detail');
Route::get('/product-detail/{slug}', [UserProductController::class,'getProductSlug'])->name('get-product-by-slug');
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
});


require __DIR__.'/auth.php';
