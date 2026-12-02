<?php

use App\Http\Controllers\Account\AddressController;
use App\Http\Controllers\Account\OrderController as AccountOrderController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AppearanceController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrito', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrito', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/carrito-vaciar', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/dashboard', function () {
    $user = auth()->user();

    return $user?->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('account.index');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/gracias/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::post('/checkout/{order}/pagar-demo', [CheckoutController::class, 'payDemo'])->name('checkout.pay-demo');

    Route::prefix('mi-cuenta')->name('account.')->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::get('/perfil', [AccountController::class, 'profile'])->name('profile');
        Route::patch('/perfil', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::put('/perfil/password', [AccountController::class, 'updatePassword'])->name('password.update');

        Route::get('/pedidos', [AccountOrderController::class, 'index'])->name('orders.index');
        Route::get('/pedidos/{order}', [AccountOrderController::class, 'show'])->name('orders.show');

        Route::get('/direcciones', [AddressController::class, 'index'])->name('addresses.index');
        Route::post('/direcciones', [AddressController::class, 'store'])->name('addresses.store');
        Route::patch('/direcciones/{address}', [AddressController::class, 'update'])->name('addresses.update');
        Route::delete('/direcciones/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
        Route::patch('/direcciones/{address}/predeterminada', [AddressController::class, 'setDefault'])->name('addresses.default');
    });
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('productos', AdminProductController::class)
        ->except(['show'])
        ->names('products')
        ->parameters(['productos' => 'product']);

    Route::resource('categorias', CategoryController::class)
        ->except(['show'])
        ->names('categories')
        ->parameters(['categorias' => 'category']);

    Route::get('pedidos', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('pedidos/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('pedidos/{order}/estado', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('clientes', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('clientes/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::patch('clientes/{customer}/estado', [CustomerController::class, 'toggle'])->name('customers.toggle');

    Route::get('apariencia', [AppearanceController::class, 'index'])->name('appearance.index');
    Route::post('apariencia', [AppearanceController::class, 'update'])->name('appearance.update');

    Route::resource('banners', BannerController::class)
        ->except(['show'])
        ->names('banners')
        ->parameters(['banners' => 'banner']);

    Route::get('medios', [MediaController::class, 'index'])->name('media.index');
    Route::post('medios', [MediaController::class, 'store'])->name('media.store');
    Route::delete('medios/{medium}', [MediaController::class, 'destroy'])->name('media.destroy');
});

require __DIR__.'/auth.php';
