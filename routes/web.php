<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AutherController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Routing\RouteGroup;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('cms/')->middleware('guest:admin,auther')->group(function () {
    Route::get('login', [UserAuthController::class, 'showLogin'])->name('view.login');
    Route::post('login', [UserAuthController::class, 'login'])->name('login');

    Route::get('forgot_password', [UserAuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('forgot_password', [UserAuthController::class, 'sendResetLink'])->name('password.email');
    
    Route::get('reset_password/{token}', [UserAuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('reset_password', [UserAuthController::class, 'resetPassword_link'])->name('password.update');

});
Route::prefix('cms/')->middleware('auth:admin,auther')->group(function () {
    Route::get('change_password', [UserAuthController::class, 'changePassword'])->name('password.edit');
    Route::post('update_password', [UserAuthController::class, 'resetPassword'])->name('dashboard.password.update');

});

Route::prefix('cms/')->group(function () {

    Route::get('logout', [UserAuthController::class, 'logout'])->name('logout');
});

Route::prefix('cms/admin/')->group(function () {
    Route::view('', 'dashboard.parent');
    Route::view('temp', 'dashboard.template');
    Route::get('home', [HomeController::class, 'index'])->name('dashboard.home');

    Route::resource('countries', CountryController::class);
    Route::post('countries_update/{id}', [CountryController::class, 'update'])->name('countries_update');
    Route::get('countries_trashed', [CountryController::class, 'trashed'])->name('countries_trashed');
    Route::get('countries_restore/{id}', [CountryController::class, 'restore'])->name('countries_restore');
    Route::DELETE('countries_force/{id}', [CountryController::class, 'force'])->name('countries_force');
    Route::get('countries_restoreAll', [CountryController::class, 'restoreAll'])->name('countries_restoreAll');
    Route::delete('countries_emptyBin', [CountryController::class, 'emptyBin'])->name('countries_emptyBin');



    Route::resource('cities', CityController::class);
    Route::post('cities_update/{id}', [CityController::class, 'update'])->name('cities_update');
    Route::get('cities_trashed', [CityController::class, 'trashed'])->name('cities_trashed');
    Route::get('cities_restore/{id}', [CityController::class, 'restore'])->name('cities_restore');
    Route::DELETE('cities_force/{id}', [CityController::class, 'force'])->name('cities_force');
    Route::get('cities_restoreAll', [CityController::class, 'restoreAll'])->name('cities_restoreAll');
    Route::delete('cities_emptyBin', [CityController::class, 'emptyBin'])->name('cities_emptyBin');


    Route::resource('admins', AdminController::class);
    Route::post('admins_update/{id}', [AdminController::class, 'update'])->name('admins_update');


    Route::resource('authers', AutherController::class);
    Route::post('authers_update/{id}', [AutherController::class, 'update'])->name('authers_update');


    Route::resource('categories', CategoryController::class);
    Route::post('categories_update/{id}', [CategoryController::class, 'update'])->name('categories_update');


    Route::resource('articles', ArticleController::class);
    Route::post('articles_update/{id}', [ArticleController::class, 'update'])->name('articles_update');

});


Route::prefix('Article/')->group(function () {
    Route::get('', [WebsiteController::class, 'index'])->name('website.index');
    Route::get('details/{id}', [WebsiteController::class, 'show'])->name('website.article_details');
    Route::get('list', [WebsiteController::class, 'list'])->name('website.list');
});


