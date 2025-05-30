<?php
use Illuminate\Http\Request;

use App\Http\Controllers\VendorsController;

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

<<<<<<< HEAD
Route::prefix('org')->group(function () {
    Route::middleware(["auth", "web"])->group(function () {
        Route::middleware(["roleAccess"])->group(function () {
            Route::get("/vendor", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorMain")->name("org_vendor");
        });
        
=======
// Authenticated user only routes
// Route::middleware(["auth", "roleAccess", "web"])->group(function () { 
    Route::prefix('org')->group(function () {
        Route::get("/vendor", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorMain")->name("org_vendor");

>>>>>>> 83af182d (services crud)
        Route::get("/org-vendor-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorList")->name("org_vendor_list");
        Route::get("/org-vendorlocation-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorLocationList")->name("org_vendor_location_list");
        // Route::get("/org-vendorServices-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorServiceList")->name("org_vendorServices_list");
        Route::post('create-org-vendor-location', "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendorlocation")->name('create_org_vendor_location');
        Route::post('update-org-vendor-location', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendorlocation')->name('update_org_vendor_location');
        Route::post('create-org-vendor', "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendor")->name('create_org_vendor');
        Route::post('update-org-vendor', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendor')->name('update_org_vendor');
        Route::get('/ajax/vendor_populate/{id}/vendorpopulate','RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorpopulate')->name('ajax.vendor.populate');
        Route::post('/changeVendorLocationstatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeVendorLocationstatus');
        Route::get('/ajax/vendor_populatelocation/{id}/vendorpopulatelocation','RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorpopulatelocation')->name('ajax.vendor.populatelocation');
        Route::post('/ajax/update-vendorlocation-password', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatePassword')->name('ajax.vendorlocation.password.update');
        Route::post('/changeVendorStatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeVendorStatus');
        Route::post("create-org-vendor-services", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendorservices")->name("create_org_vendor_services");
        Route::post("update-org-vendor-services", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendorspeciality")->name("update_org_vendor_services");
<<<<<<< HEAD
    });
});
=======

        
        Route::post("create-org-services", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createservices")->name("create_org_services");
        Route::get("/org-services-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@servicesList")->name("org_services_list");
        Route::post('update-org-services', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updateServices')->name('update_org_services');
        Route::get('/populate-services/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@populateservices');
        Route::post('/changeServicesstatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeServicesstatus');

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
// });
>>>>>>> 83af182d (services crud)
