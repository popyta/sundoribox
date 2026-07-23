<?php

use Illuminate\Support\Facades\Route;

/* =========================
    CONTROLLERS
========================= */
use App\Http\Controllers\{
    HomeController, NavbarController, ProfileController, CartController,
    WalletController, OrderController, ProductController, CategoryController,
    CheckoutController, ReviewController
};

/* =========================
    REVIEWS
========================= */
Route::post('/review/store', [ReviewController::class, 'store'])->name('review.store');
Route::post('/review/{id}/react', [ReviewController::class, 'react'])->name('review.react');
Route::delete('/review/{id}', [ReviewController::class, 'destroy'])->name('review.destroy');
Route::post('/review/{id}/reply', [ReviewController::class, 'reply'])->name('review.reply');

/* =========================
    HOME & PRODUCTS
========================= */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// এখানে মেথডের নাম এবং রাউট নেম ঠিক করে দেওয়া হয়েছে
Route::get('/product/{id}', [ProductController::class, 'showProductPage'])->name('product.details');

/* =========================
    CATEGORIES
========================= */
Route::get('/all-categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('category.show');
Route::get('/api/category/{slug}', [CategoryController::class, 'ajax']);

/* =========================
    SEARCH & NAV
========================= */
Route::get('/search', [ProductController::class, 'search'])->name('search');
Route::get('/navbar', [NavbarController::class, 'index'])->name('navbar');

/* =========================
    CART SYSTEM
========================= */
Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/remove', [CartController::class, 'remove'])->name('cart.remove');
});

/* =========================
    CHECKOUT (AUTH REQUIRED)
========================= */
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/place', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
});

/* =========================
    AUTH ROUTES
========================= */
require __DIR__.'/auth.php';

/* =========================
    VERIFIED USERS ONLY
========================= */
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});