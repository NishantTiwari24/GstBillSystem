<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BillController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PartyController;

//For Login Page
Route::get('/', [LoginController::class, 'index'])->name('login');
Route::redirect('/Login', '/');
Route::post('/Login', [LoginController::class, 'login'])->name('login');

//For Registration Page
Route::get('/Registration', [LoginController::class, 'showRegistrationForm'])->name('registration');
Route::post('/Registration', [LoginController::class, 'register'])->name('register');

//For Admin Page
Route::prefix('admin')
    ->middleware(AdminMiddleware::class)
    ->as('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/Dashboard', 'index')->name('dashboard');
        Route::get('/Logout', 'logout')->name('logout');
        //For Party Management
        Route::prefix('party')
            ->as('parties.')
            ->controller(PartyController::class)
            ->group(function ()  {
                Route::get('/', 'index')->name('index');
                Route::get('/Create', 'create')->name('create');
                Route::post('/Store', 'store')->name('store');
                Route::get('/{partyId}/Edit', 'edit')->name('edit');
                Route::put('/{partyId}/Update', 'update')->name('update');
                Route::delete('/{partyId}/Delete', 'destroy')->name('delete');
            });
        //For Billing Management
        Route::prefix('billing')
            ->as('billing.')
            ->controller(BillController::class)
            ->group(function ()  {
                Route::get('/', 'index')->name('index');
                Route::get('/Create', 'create')->name('create');
                Route::post('/Store', 'store')->name('store');
                Route::get('/{billId}/Edit', 'edit')->name('edit');
                Route::put('/{billId}/Update', 'update')->name('update');
                Route::delete('/{billId}/Delete', 'destroy')->name('delete');
                Route::get('/{billId}/Invoice', action: 'invoice')->name('invoice');
            });
    });


Route::get('/User', function () {
    return view('Admin_Page.Web_pages.user');
})->name('user');