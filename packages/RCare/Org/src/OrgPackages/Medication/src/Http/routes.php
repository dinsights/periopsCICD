<?php

/*
|--------------------------------------------------------------------------
| RCare / Org / src / OrgPackages / Medication / Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::prefix('org')->group(function () {
    Route::middleware(["auth", "web"])->group(function () { 
        Route::middleware(["roleAccess"])->group(function () {
            Route::get("/org-surgery", function(){
                    return view('Medication::surgery-main');
                })->name("org_surgery"); 
                
            
        }); 
        Route::get("/org-medication-list", "RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@MedicationList")->name("org_medication_list");
        Route::post("create-org-medication", "RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@addMedication")->name("create_org_medication");
        Route::post('update-org-medication','RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@updateMedication')->name('update_org_medication');
        Route::get('/ajax/medication_populate/{id}/populate', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@populateMedication')->name("ajax.medication.populate");
        Route::post('/change_medicationstatus/{id}', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@changeMedicationStatus');
        // Route::post('/ajax/rCare/deleteRole/{id}/delete','RCare\Org\OrgPackages\Practices\src\Http\Controllers\PracticesController@deleteRole');
        // Route::get('ajax/medication/list', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@getActiveMedicationList')->name("ajax.medication.list");
        // Route::get('ajax/medication/list', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@getMedicationName')->name("ajax.medication.exist");
         // Route::post('editMedication', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@editMedication')->name("editMedication");
       
         //surgery vendor
            Route::get('/SurgeryVendorType/list/{id}', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\SurgeryVendorTypeController@VendorTypeList')->name('SurgeryVendorTypeList');
            Route::post('/SurgeryVendorType/store', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\SurgeryVendorTypeController@store')->name('SurgeryVendorTypeStore');
            Route::get('/SurgeryVendorType/show{id}', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\SurgeryVendorTypeController@show')->name('SurgeryVendorTypeShow');
            Route::put('/SurgeryVendorType/update{id}', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\SurgeryVendorTypeController@update')->name('SurgeryVendorTypeListUpdate');
            Route::delete('/SurgeryVendorType/destroy{id}', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\SurgeryVendorTypeController@destroy')->name('SurgeryVendorTypeListDestroy');
        //category
        Route::get("/org-medication-category-list", "RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@CategoryList")->name("org_medication_category_list");
        Route::post("create-org-category", "RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@createCategory")->name("create_org_category");
        Route::post('update-org-category','RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@updatecategory')->name('update_org_category');
        Route::get('/ajax/populateCategory/{id}/categorypopulate','RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@populateCategory')->name('ajax.category.populate');
        Route::post('/changeCategorystatus/{id}', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@changeCategorystatus');
        Route::get('/getSurgeryCategories', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@activeCategory');
        Route::get('/getsubSurgeryCategories', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@activeSubCategory');
      
        // subcategory
        Route::get("/org-medication-subcategory-list", "RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@SubCategoryList")->name("org_medication_subcategory_list");
        Route::post("create-org-subcategory", "RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@createSubCategory")->name("create_org_subcategory");
        Route::post('update-org-subcategory','RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@updateSubcategory')->name('update_org_subcategory');
        Route::get('/ajax/populateSubCategory/{id}/subcategorypopulate','RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@populateSubCategory')->name('ajax.Subcategory.populate');
        Route::post('/changeSubCategorystatus/{id}', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@changeSubCategorystatus');
      //
        Route::get('/get-subcategory/{categoryId}', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@changeSubcategory');
        Route::post('/get-providers-surgery', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@getSurgeryByMultiProviders');
        Route::post('get-clinic-physician-surgery-by-template-id', 'RCare\Org\OrgPackages\Medication\src\Http\Controllers\MedicationController@getClinicPhysicianSurgeryByTemplateId')->name('clinic-physician-surgery-by-template-id');
    });
});
