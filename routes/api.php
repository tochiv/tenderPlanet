<?php

use App\Http\Controllers\Api\CheckTokenApiController;
use App\Http\Controllers\Api\ClientApiController;
use App\Http\Controllers\Api\CompanyProductApiController;
use App\Http\Controllers\Api\DealerApiController;
use App\Http\Controllers\Api\TenderApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('token/', [CheckTokenApiController::class, 'check']);

Route::post('getClients/', [ClientApiController::class, 'index']);

Route::post('clients/', [ClientApiController::class, 'update']);

Route::post('clients/store', [ClientApiController::class, 'store']);

Route::post('getTenders/', [TenderApiController::class, 'index']);

Route::post('tenders', [TenderApiController::class, 'update']);

Route::post('getTendersUpdate', [TenderApiController::class, 'statusUpdate']);

Route::post('getProducts/', [CompanyProductApiController::class, 'index']);

Route::post('products/', [CompanyProductApiController::class, 'update']);

//Route::post('dealer/', [DealerApiController::class, 'updateDealer']);
