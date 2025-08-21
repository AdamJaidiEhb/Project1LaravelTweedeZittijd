<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminNewsController;
use App\Http\Controllers\AdminFaqController;
use App\Http\Controllers\ContactController;   // <-- toevoegen
use App\Http\Controllers\FaqController;


Route::get('/news/create', [NewsController::class, 'create']);
Route::get('/faq', [FaqController::class,'index'])->name('faq.index');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/edit', [ProfileController::class, 'update'])->name('profile.update');
});

// Publiek profiel (via username)
Route::get('/profile/{user:username}', [ProfileController::class, 'show'])->name('profile.show');

Route::resource('news', NewsController::class)->only(['index','show']);
Route::middleware('auth')->group(function () {
    Route::resource('news', NewsController::class)->only(['create','store','edit','update','destroy']);
});

// Admin CRUD
Route::middleware(['auth','admin'])->group(function () {
    Route::resource('faq', FaqController::class)->except(['index','show']);
});


Route::get('/contact', [ContactController::class,'showForm'])->name('contact.form');
Route::post('/contact', [ContactController::class,'submit'])->name('contact.submit');

Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    Route::resource('news', AdminNewsController::class)->except(['show']);
    Route::resource('faq', AdminFaqController::class);

    // ⬇️ Bind op id i.p.v. username, zodat ook users zonder username werken
    Route::resource('users', \App\Http\Controllers\AdminUserController::class)
         ->only(['index','create','store','edit','update'])
         ->scoped(['user' => 'id']); // <— belangrijk

    Route::patch('users/{user:id}/toggle-admin', [\App\Http\Controllers\AdminUserController::class, 'toggleAdmin'])
        ->name('users.toggle-admin'); // <— ook op id

        Route::resource('faq-categories', \App\Http\Controllers\AdminFaqCategoryController::class)->except(['show']);
});


require __DIR__.'/auth.php';
