<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use RCare\FaxAPI\Http\Controllers\FaxController;


Route::prefix('FaxAPI')->group(function () {
      Route::post('/fax/send', [FaxController::class, 'sendFax']);
      Route::get('/fax/user-id', [FaxController::class, 'getFaxUserIdFromToken']);
      Route::post('/fax/upload', [FaxController::class, 'uploadFaxFile']);
      Route::get('/accounts', [FaxController::class, 'getFaxAccounts']);
          });





?>