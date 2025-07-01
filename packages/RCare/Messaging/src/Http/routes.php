<?php

use RCare\Messaging\Http\Controllers\PushNotificationController;
/*
|--------------------------------------------------------------------------
| RCare / Messaging Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::prefix('messaging')->group(function () { 
    Route::middleware(["auth", "web"])->group(function () { 
        Route::get('/message-log', function(){
            return view('Messaging::chat');
        })->name('message.log');
        
        Route::get('/message-log/search/{practicesgrpid}/{practice}/{caremanager}/{module}/{fromdate}/{todate}/{status}', 'RCare\Messaging\Http\Controllers\MessageLogController@MessageLog')->name('message.log.search');

        Route::post('/view-message', 'RCare\Messaging\Http\Controllers\MessageLogController@ViewMessage')->name('view.message');
        Route::post('/resend-message', 'RCare\Messaging\Http\Controllers\MessageLogController@resendMessage')->name('resend.message');
        Route::post('/get-message', 'RCare\Messaging\Http\Controllers\MessageLogController@getMessage')->name('get.message');
        Route::post('/get-message-history', 'RCare\Messaging\Http\Controllers\MessageLogController@getMessageHistory')->name('get.message.history');
        Route::post('/send-message', 'RCare\Messaging\Http\Controllers\MessageLogController@sendMessage')->name('send.message');
        Route::get('/get-message-count/{id}', 'RCare\Messaging\Http\Controllers\MessageLogController@getMessageCount')->name('get.message.count');
        Route::get('/get-message-counts', 'RCare\Messaging\Http\Controllers\MessageLogController@getIncomingMessageCount')->name('get.message.counts');
        Route::get('/get-user-list/{val}/{id}', 'RCare\Messaging\Http\Controllers\MessageLogController@getUserList')->name('get.user.list');
        Route::get('/get-user-concent/{val}', 'RCare\Messaging\Http\Controllers\MessageLogController@getContactDetail')->name('get.user.concent');
        Route::post('/update-concent-data', 'RCare\Messaging\Http\Controllers\MessageLogController@updateDetalis')->name('update.concent.data');

    // Push Notification Routes - Using web middleware to ensure session is available
        Route::get('/push-notifications/public-key', [PushNotificationController::class, 'getPublicKey']);
        Route::post('/push-notifications/subscribe', [PushNotificationController::class, 'subscribe']);
        Route::post('/push-notifications/unsubscribe', [PushNotificationController::class, 'unsubscribe']);
        Route::post('/push-notifications/test', [PushNotificationController::class, 'testNotification']);
        Route::post('/get-patient-number', 'RCare\Messaging\Http\Controllers\MessageLogController@getPatientNumber');
        Route::post('/update-message-notify-counts', 'RCare\Messaging\Http\Controllers\MessageLogController@updateNotifyMessageCount')->name('update.notify.data');
        Route::post('/toggle-mute', 'RCare\Messaging\Http\Controllers\MessageLogController@togglemute')->name('update.mute.unmute');
        Route::get('/get-mute-status', 'RCare\Messaging\Http\Controllers\MessageLogController@getmutestatus')->name('get.mute.unmute');
    

    // Push Notification Routes - Using web middleware to ensure session is available
        Route::get('/push-notifications/public-key', [PushNotificationController::class, 'getPublicKey']);
        Route::post('/push-notifications/subscribe', [PushNotificationController::class, 'subscribe']);
        Route::post('/push-notifications/unsubscribe', [PushNotificationController::class, 'unsubscribe']);
        Route::post('/push-notifications/test', [PushNotificationController::class, 'testNotification']);
        Route::post('/get-patient-number', 'RCare\Messaging\Http\Controllers\MessageLogController@getPatientNumber');
    }); 
});