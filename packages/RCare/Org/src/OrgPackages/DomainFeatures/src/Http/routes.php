<?php

/*
|----------------------------------------------------------------------
| RCare / Org / OrgPackages / Menu Routes
|----------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
use RCare\Org\OrgPackages\DomainFeatures\src\Http\Controllers\DomainFeatureController;

Route::middleware(["auth", "web"])->group(function () {
    Route::prefix('org')->group(function () {  
        Route::get('/domains', [DomainFeatureController::class, 'index'])->name('domains.index');
        Route::post('/domains', [DomainFeatureController::class, 'store'])->name('domains.store');
        Route::put('/domains/{domain}', [DomainFeatureController::class, 'update'])->name('domains.update');
        Route::delete('/domains/{domain}', [DomainFeatureController::class, 'destroy'])->name('domains.destroy');


        // Route::post('/ajax/domainuploadlogo', 'RCare\Org\OrgPackages\DomainFeatures\src\Http\Controllers\DomainFeaturesController@domainlogoimage');
        
        // Route::get("/org-domainfeatures", "RCare\Org\OrgPackages\DomainFeatures\src\Http\Controllers\DomainFeaturesController@index")
        //     ->name("domainfeatures"); 

        // Route::post('/createDomainFeatures', 'RCare\Org\OrgPackages\DomainFeatures\src\Http\Controllers\DomainFeaturesController@createDomainFeatures')
        //     ->name('createDomainFeatures'); 

        // Route::get('/fetchDomainFeatures', 'RCare\Org\OrgPackages\DomainFeatures\src\Http\Controllers\DomainFeaturesController@fetchDomainFeatures')
        //     ->name("fetchDomainFeatures"); 
        
        // Route::get('editDomainFeatures/{id}/edit', 'RCare\Org\OrgPackages\DomainFeatures\src\Http\Controllers\DomainFeaturesController@editDomainFeatures');

        // Route::post('ajax/rCare/changeDomainFeaturesStatus/{id}/update', 'RCare\Org\OrgPackages\DomainFeatures\src\Http\Controllers\DomainFeaturesController@changeDomainFeaturesStatus');
        
    });
});
