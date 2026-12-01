<?php
use App\Http\Controllers\{ShopController, CartController, OrderController, CustomRequestController, AuthController};
use App\Http\Controllers\Admin\{ProductController as AdminProduct, OrderController as AdminOrder, CustomRequestController as AdminCustom};
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/produk/{product}', [ShopController::class, 'show'])->name('product.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/keranjang/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/pesan', [OrderController::class, 'store'])->name('order.store');
Route::get('/pesanan/{code}', [OrderController::class, 'show'])->name('order.show');

Route::get('/custom-order', [CustomRequestController::class, 'create'])->name('custom.create');
Route::post('/custom-order', [CustomRequestController::class, 'store'])->name('custom.store');

Route::get('/masuk', [AuthController::class, 'form'])->name('login');
Route::post('/masuk', [AuthController::class, 'login']);
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.products.index'))->name('home');
    Route::resource('products', AdminProduct::class)->except('show');
    Route::get('orders', [AdminOrder::class, 'index'])->name('orders');
    Route::patch('orders/{order}', [AdminOrder::class, 'update'])->name('orders.update');
    Route::get('custom', [AdminCustom::class, 'index'])->name('custom');
    Route::patch('custom/{customRequest}', [AdminCustom::class, 'update'])->name('custom.update');
});
