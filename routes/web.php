<?php

use App\Livewire\HomePage;
use App\Livewire\SearchPage;
use App\Livewire\FavoritesPage;
use App\Livewire\ProfilePage;
use App\Livewire\MyRecipes; // ✅ TAMBAHKAN
use App\Livewire\RecipeDetail;
use App\Livewire\RecipeCreate;
use App\Livewire\ContactPage;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\RecipeApproval;
use App\Livewire\Admin\UsersManagement;
use App\Livewire\Admin\ContactMessages;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', HomePage::class)->name('home');
Route::get('/search', SearchPage::class)->name('search');
Route::get('/contact', ContactPage::class)->name('contact');

/*
|--------------------------------------------------------------------------
| Auth Routes (User Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active'])->group(function () {

    // Recipe Create & My Recipes
    Route::get('/recipe/create', RecipeCreate::class)->name('recipe.create');
    Route::get('/my-recipes', MyRecipes::class)->name('my-recipes'); // ✅ TAMBAHKAN

    // Favorites
    Route::get('/favorites', FavoritesPage::class)->name('favorites');

    // Profile
    Route::get('/profile', ProfilePage::class)->name('profile');

    // Edit Resep
    Route::get('/recipe/{slug}/edit', RecipeCreate::class)->name('recipe.edit');
});

/*
|--------------------------------------------------------------------------
| Recipe Detail (Public) - PALING BAWAH
|--------------------------------------------------------------------------
*/

Route::get('/recipe/{slug}', RecipeDetail::class)->name('recipe.detail');

/*
|--------------------------------------------------------------------------
| Admin Routes (Hanya Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/recipes', RecipeApproval::class)->name('recipes');
    Route::get('/users', UsersManagement::class)->name('users');
    Route::get('/messages', ContactMessages::class)->name('messages');
});


/*
|--------------------------------------------------------------------------
| Logout Route
|--------------------------------------------------------------------------
*/

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('auth');


require __DIR__ . '/auth.php';
