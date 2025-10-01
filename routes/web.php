<?php

use App\Http\Controllers\Admin\HomeController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes([
    'register' => false,
]);

Route::prefix('clientarea')
->namespace('Admin')
->middleware(['auth'])
->group(function() {
    Route::get('/', [HomeController::class, 'index'])->name('main.dashboard');
    Route::resource('users', UserController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('organizations', OrganizationController::class);
    Route::resource('products', ProductController::class);
    Route::resource('profile', ProfileController::class);

    // Role
    Route::get('roles/{id}/delete', [App\Http\Controllers\Admin\RoleController::class, 'delete'])->name('roles.delete');
    Route::resource('roles', RoleController::class);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

