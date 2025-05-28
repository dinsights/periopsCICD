<?php

use RCare\Org\OrgPackages\vendor\src\Models\Speciality;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| RCare / Org / OrgPackages / Vendors Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServicevendor within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authenticated user only routes
Route::middleware(["auth", "roleAccess", "web"])->group(function () { 
    Route::prefix('org')->group(function () {
        Route::get("/vendor", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorMain")->name("org_vendor");

        Route::get("/org-vendor-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorList")->name("org_vendor_list");
        Route::post("create-org-vendor", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendor")->name("create_org_vendor");
        Route::post('update-org-vendor', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendor')->name('update_org_vendor');
        Route::post('/ajax/update-vendor-password', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatePassword')->name('ajax.vendor.password.update');


        Route::post("create-org-vendor-services", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendor")->name("create_org_vendor_services");
        Route::post("update-org-vendor-services", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendorspeciality")->name("update_org_vendor_services");
        // Route::post('/changevendortatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changevendortatus');
        // Route::get('/ajax/vendor_populate/{id}/vendorpopulate', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorpopulate')->name('ajax.vendor.populate');
        // Route::get('/get-specialities', function () {
        //     return response()->json(Speciality::activeSpeciality());
        // });
        // Route::post("create-org-vendorspeciality", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendorspeciality")->name("create_org_vendorServices");

        // Route::post('update-org-vendorspeciality', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendorspeciality')->name('update_org_vendorServices');

        // Route::get("/org-vendor-speciality-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@SpecialistList")->name("org_vendor_speciality_list");

        // Route::get('/ajax/vendor_speciality_populate/{id}/specialitypopulate', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@specialitypopulate')->name('ajax.speciality.populate');

        // Route::post('/changeSpecialitystatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeSpecialitystatus');

        // Route::get('/get-patients/{vendorId}/{practiceId}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getPatientByvendorPractice');
        // Route::get('/get-practices/{vendorId}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getPracticesByvendor');
        // Route::get('/get-vendor/{practiceId}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getvendorByPractice');
        // Route::post('/get-practices-vendor', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getvendorByMultiPractices');


        // Route::get("/ajax/practicevendor/{id}/practicewisevendor", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@practicewisevendor")->name("ajax.practicewisevendor");
        // Route::get("/ajax/surgery/{id}/vendorwisesurgery", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorwisesurgery")->name("ajax.vendorwisesurgery");
    });
});
