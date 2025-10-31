<?php

use App\Http\Controllers\Clients\ClientController;
use App\Http\Controllers\CompanyProducts\CompanyProductsController;
use App\Http\Controllers\Products\ProductController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Settings\SettingsController;
use App\Http\Controllers\TempProduct\TempProductController;
use App\Http\Controllers\Tender\TenderController;
use App\Http\Controllers\Main\MainController;
use App\Http\Controllers\Tender\TenderFetchController;
use App\Http\Controllers\TrashProducts\TrashProductsController;
use App\Http\Controllers\Analytics\AuctionsController;
use Illuminate\Support\Facades\Route;

Route::controller(MainController::class)->middleware('auth')
    ->group(function () {
        Route::get('/', 'index')->name('main');
    });

//Route::get('/', function () {
//    return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

Route::controller(ProfileController::class)->middleware('auth')
    ->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
    });

Route::controller(SettingsController::class)->middleware('auth')
    ->group(function () {
        Route::get('/settings', 'index')->name('settings.main');
        Route::get('/settings/user', 'createUser')->name('user.create');
        Route::post('/settings/user/store', 'storeUser')->name('user.store');
        Route::get('/settings/user/{user}', 'editUser')->name('user.edit');
        Route::put('settings/user/edit/{user}', 'updateUser')->name('user.update');
        Route::delete('/settings/user/delete/{user}', 'deleteUser')->name('user.delete');
        Route::put('/settings/user/deactivation/{user}', 'deactivation')->name('settings.deactivate');
        Route::put('/settings/selection/update/{setting}', 'updateSelections')->name('selection.update');
    });

Route::middleware('auth')
    ->group(function () {
        Route::get('/tenders/search/', [TenderFetchController::class, 'index'])->name('tenders.search');
        Route::get('/tenders/sort/', [TenderFetchController::class, 'sortByStatus'])->name('tenders.sort');
    });

Route::controller(TenderController::class)->middleware('auth')
    ->group(function () {
        Route::get('tenders/', 'index')->name('tenders');
        Route::get('tenders/create/', 'create')->name('tenders.create');
        Route::post('tenders/store/', 'store')->name('tenders.store');
        Route::put('tenders/update/', 'update')->name('tenders.update');
        Route::get('tender/{number}', 'show')->name('tender.show');
        Route::get('tender/{number}/filter', 'filter')->name('tender.filter');
    });

Route::controller(ClientController::class)->middleware('auth')
    ->group(function () {
        Route::get('clients/', 'index')->name('clients');
        Route::get('client/{id}', 'show')->name('client.show');
    });

Route::controller(ProductController::class)->middleware('auth')
    ->group(function () {
        Route::get('products/', 'index')->name('products');
        Route::get('products/{product}', 'edit')->name('product.edit');
        Route::post('products/update/{product}', 'update')->name('product.update');
        Route::get('product/{id}', 'show')->name('product.show');
        Route::post('products/bind', 'bindProducts')->name('products.bind');
    });

Route::controller(TrashProductsController::class)->middleware('auth')
    ->group(function () {
        Route::get('trashProducts/', 'index')->name('trash-products');
        Route::delete('trashProduct/delete/{id}', 'delete')->name('trash-product.delete');
    });

Route::controller(TempProductController::class)->middleware('auth')
    ->group(function () {
        Route::delete('tempProduct/delete/{tempProduct}', 'delete')->name('tempProduct.delete');
        Route::post('tempProduct/claim/{tender}', 'claim')->name('tempProduct.claim');
    });

Route::controller(CompanyProductsController::class)->middleware('auth')
    ->group(function () {
        Route::get('companyProducts/', 'index')->name('companyProducts');
        Route::get('companyProducts/create', 'create')->name('companyProducts.create');
        Route::post('companyProducts/store', 'store')->name('companyProducts.store');
        Route::get('companyProducts/edit/{companyProduct}', 'edit')->name('companyProducts.edit');
        Route::put('companyProducts/update/{companyProduct}', 'update')->name('companyProducts.update');
        Route::delete('companyProducts/delete/{companyProduct}', 'delete')->name('companyProducts.delete');
    });

Route::controller(AuctionsController::class)->middleware('auth')
    ->group(function () {
        Route::get('mytest/{page_id}', 'index');
    });

Route::middleware('auth')->group(function () {
    Route::controller(\App\Http\Controllers\Analytics\TenderController::class)->group(function () {
        Route::get('test/tenders', 'index')->name('analytics.tenders');
    });

    Route::controller(\App\Http\Controllers\Analytics\ProductsController::class)->group(function () {
        Route::get('test/products', 'index')->name('analytics.products');
    });

    Route::controller(\App\Http\Controllers\Analytics\ClientsController::class)->group(function () {
        Route::get('test/clients', 'index')->name('analytics.clients');
        Route::get('test/client/{id}', 'show')->name('test.client.show');
    });

    Route::controller(\App\Http\Controllers\Analytics\WinnersController::class)->group(function () {
        Route::get('test/winners', 'index')->name('analytics.winners');
        Route::get('test/winner/{id}', 'show')->name('test.winner.show');
    });
});
//

Route::controller(\App\Http\Controllers\AnalyticsTemplateController::class)->middleware('auth')
    ->group(function () {
        Route::post('/templates/create', 'create');
        Route::post('/templates/list', 'list');
        Route::post('/templates/get/{page_id}', 'get');
        Route::post('/templates/delete/{templateID}', 'delete');
    });

require __DIR__ . '/auth.php';
