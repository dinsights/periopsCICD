<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use RCare\FaxAPI\Http\Controllers\FaxController;


Route::prefix('FaxAPI')->group(function () {
    Route::post('/fax/send', [FaxController::class, 'sendFax']);
    Route::get('/fax/user-id', [FaxController::class, 'getFaxUserIdFromToken']);
    Route::post('/fax/upload', [FaxController::class, 'uploadFaxFile']);
    Route::get('/accounts', [FaxController::class, 'getFaxAccounts']);
    Route::get('/faxes/{faxId}', [FaxController::class, 'getFaxById']);
    Route::get('status/{faxId}', [FaxController::class, 'checkFaxStatus']);
    Route::get('received', [FaxController::class, 'receivedFaxes']);
    Route::post('retry/{faxId}', [FaxController::class, 'retryFax']);
    Route::post('webhook/status', [FaxController::class, 'faxWebhook']); // Webhook from Fax.Plus
    Route::get('/fax/received/{faxId}', [FaxController::class, 'getReceivedFaxById']);
    Route::get('/fax/download/{faxId}', [FaxController::class, 'downloadFaxFile']);
    Route::post('/send-vendor-portal', [FaxController::class, 'sendVendorPortal']);
    Route::post('/webhook/register', [FaxController::class, 'registerWebhook']);
    Route::post('/webhook/receive', [FaxController::class, 'handleWebhook']);




          });





?>