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

Route::prefix('org')->group(function () {
    Route::middleware(["auth", "web"])->group(function () {
        Route::middleware(["roleAccess"])->group(function () {
            Route::get("/vendor", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorMain")->name("org_vendor");
        });
        Route::get("/vendor_searchbar","RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorSearchBar")->name("vendor_searchbar");
        Route::get('/get-devices-by-vendor/{vendorTypeId}','RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getDevicesByVendor')->name('get_devices_by_vendor');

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
    
        Route::post("create-org-services", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createservices")->name("create_org_services");
        Route::get("/org-services-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@servicesList")->name("org_services_list");
        Route::post('update-org-services', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updateServices')->name('update_org_services');
        Route::get('/populate-services/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@populateservices');
        Route::post('/changeServicesstatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeServicesstatus');
        Route::get('/get-vendor-services/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getVendorServices') ->name('get-vendor-services');
        
        Route::get('render-service-block/{count}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@renderServiceBlock');
        Route::get('/populate-vendor-services/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@populateVendorservices');
        Route::post('/changeVendorServicesstatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeVendorServicesstatus');
        
    });
});
