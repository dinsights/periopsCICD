<?php
use RCare\Org\OrgPackages\Providers\src\Models\Speciality;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| RCare / RCareAdmin / AdminPackages / User Roles Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authenticated user only routes
Route::middleware(["auth","roleAccess", "web"])->group(function () {
    //Auth::routes();
    Route::prefix('org')->group(function () {
        // Route::get("/org-provider", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@index")->name("org_provider");
        //User Role CRUD
            // Route::get("/org-provider", function(){
            //         return view('Providers::provider-main');
            //     })->name("org_provider");  

            Route::get("/org-provider", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@providerMain")->name("org_provider");
            

            

    });
});


Route::middleware(["auth", "web"])->group(function () {
    //Auth::routes();
    Route::prefix('org')->group(function () {
        Route::get("/org-providers-list", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@providerList")->name("org_providers_list");
        Route::get("/vendor-order-history", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getOrderHistory")->name("vendor_order_history");
        Route::get("/physician-response-history", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getPhysicianResponseHistory")->name("physician-response-history");

        Route::post("create-org-provider", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@createprovider")->name("create_org_provider");
        Route::post('update-org-provider','RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@updateprovider')->name('update_org_provider');
        Route::post("/save-physician-vendors","RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@savePhysicianVendors")->name("save.physician.vendors");
        Route::get('/physician-vendors', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getPhysicianVendorsTable')->name('get.physician.vendors.table');
        Route::post('/vendor/update', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@updatePhysicianVendor')->name('update.physician.vendor');
        Route::post('/changeVendorStatus/{vendorId}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@changeVendorStatus')->name('change.vendor.status');
        Route::get("/getvendorsphysiciandata", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getVendorPhysicianData")->name("getvendorsphysiciandata");
        Route::post('/changeProviderstatus/{id}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@changeProviderstatus');
        Route::get('/ajax/provider_populate/{id}/providerpopulate','RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@providerpopulate')->name('ajax.provider.populate');
        Route::post('/ajax/update-provider-password','RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@updatePassword')->name('ajax.provider.password.update');
        Route::get('/get-specialities', function () {
            return response()->json(Speciality::activeSpeciality());
        });
        // // provider type
        // Route::get("/org-providers-type-list", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@providerTypeList")->name("org_providers_type_list");
        // Route::post("create-org-providertype", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@createprovidertype")->name("create_org_providertype");
        // Route::post('update-org-providertype','RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@updateprovidertype')->name('update_org_providertype');
        // Route::get('/ajax/provider_type_populate/{id}/providertypepopulate','RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@providertypepopulate')->name('ajax.providertype.populate');
        // Route::get('/changeProvidertypestatus/{id}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@changeProvidertypestatus');
        // //Provider Sub type
        // Route::get("/org-providers-subtype-list", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@providerSubTypeList")->name("org_providers_subtype_list");
        // Route::post("create-org-providersubtype", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@createprovidersubtype")->name("create_org_provider_subtype");
        // Route::post('update-org-providersubtype','RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@updateprovidersubtype')->name('update_org_provider_subtype');
        // Route::get('/ajax/provider_subtype_populate/{id}/providersubtypepopulate','RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@providersubtypepopulate')->name('ajax.providersubtype.populate');
        // Route::get('/changeProvidersubtypestatus/{id}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@changeProvidersubtypestatus');
        
        Route::post("create-org-providerspeciality", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@createproviderspeciality")->name("create_org_providerspeciality");
        
        Route::post('update-org-providerspeciality','RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@updateproviderspeciality')->name('update_org_providerspeciality');
        
        Route::get("/org-providers-speciality-list", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@SpecialistList")->name("org_providers_speciality_list");
        
        Route::get('/ajax/provider_speciality_populate/{id}/specialitypopulate','RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@specialitypopulate')->name('ajax.speciality.populate');
        
        Route::post('/changeSpecialitystatus/{id}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@changeSpecialitystatus');
        
        // Route::get('ajax/provider/list/{practice_id}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getActivePracticeProvidersList')->name("ajax.provider.list");
        
        // Route::get('activeSpeciality', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@activeSpeciality')->name("activeSpeciality");
        
        // Route::get('ajax/provider/list/{practice_id}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getActivePracticeProvidersList')->name("ajax.provider.list");
        //DropDown changes 
        
        Route::get('/get-patients/{providerId}/{practiceId}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getPatientByProviderPractice');
        Route::get('/get-practices/{providerId}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getPracticesByProvider');
        Route::get('/get-provider/{practiceId}', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getProviderByPractice');
        Route::post('/get-practices-provider', 'RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@getProviderByMultiPractices');

         
        Route::get("/ajax/practiceprovider/{id}/practicewiseprovider", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@practicewiseprovider")->name("ajax.practicewiseprovider");
        Route::get("/ajax/surgery/{id}/providerwisesurgery", "RCare\Org\OrgPackages\Providers\src\Http\Controllers\ProvidersController@providerwisesurgery")->name("ajax.providerwisesurgery");

    });
});