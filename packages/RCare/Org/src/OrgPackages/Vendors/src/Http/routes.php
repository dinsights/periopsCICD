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

        //Patients Referral List
        Route::get('/patients-referral-list', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsDetailsController@patientsReferralList')->name('patients_referral_list');
        Route::get('/vendors/{id}/{type}/details', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsDetailsController@fetchOrderDetails')->name('fetch_order_details');
        Route::post('/vendors/save-referral-details', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsDetailsController@saveReferralDetails')->name('save_referral_details');
        Route::post('/vendors/physician/response','RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsDetailsController@sendResponse')->name('physician.response.store');
        Route::get("/org-vendor-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorList")->name("org_vendor_list");
        Route::post('create-org-vendor', "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendor")->name('create_org_vendor');
        Route::post('update-org-vendor', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendor')->name('update_org_vendor');
        Route::get('/ajax/vendor_populate/{id}/vendorpopulate','RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorpopulate')->name('ajax.vendor.populate');
        Route::post('/changeVendorStatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeVendorStatus');
       
        Route::get("/org-vendorlocation-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorLocationList")->name("org_vendor_location_list");
        Route::post('create-org-vendor-location', "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendorlocation")->name('create_org_vendor_location');
        Route::post('update-org-vendor-location', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendorlocation')->name('update_org_vendor_location');
        Route::post('/changeVendorLocationstatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeVendorLocationstatus');
        Route::get('/ajax/vendor_populatelocation/{id}/vendorpopulatelocation','RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendorpopulatelocation')->name('ajax.vendor.populatelocation');
        Route::post('/ajax/update-vendorlocation-password', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatePassword')->name('ajax.vendorlocation.password.update');
        
        Route::post("create-vendor-type", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendortype")->name("create_vendor_type");
        Route::get("/vendor-type-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@vendortypeList")->name("vendor_type_list");
        Route::post('update-vendor-type', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendortype')->name('update_vendor_type');
        Route::get('/populate-type/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@populatevendortype');
        Route::post('/changetypestatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changevendortypestatus');
        Route::get('/get-vendor-types', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getVendorTypes') ->name('get-vendor-services');
        

        // Route::post("create-org-vendor-services", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createvendorservices")->name("create_org_vendor_services");
        // Route::post("update-org-vendor-services", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updatevendorspeciality")->name("update_org_vendor_services");
    

        Route::post("create-org-services", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@createservices")->name("create_org_services");
        Route::get("/org-services-list", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@servicesList")->name("org_services_list");
        Route::post('update-org-services', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@updateServices')->name('update_org_services');
        Route::get('/populate-services/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@populateVendorservices');
        Route::post('/changeServicesstatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeServicesstatus');

        Route::get('/get-vendor-services/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getVendorServices') ->name('get-vendor-services');
        
        Route::get('render-service-block/{count}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@renderServiceBlock');
        Route::get('/populate-vendor-services/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@populateVendorservices');
        Route::post('/changeVendorServicesstatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeVendorServicesstatus');

        Route::get("/pending_vendor", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@pendingVendorList")->name("pending_vendor");
<<<<<<< HEAD
=======

>>>>>>> b4aed596d3d885dbc609e0dfe017ab8985b390fd
        Route::get("/pending_vendor/{id}", "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getPendingVendor");
        Route::post('/newVendor-save', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@approveVendor')->name("new.vendors.save");
        Route::post('/vendor-reject/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@rejectVendor')->name("vendors.reject");

<<<<<<< HEAD

        Route::get('/vendor-name/{vendorType}/vendorsearch', "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@fetchVendorName"); 
        Route::get('/vendor-default', "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@defaultVendorList")->name("default_vendor");
        Route::post('/save-update-vendor-default', "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@saveOrUpdateDefaultVendor")->name("save_update_default_vendor");
        Route::get('/edit-vendor-default/{id}/defaultVendorpopulate', "RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@getDefaultVendor"); 
        Route::post('/changeDefaultVendorstatus/{id}', 'RCare\Org\OrgPackages\Vendors\src\Http\Controllers\VendorsController@changeDefaultVendorstatus');

=======
        
>>>>>>> b4aed596d3d885dbc609e0dfe017ab8985b390fd
        
    });
});
