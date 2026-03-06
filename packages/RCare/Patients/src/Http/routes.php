<?php

use RCare\Patients\Models\Patients;
use RCare\System\Support\Form;
use RCare\Org\OrgPackages\Users\src\Models\Users;
use RCare\Patients\Models\PatientUploadFile;
use RCare\Org\OrgPackages\Providers\src\Models\Providers;

/*
|--------------------------------------------------------------------------
| RCare / Patients Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get("/test1", "RCare\Patients\Http\Controllers\DashboardController@test")->name("home");
Route::middleware(["auth", "roleAccess", "web"])->group(function () {
    Route::prefix('patients')->group(function () {
        Route::get('/patients', 'RCare\Patients\Http\Controllers\PatientController@index')->name('patients.list');
    });
}); 
 
//images back-to-back
 
Route::get("/periopreminder", function () {
    return view('Theme::layouts_2.periop_reminder');
})->name("periop.reminder");

//Route::get('/view-file/{uuid}', 'RCare\Patients\Http\Controllers\PatientController@redirectToFile'); //file upload for count

Route::get('/view-file/{uuid}', 'RCare\Patients\Http\Controllers\PatientController@redirectToFile')
    ->name('view-file')
    ->middleware('signed');



Route::get('/questionnaire/{id}/{temp_id}','RCare\Patients\Http\Controllers\PatientController@withoutLoginQuestionnaire');//withoutLoginQuestionnaire
Route::get('/questionnaire/{token}','RCare\Patients\Http\Controllers\PatientController@withoutLoginQuestionnaire');//withoutLoginQuestionnaire
Route::get('/uploaded-doc-file/{fileUploadPath}/{token}', 'RCare\Patients\Http\Controllers\PatientController@trackContentPdf');


Route::post('/confirm-file-view',  'RCare\Patients\Http\Controllers\PatientController@confirmFileView')->name('confirm-file-view');




Route::post('/generate_enrollment_consent/{id}','RCare\Patients\Http\Controllers\PatientController@generateTemporaryUrl');//withoutLoginQuestionnaire
Route::post('/ajax/save/enrollment_consent/{id}', 'RCare\Patients\Http\Controllers\PatientController@savePatientEnrollmentConsent')->name("ajax.save.enrollment.consent");
Route::get('/enrollment_consent/{token}', 'RCare\Patients\Http\Controllers\PatientController@getTemporaryUrl')->name('temporary.access');
Route::get('/enroll_question/{id}', 'RCare\Patients\Http\Controllers\PatientController@getEnrollQuestion')->name('enroll.question');
Route::post('/ajax/save/enroll_question/{id}', 'RCare\Patients\Http\Controllers\PatientController@savePatientEnrolQuestion')->name("ajax.save.enroll.question");

//acknowledgement

Route::get("/questionnaire_response", function () {
    return view('Theme::layouts_2.questionnaire_response');
})->name("questionnaire_response");

// Authenticated user only routes 
Route::middleware(["auth", "web"])->group(function () {
    Route::prefix('patients')->group(function () { 
        
        Route::get('/surgery-patients', 'RCare\Patients\Http\Controllers\PatientController@TomorrowSurgeriesPatientList')->name('surgery.patients.list');
        Route::get('/surgery-patients/{patient_id}/{surgery_name}/search', 'RCare\Patients\Http\Controllers\PatientController@fetchTomorrowSurgeryPatients')->name('surgery_patients_list'); 
        Route::post('/save-arrival-npo','RCare\Patients\Http\Controllers\PatientController@saveArrivalNpo'); 

        //refferal vendor Name
        Route::get('/patient-vendor-listing','RCare\Patients\Http\Controllers\VendorPatientRefferalController@index');//withoutLoginQuestionnaire
        Route::get('/patients-vendor-list/{patient_id}/{surgery_date}/{status}/{enrollment_date}/patientvendorsearch', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@fetchPatients')->name('patients_vendor_list'); 
        // Route::get('/get-vendor-name/{vendor_type}/{patient_id}/{surgery_id}/vendorsearch', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@fetchVendorName');
        Route::get('/get-vendor-name/{vendor_type}/{patient_id}/vendorsearch', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@fetchVendorName');
        Route::get('/get-all-vendor-name/{vendor_type}/allvendorsearch ', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@fetchallVendorName'); 
        Route::get('/{surgeryId}/vendor-types ', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@fetchVendorType'); 
        
        Route::get('/physician-vendor-list/{patient_id}/{surgery_date}/{status}/physicianpatientvendorsearch', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@fetchPhysicianPatients')->name('patients_vendor_list'); 
    
        Route::get('/patient-populate/{id}/{vendor_type}/{vendor_id}/{surgery_id}/vendorpatientpopulate', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@getPopulatevendorpatient')->name('vendor.patient.populate');
        Route::get('/patient-populate/{id}/{vendor_type}/{vendor_id}/{surgery_id}/vendorpatientprint', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@printVendorPatient')->name('patient.vendor.print');
        Route::post('/vendorpatient-save', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@savePatientVendorRefferal')->name("patient.vendorpatient.save");
        Route::get('/physician-vendor-listing/{id}','RCare\Patients\Http\Controllers\VendorPatientRefferalController@vendorListing');//withoutLoginQuestionnaire

        //Order Histroy of vendor and resposnse to Physician
       Route::get('/get-vendor-order-details/{orderId}', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@getOrderDetails')->name('patient.getOrderDetails');

      
        Route::post('/newVendor-save', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@saveNewVendor')->name("new.vendor.save"); 
        Route::get('/addnewvendor-listing/addnewvendorsearch','RCare\Patients\Http\Controllers\VendorPatientRefferalController@addnewVendorList'); 
        Route::get('/vendor-populate/{id}/vendordatapopulate', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@getPopulateVendorUserdata')->name('vendor.user.populate');
        Route::get('/vendorUser-delete/{id}/vendorUserDelete', 'RCare\Patients\Http\Controllers\VendorPatientRefferalController@changeVendorUserDataStatus')->name("delete.vendorUser");
        
        
        Route::get('/questionnaire-listing/{id}','RCare\Patients\Http\Controllers\PatientController@schdulerListingQuestionnaire');//withoutLoginQuestionnaire

        Route::get('/patients-list/{patient_id}/{practice_id}/{provider_id}/{surgery_date}/{que_status}/{surgery_name}/search', 'RCare\Patients\Http\Controllers\PatientController@fetchPatients')->name('patients_list'); 
        // Route::get('/patients-list/{practices}/{surgerydate}/{questionnairestatus}', 'RCare\Patients\Http\Controllers\PatientController@fetchPatients')->name('patients_list'); 
        Route::get('/patient-edit/{id}/patientpopulate', 'RCare\Patients\Http\Controllers\PatientController@getPopulatepatient')->name('patient.edit');
        Route::get('/patient-delete/{id}/patientDelete', 'RCare\Patients\Http\Controllers\PatientController@changePatientDataStatus')->name("delete.patient");
       
        Route::get('/patientdetails/{id}', 'RCare\Patients\Http\Controllers\PatientController@fetching')->name('patient.details');   
        Route::get('/vendorpatientdetails/{id}/{serviceId}/{selectedVendorId}', 'RCare\Patients\Http\Controllers\PatientController@fetchingvendorpatient')->name('vendor.patient.details');
        Route::post('/patient-surgery', 'RCare\Patients\Http\Controllers\PatientController@savePatientSurgeryData')->name("save.patient.surgeryData");
        Route::get('/patient-delete-surgery/{id}/patientSurgerydelete', 'RCare\Patients\Http\Controllers\PatientController@changeStatusPatientSurgeryData')->name("delete.patient.surgeryData");
        Route::get('/patient-edit-surgery/{id}/patientSurgeryedit', 'RCare\Patients\Http\Controllers\PatientController@getPopulatepatientSurgeryData')->name('edit.patient.surgeryData');
		
        Route::get('/upload-files/{id}/search', 'RCare\Patients\Http\Controllers\PatientController@getUploadedFiles')->name('patients.upload-files.search');

        Route::post('/patient-upload-file', 'RCare\Patients\Http\Controllers\PatientController@uploadFile')->name("patient.message.uploadFile");

		Route::get('/schedulerfunction', 'RCare\Patients\Http\Controllers\PatientController@schedulerfunction')->name('schedulerfunction');
       
        
        // Route::post('/patient-send-question', 'RCare\Patients\Http\Controllers\PatientController@sendTreeQuestions')->name("save.patient.sendQuestionData");

        Route::post('/ajax/submitRegistration', 'RCare\Patients\Http\Controllers\PatientController@savepatientRegistration')->name("ajax.patient.registration");
        Route::post('/ajax/updatePatientDetails', 'RCare\Patients\Http\Controllers\PatientController@updatePatientDetails')->name("ajax.patient.update");
        Route::post('/ajax/updateVendorPatientDetails', 'RCare\Patients\Http\Controllers\PatientController@updateVendorPatientDetails')->name("ajax.patient.vendor");
       
        Route::post('create-patient-vendor-location', "RCare\Patients\Http\Controllers\PatientController@createvendorlocationpatient")->name('create_patient_vendor_location');
        
        Route::get('/questions/{id}', 'RCare\Patients\Http\Controllers\PatientController@fetchQuestions')->name('questions'); 
        Route::get('/questions-render/{id}', 'RCare\Patients\Http\Controllers\PatientController@fetchTreeQuestions')->name('questions.render'); 
        Route::post('/send-questions-render/{id}', 'RCare\Patients\Http\Controllers\PatientController@sendTreeQuestions')->name('questions.render'); 
        Route::get('/patient-relationship-questionnaire/{patient_id}/{module_id}/{component_id}/patient-relationship-questionnaire', 'RCare\Patients\Http\Controllers\PatientController@fetchPatientRelationshipQuestionnaires')->name('patient_relationship_questionnaire');
        Route::post('/monthly-monitoring-call-relationship', 'RCare\Patients\Http\Controllers\PatientController@SaveCallRelationship')->name('monthly.monitoring.call.relationship');
        //Surgery
        Route::get('/surgery-list/{id}/search', 'RCare\Patients\Http\Controllers\PatientController@getPatientSurgeryData')->name('surgery_list_search'); 
        Route::get('/countryCode','RCare\Patients\Http\Controllers\PatientController@getCountryCode');

        //without menubar
        Route::get('/withoutLoginQuestionnaire','RCare\Patients\Http\Controllers\PatientController@withoutLoginQuestionnaire');  
        Route::get('/get-master-question/{patientId}/{moduleId}/{componentId}/{stageId}/{stepId}/render', 'RCare\Patients\Http\Controllers\PatientController@getTemplateQuestion')->name('get.master.question');

        // log hisotry
        Route::get('/surgery-log-report','RCare\Patients\Http\Controllers\PatientLogController@PatientLogsReport')->name('surgeryLogs.Report');  
        Route::get('/surgery-log-list/{action}/{fromdate}/{todate}/{userid}/search', 'RCare\Patients\Http\Controllers\PatientLogController@fetchSurgeryLogs')->name('surgeryLogs_list'); 
        
        Route::get('/get-all-patient', function () {
            return response()->json(Patients::all());
        });

        Route::get('/get-assignpatients', function () {
            return response()->json(Patients::assignpatients());
        });
    });
});

//testunscribed

Route::get("/testlink", function () {
    return view('Patients::patient.testunscribed');
})->name("test.sub");
Route::POST('/text-msg-unsubscribe', 'RCare\Patients\Http\Controllers\PatientController@saveUnsubscribe')->name('text.msg.unsubscribe');
Route::get("/text-unsubscribe", function () {
    return view('Patients::patient.unsubscribedform');
})->name("text.unsubscribe");
