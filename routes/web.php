<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\CustomerController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop Routes
Route::prefix('shop')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('shop.index');
    Route::get('/category/{id}', [ShopController::class, 'category'])->name('shop.category');
    Route::get('/product/{id}', [ShopController::class, 'show'])->name('product.show');
    Route::get('/search', [ShopController::class, 'search'])->name('shop.search');
});

Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');

// Cart Routes
Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'index')->name('cart.index');
    Route::post('/cart/add', 'add')->name('cart.add');
    Route::post('/cart/update', 'update')->name('cart.update');
    Route::post('/cart/remove', 'remove')->name('cart.remove');
    Route::post('/cart/clear', 'clear')->name('cart.clear');
});

// Protected Cart Routes
Route::middleware('auth:customer')->group(function () {
    Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});

// Customer Auth Routes
Route::group(['prefix' => 'customer', 'as' => 'customer.'], function () {
    Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login']);
    Route::get('/register', [CustomerAuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register']);
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    
    // Protected Customer Routes
    Route::middleware('auth:customer')->group(function () {
        Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
        Route::put('/profile', [CustomerController::class, 'updateProfile'])->name('profile.update');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Customer Routes
Route::prefix('customer')->name('customer.')->group(function () {
    require __DIR__.'/customer.php';
});

// Authentication Routes
require __DIR__.'/auth.php';

// Shipping (Admin) Routes
use App\Http\Controllers\ShippingController;
Route::resource('shipping', ShippingController::class)->middleware('auth');

// Owner Routes
Route::middleware(['auth', 'owner'])->prefix('owner')->name('owner.')->group(function () {
    // Aktivitas Staf & Pengguna
    Route::get('/activities', [\App\Http\Controllers\Owner\ActivityController::class, 'index'])->name('activities.index');
    
    // Persetujuan Perubahan Data
    Route::prefix('approvals')->name('approvals.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Owner\ApprovalController::class, 'index'])->name('index');
        Route::put('/{id}/approve', [\App\Http\Controllers\Owner\ApprovalController::class, 'approve'])->name('approve');
        Route::put('/{id}/reject', [\App\Http\Controllers\Owner\ApprovalController::class, 'reject'])->name('reject');
    });
});

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');
    
    // Categories Routes
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::post('categories/reorder', [\App\Http\Controllers\Admin\CategoryController::class, 'reorder'])->name('categories.reorder');
    
    // Products Routes
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::post('products/images/upload', [\App\Http\Controllers\Admin\ProductController::class, 'uploadImages'])->name('products.images.upload');
    Route::delete('products/images/{image}', [\App\Http\Controllers\Admin\ProductController::class, 'deleteImage'])->name('products.images.delete');
    Route::post('products/images/reorder', [\App\Http\Controllers\Admin\ProductController::class, 'reorderImages'])->name('products.images.reorder');
    Route::post('products/attributes/add', [\App\Http\Controllers\Admin\ProductController::class, 'addAttribute'])->name('products.attributes.add');
    Route::delete('products/attributes/{attribute}', [\App\Http\Controllers\Admin\ProductController::class, 'deleteAttribute'])->name('products.attributes.delete');
    
    // Customers Routes
    Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class);

    // Orders Routes
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)->except(['create', 'store']);

    // Suppliers Routes
    Route::resource('suppliers', \App\Http\Controllers\Admin\SupplierController::class);

    // Raw Materials Routes
    Route::resource('raw-materials', \App\Http\Controllers\Admin\RawMaterialController::class);
    Route::get('raw-materials/trash', [\App\Http\Controllers\Admin\RawMaterialController::class, 'trash'])->name('raw-materials.trash');
    Route::post('raw-materials/{id}/restore', [\App\Http\Controllers\Admin\RawMaterialController::class, 'restore'])->name('raw-materials.restore');
    Route::delete('raw-materials/{id}/force-delete', [\App\Http\Controllers\Admin\RawMaterialController::class, 'forceDelete'])->name('raw-materials.force-delete');

    // Purchases Routes
    Route::resource('purchases', \App\Http\Controllers\Admin\PurchaseController::class);
    Route::post('purchases/{purchase}/status', [\App\Http\Controllers\Admin\PurchaseController::class, 'updateStatus'])->name('purchases.update-status');

    // Reports Routes
    Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [\App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');
    Route::post('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('orders/{order}/payment-status', [\App\Http\Controllers\Admin\OrderController::class, 'updatePaymentStatus'])->name('orders.payment-status');
    Route::post('orders/{order}/confirmation', [\App\Http\Controllers\Admin\OrderController::class, 'updateConfirmation'])->name('orders.confirmation');
    
    // Permissions Routes
    Route::resource('permissions', \App\Http\Controllers\Admin\PermissionController::class);
});
