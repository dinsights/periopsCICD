@extends('Theme::layouts_2.to-do-master')

@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection


@section('main-content')
<div class="breadcrusmb">

<div class="row">
<div class="col-md-10">
<h4 class="card-title mb-2">Patients</h4>
</div>
<div class="col-md-2">
<a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addPatient">Add New Patient</a>  
</div>
</div>
<!-- ss -->
 <div id="msg"></div>
 <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card text-left">   
                <div class="card-body">
                    <form id="" name="" method="post" action ="">
                        @csrf
                        <div class="form-row">
                            <?php if(session()->get('role')!=2){?>
                            <div class="col-md-3 form-group mb-6">
                                <label for="providerename">Physician</label>
                                @selectpcpprovider("provider_id", ["id" => "provider"]) 
                            </div>
                            <div class="col-md-3 form-group mb-6">
                                <label for="practicename">Clinic</label>
                                @selectpracticespcp("practice_id", ["id" => "practices"]) 
                            </div>
                            <div class="col-md-3 form-group mb-6">
                                <label for="patientname">Patient</label>
                                @selectpatient("patient_id", ["id" => "patient"]) 
                            </div> 
                            <?php }else{ ?> 
                            <div class="col-md-3 form-group mb-6">  
                                <label for="patientname">Patient</label>
                                @selectassignpatient("patient_id", ["id" => "patient"]) 
                            </div> 
                            <?php }?>
                            <div class="col-md-3 form-group mb-3"> 
                                <label for="surgerydate">Surgery Date</label> 
                                @date("surgery_date", ["id" => "surgery_date","placeholder" => "Enter Date"])              
                            </div>
                            <!--div class="col-md-3 form-group mb-3">
                                <label for="questionstatus">Questionnaire Status</label> 
                                <select id="questionstatus" name="questionstatus" class="custom-select show-tick" >
                                    <option value="" selected>All</option> 
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>      
                                </select>                          
                            </div-->
                            <div class="col-md-3 form-group mb-3">
                                <button type="button" class="btn btn-primary mt-4" id="filters">Search</button>
                                <button type="button" class="btn btn-primary mt-4" id="reset">Reset</button>
                            </div>
                        </div>
                    </form> 
                </div>
            </div>
        </div>
    </div>
</div>
<div class="separator-breadcrumb border-top"></div>
<!-- include('Rpm::patient.filter-practice-patient') -->
<div class="row mb-4">
    <div class="col-md-12 mb-4">
        <div class="card text-left">
            <div class="card-body">
            <!--  <a class="btn btn-success btn-sm " href="javascript:void(0)" id="addUser"> Add Role</a>    -->            
            @include('Theme::layouts.flash-message')
            <div id ="response-msg"></div>
            <div class="table-responsive">
            <table id="patient-list" class="display table table-striped table-bordered nowrap" style="width: 100%;font-size: small;">
            <thead>
            <tr>
            <th>Sr No.</th>
            <th>Patient</th>
            <th>DOB</th>
            <th>Email</th> 
            <th>Phone No. </th>
            <th>Physician</th>
            <!--th>Clinic</th>
            <th>Upcoming Surgery</th-->
            <th>Surgery Date</th>
            <th>Days to Surgery</th>
            <th>Surgeries</th>
            <th>Total Questions</th>
            <th>Pending Questions</th> 
            <!--th>Questionnaire Status</th-->
            <th>Enrollment Consent</th>
            <th>Text Consent</th>
            <th>Send Questionnaire</th>
            <th>Action</th> 
            </tr>
            </thead>
            <tbody>
            </tbody>
            </table>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection 
    
<!-- Add patient -->
<div class="modal fade" id="add_patient_modal" aria-hidden="true" style="display:none">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Add Patient</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <form action="{{route('ajax.patient.registration')}}" method="POST" name ="patient_registration_form"  id="patient_registration_form">
        {{ csrf_field() }}
        <div class="modal-body">
        <div class="form-group">
        <?php //dd(session()->get('role'));?>
        <div class="row"> 
        <input type="hidden" name="role" id="role" value="<?php echo session()->get('role')?>">
        <?php if(session()->get('role')!=2){?>
            <div class="col-md-6 form-group mb-3">
            <label for="practicename"><span class="error">*</span> Clinic</label>
                @selectpracticespcp("practice_id", ["id" => "practices_inside_drp"]) 
            </div>

            <div class="col-md-6 form-group mb-3">
            <label for="providername"><span class="error">*</span> Physician</label>
                @selectpcpprovider("provider_id", ["id" => "provider_inside_drp"]) 
            </div>
        <?php }?>
            <div class="col-md-3 form-group mb-3" >
            <label for="username"><span class="error">*</span> First Name</label>
            @text("fname", ["id" => "fname", "class" => "capital-first "])
            </div>
            <div class="col-md-3 form-group mb-3">  
            <label for="username"><span class="error">*</span> Last Name</label>
            @text("lname", ["id" => "lname","class" => "capital-first"])
            </div> 
            <div class="col-md-3 form-group mb-3">
            <label for="username"><span class="error"></span> Middle Name</label>
            @text("mname", ["id" => "mname","class" => "capital-first"])
            </div>
            <div class="col-md-3 form-group mb-3" >
            <label for="suffix">Suffix</label>
            @text("suffix", ["id" => "suffix", "class" => "capital-first "])
            </div>

            </div>
            <div class="row">
            <div class="col-md-6 form-group mb-3" ><label><span class="error">*</span>Date of Birth</label>
            @date("dob",["id"=>"dob"])
            </div>
            <div class="col-md-6 form-group mb-3">
            <label><span class="error">*</span> Gender</label>
            @select("Gender", "gender", [ 0 => "Male", 1 => "Female", 2 => "Other",3 => "Prefer Not to Say"], ['id' => 'gender'])
            </div>
            </div>
            <div class="row">
            <div class="col-md-4 form-group mb-3">
            <label>Country Code</label>
            @selectcountrycode("country_code", ["id" => "country_code"]) 
            </div> 
            <div class="col-md-4 form-group mb-3">
            <label for="password"><span class="error">*</span> Contact Number</label>
            @phone("mob", ["id"=> "number"])
            </div>
            <div class="col-md-4 form-group mb-3">
            <label for="email"> Email Address</label>
            @email("email", ["id" => "email", "class" => "email"])
            </div>
            </div>
            <div class="row" style="display:none">
            <div class="col-12">
            <div class="form-group">
            <label for="addr1">Address</label>
            @text("address", ["id" => "address"])
            </div>
            </div>
            </div>    
            <div class="row" style="display:none">
            <div class="col-6 form-group mb-3">
            <label for="city">City</label>
            @text("city", ["id" => "city", "class" => "capitalize"])
            </div>
            <div class="col-6 form-group mb-3">
            <label for="state">State</label>
            @selectstate("state", request()->input("state"))
            </div>
            <div class="col-6 form-group mb-3">
            <label for="zipcode">zipcode</label>
            @text("Zipcode", ["id" => "zipcode", "class" => "capitalize"])
            </div>
            
            </div>
            
            </div>    
            <div class="card-footer">
            <div class="mc-footer">
            <div class="row">
            <div class="col-lg-12 text-right">
            <button type="submit"  class="btn  btn-primary m-1">Save</button>
            <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
            </div>
            </div>
            </div>
            </div>
            </div>
            </form>
            </div>
    </div>
</div> 
    
<!-- edit patient  -->
<div class="modal fade" id="edit_patient_modal" aria-hidden="true" style="display:none">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Edit Patient</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <form action="{{route('ajax.patient.update')}}" method="POST" name ="patient_edit_form"  id="patient_edit_form">
        {{ csrf_field() }}
        <div class="modal-body">
        <div class="form-group">
        <?php //dd(session()->get('role'));?>
        <input type="hidden" id="edit_hidden_patient_id" name="hidden_patient_id">
        <div class="row"> 
        <input type="hidden" name="role" id="role" value="<?php echo session()->get('role')?>">
        <?php if(session()->get('role')!=2){?>
            <div class="col-md-6 form-group mb-3">
            <label for="practicename">Clinic</label>
                @selectpracticespcp("practice_id", ["id" => "edit-practices"]) 
            </div>

            <div class="col-md-6 form-group mb-3">
            <label for="providername">Physician</label>
                @selectpcpprovider("provider_id", ["id" => "edit-provider"]) 
            </div>
        <?php }?>
            <div class="col-md-3 form-group mb-3" >
            <label for="username"><span class="error">*</span> First Name</label>
            @text("fname", ["id" => "edit-fname", "class" => "capital-first "])
            </div>
            <div class="col-md-3 form-group mb-3">  
            <label for="username"><span class="error">*</span> Last Name</label>
            @text("lname", ["id" => "edit-lname","class" => "capital-first"])
            </div> 
            <div class="col-md-3 form-group mb-3">
            <label for="username"><span class="error"></span> Middle Name</label>
            @text("mname", ["id" => "edit-mname","class" => "capital-first"])
            </div>
            <div class="col-md-3 form-group mb-3" >
            <label for="suffix">Suffix</label>
            @text("suffix", ["id" => "edit-suffix", "class" => "capital-first "])
            </div>

            </div>
            <div class="row">
            <div class="col-md-6 form-group mb-3" ><label><span class="error">*</span>Date of Birth</label>
            @date("dob",["id"=>"edit-dob"])
            </div>
            <div class="col-md-6 form-group mb-3">
            <label><span class="error">*</span> Gender</label> 
            @select("Gender", "gender", [ 0 => "Male", 1 => "Female", 2 => "Other", 3 => "Prefer Not to Say"], ['id' => 'edit-gender'])
            </div>
            </div>
            <div class="row">
            <div class="col-md-4 form-group mb-3">
            <label>Country Code</label>
            @selectcountrycode("country_code", ["id" => "edit-country_code"]) 
            </div> 
            <div class="col-md-4 form-group mb-3">
            <label for="password"><span class="error">*</span> Contact Number</label>
            @phone("mob", ["id"=> "edit-number"])
            </div>
            <div class="col-md-4 form-group mb-3">
            <label for="email"> Email Address</label>
            @email("email", ["id" => "edit-email", "class" => "email"])
            </div>
            </div>  
            <div class="row" style="display:none">
            <div class="col-6 form-group mb-3">
            <label for="addr1">Address</label>
            @text("address", ["id" => "edit-address"])
            </div>
            
            <div class="col-6 form-group mb-3">
            <label for="city">City</label>
            @text("city", ["id" => "edit-city", "class" => "capitalize"])
            </div>

            <div class="col-6 form-group mb-3">
            <label for="state">State</label>
            @selectstate("state", request()->input("state"))
            </div>

            <div class="col-6 form-group mb-3">
            <label for="zipcode">zipcode</label>
            @text("Zipcode", ["id" => "edit-zipcode", "class" => "capitalize"])
            </div>

            </div>
            
            </div>    
            <div class="card-footer">
            <div class="mc-footer">
            <div class="row">
            <div class="col-lg-12 text-right">
            <button type="submit"  class="btn  btn-primary m-1">Save</button>
            <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
            </div>
            </div>
            </div>
            </div>
            </div>
            </form>
            </div>
    </div>
</div>     

<!-- Edit surgery data -->
<div class="modal fade" id="surgery_patient_modal" aria-hidden="true" style="display:none">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
    <div class="modal-header">
    <h4 class="modal-title" id="modelHeading1">Surgery</h4>
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>
    <div class="modal-body">
    <form action="{{ route('save.patient.surgeryData') }}" method="POST" name="surgeriesPatientForm" id="surgeriesPatientForm">
    {{ csrf_field() }} 
    <div id ="error-msg"></div>
    <!-- <input type="text" name="id" id="surgery_id">  -->
    <input type="hidden" name="patient_id" id="patient_id">
    <div class="row">
        <div class="form-group">
            <div class="col-md-12  form-group mb-3"><b>Patient Name : </b> <span id ="surgery_patient_name"></span></div>
        </div>
    </div>
    <div class="form-group">
    <div class="row">
    <div class="col-md-5  form-group mb-3 pl-3">            
    <label for="name">Surgery Name</label><span class='error'>*</span>
    @selectsurgery("surgery_id[]",["id" =>"surgery_name","placeholder" => "Enter Surgery Name"])
    </div>
    <div class="col-md-5  form-group mb-3">            
    <label for="description">Date<span class='error'>*</span></label>
    @date("surgery_date[]", ["placeholder" => "Enter Date","id"=>"surgery_date"])
    </div>     
    </div>
    <div class="col-md-12 form-group mb-3" id="append_surgeries"></div>
    <i class="plus-icons i-Add"  class="btn btn-sprimary float-left"  onclick="additionalSurgery(this)" title="Add Surgeries"></i>
    </div>
    </div>    
    <div class="card-footer"> 
    <div class="mc-footer">
    <div class="row">
    <div class="col-lg-12 text-right">
    <button type="submit" class="btn  btn-primary m-1">Save</button>
    <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
    </div>
    </div>
    </div>
    </div>
    <div class="row">
    <div class="col-lg-12 ">
    <div class="table-responsive" style="margin:10px;">
    <table id="surgeries-list" class="display table table-striped table-bordered" style="width:95%">
        <thead>
            <tr>
            <th>Sr No.</th>
            <th>Surgery</th>
            <th>Date</th>
            <th>Action</th> 
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
    </div>
    </div>
    </div>
    </div>
    </form>
    </div>
    </div>
    </div>
</div> 
<div class="modal fade bd-example-modal-lg " id="edit_user_modal" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">  
             <div class="modal-header">
                <h4 class="modal-title" id="user_modal_heading">Edit User</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
            <div class="modal-body">
                    <ul class="nav nav-tabs" id="editUserTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="basic-details-tab" data-toggle="tab" href="#basicDetails" role="tab" aria-controls="basicDetails" aria-selected="true">Basic Details</a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link " id="manage-password-tab" data-toggle="tab" href="#managePassword" role="tab" aria-controls="managePassword" aria-selected="false">Change Password</a>
                        </li> 

                        <!-- <li class="nav-item">
                            <a class="nav-link" id="mfa-tab" data-toggle="tab" href="#mfa" role="tab" aria-controls="mfa" aria-selected="false">2Fa Config</a>
                        </li> -->
                    </ul>
                    <div class="tab-content" id="editUserTabContent">
                        <div class="tab-pane fade show active" id="basicDetails" role="tabpanel" aria-labelledby="basic-details-tab">
                            <form action="{{ route("ajax.user.details.update") }}" id="user_details"  enctype="multipart/form-data" name="user_details" method="POST" class="form-horizontal">
                            {{ csrf_field() }}
                            
                            <div class="card mb-4">
                                <div class="card-header">Change User Details</div>
                                <!--begin::form-->
                                <div id="edit-user-msg"></div>
                                    <input type="hidden" name="id" id="id">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-4 form-group mb-3" >
                                                   <label for="username"><span class="error">*</span> First Name</label>
                                                    @text("f_name", ["id" =>"edit-f-name", "class" => "capital-first"])

                                               </div>
                                               <div class="col-md-4 form-group mb-3">
                                                    <label for="username"><span class="error">*</span> Last Name</label>
                                                    @text("l_name", ["id" => "edit-l-name", "class" => "capital-first"])
                                                </div>
                                                <div class="col-md-4 form-group mb-3">
                                                    <label for="username"> Middle Name</label>
                                                    @text("m_name", ["id" => "edit-m-name", "class" => "capital-first"])
                                                </div> 
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2 form-group mb-3">
                                                    <label for="email"><span class="error">*</span> Email Address</label>
                                                     @email("email", ["id" => "edit-email"])
                                                </div>
                                                <div class="col-md-2 form-group mb-3">
                                                    <label><span class="error">*</span>Country Code</label>
                                                    @selectcountrycode("country_code", ["id" => "edit_country_code"]) 
                                                </div> 
                                                <div class="col-md-2 form-group mb-3">
                                                    <label for="password"><span class="error">*</span> Contact Number</label>
                                                        @phone("number", ["id"=> "edit-number"])
                                                </div>
                                                <!-- <div class="col-md-2 form-group mb-3" >
                                                    <label for="dob"><span class="error">*</span> Date of Birth</label>
                                                    @date("dob",["id"=> "edit-dob"])
                                                </div>
                                                <div class="col-md-2 form-group mb-3">
                                                    <label for="gender"><span class="error">*</span> Gender</label>
                                                    <select name="gender" id="edit-gender" class="custom-select show-tick">
                                                        <option value="0">Male</option>
                                                        <option value="1">Female</option>
                                                    </select>
                                                </div> -->
                                                <div class="col-2 form-group mb-3">
                                                    <label for="city">City</label>
                                                    @text("city", ["id" => "edit-city", "class" => "capitalize"])
                                                </div>
                                            </div> 
                                        </div>
                                        <div class="separator-breadcrumb border-top"></div>
                                        <div class="row">
                                            <div class="col-md-6 form-group mb-3">
                                                <label for="addr1">Address</label>
                                                @text("address", ["id" => "edit-address"])
                                            </div>
                                        </div>
                                        <div class="separator-breadcrumb border-top"></div>        
                                        <div class="card-footer">
                                            <div class="mc-footer">
                                                <div class="row">
                                                    <div class="col-lg-12 text-right">
                                                        <button type="button" class="btn  btn-primary m-1" id="edit-name-btn">Update Changes</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                 <!-- end::form -->    
                            </div>
                            </form>     
                        </div>
                       <!--  <li class="nav-item">
                            <a class="nav-link " id="manage-password-tab" data-toggle="tab" href="#managePassword" role="tab" aria-controls="managePassword" aria-selected="false">Change Password</a>
                        </li> 
 -->
                         <div class="tab-pane fade" id="managePassword" role="tabpanel" aria-labelledby="manage-password-tab-tab">
                            <div class="card mb-4">
                                <div class="card-header">
                                    Change Password
                                </div>
                                <!--begin::form-->
                                <div id="edit-user-password-msg"></div>
                                <form action="{{ route("ajax.user.password.update") }}" id="change_password" name="change_password" method="POST" class="form-horizontal">
                                {{ csrf_field() }}
                                <input type="hidden" name="id" id="id">
                                    <div class="card-body">
                                        <div class="form-row ">
                                            <div class="col-md-6 form-group mb-3">
                                                <label for="password"><span class="error">*</span> Password</label>
                                                @password("password", ["id" => "edit-password",  "placeholder" => "Enter Password"])
                                            </div>
                                            <div class="col-md-6 form-group mb-3" >
                                                <label for="repassword"><span class="error">*</span> Confirm Password</label>
                                                @password("password_confirmation", ["id" => "edit-password_confirmation",  "placeholder" => "Confirm password"])
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="mc-footer">
                                            <div class="row">
                                                <div class="col-lg-12 text-right">
                                                    <button type="submit" class="btn  btn-primary m-1" id="edit-password-btn">Update Changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <!-- end::form -->
                            </div>
                          
                        </div>

                        <div class="tab-pane fade" id="mfa" role="tabpanel" aria-labelledby="mfa-tab">
                            <div class="card mb-4">
                                <div class="card-header">
                                    Multifactor Authentication Factor
                                </div>
                                <!--begin::form-->
                                <div id="edit-user-mfa"></div>
                                <form action="{{ route("user.mfa.update") }}" id="change_mfa" name="change_mfa" method="POST" class="form-horizontal">
                                {{ csrf_field() }}
                                <input type="hidden" name="id" id="id">
                                    <div class="card-body">
                                        <div class="form-row ">
                                            <div class="col-md-6 form-group mb-3">
                                                <label for="mfa"><span class="error">*</span> Verification Code Sent on : </label>
                                                <div class="forms-element d-inline-flex ml-3">
                                                    <label class="radio radio-primary mr-3">
                                                        <input type="radio"  id="mfa_status_sms" name="mfa_status" value="1">
                                                        <span>SMS</span>
                                                        <span class="checkmark"></span>
                                                    </label>
                                                    <label class="radio radio-primary mr-3">
                                                        <input type="radio"  id="mfa_status_config" name="mfa_status" value="0">
                                                        <span>Configuration</span>
                                                        <span class="checkmark"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="mc-footer">
                                            <div class="row">
                                                <div class="col-lg-12 text-right">
                                                    <button type="submit" class="btn  btn-primary m-1" id="edit-password-btn">Update Changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <!-- end::form -->
                            </div>
                        </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="mc-footer">
                    <div class="row">
                        <div class="col-lg-12 text-right">
                            <span id="button_div"></span>
                            <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- edit send Questionnaire -->
<div id="send_question_modal" class="modal fade" role="dialog" style="display:none">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="modelHeading1">Questionnaire</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <form method="POST" name="sendQuestionPatientForm" id="sendQuestionPatientForm">
                <!-- action=" route('save.patient.sendQuestionData')"> -->
            {{ csrf_field() }} 
            <div id ="error-msg"></div>
            <input type="hidden" name="send_QuestionpatientPatient_id" id="send_Questionpatient_id">
            <div class="row">
                <div class="form-group">
                    <div class="col-md-12  form-group mb-3"><b>Patient Name : </b> <span id ="send_question_patient_name"></span></div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-md-12  form-group mb-3 pl-3">            
                    <label for="name">Question</label><span class='error'>*</span>
                    @selectQuestionnaireTempWithSurgery("que_temp_id", ["id" => "que_temp_id","class" => "select2"])       
                    <!--selectdesiciontitle  selectsurgery("surgery_id[]",["id" =>"surgery_name","placeholder" => "Enter Surgery Name"]) -->
                    </div>  
                    <!-- <div class="col-md-12  form-group mb-3 pl-3">            
                        <label for="name">Surgery - </label><span id='send_question_surgery_name'></span>
                    </div> -->
                </div>
            </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" onClick="sentQuestions()" class="btn  btn-primary m-1">Send</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
        </div>

    </div>
</div>

    
    
    @section('page-js')
    <script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
    <script src="{{asset('assets/js/datatables.script.js')}}"></script>
    <script src="{{asset('assets/js/tooltip.script.js')}}"></script>
    <script type="text/javascript">
    
    
    $('body').on('click', '.editPatient', function () {
        $("#edit_patient_modal").modal("show");
        $("#patient_edit_form")[0].reset();
        var id = $(this).data('id');
        $('#edit_hidden_patient_id').val(id);
        $("input").removeClass("is-invalid");
        $("select").removeClass("is-invalid");
        $('.invalid-feedback').html(''); 
        $.get("/patients/patient-edit/"+ id +'/patientpopulate', function (data) {
            // alert(data.static.pid);
            $("#edit-fname").val(data.static.fname);
            $("#edit-lname").val(data.static.lname);
            $("#edit-mname").val(data.static.mname);
            $("#edit-suffix").val(data.static.suffix);

            $("#edit-dob").val(data.static.dob);
            $("#edit-gender").val(data.static.gender);

            $("#edit-country_code").val(data.static.country_code);
            $("#edit-number").val(data.static.mob);
            $("#edit-address").val(data.static.address);
            $("#edit-city").val(data.static.city);
            $("#edit-state").val(data.static.state).trigger('change');
            $("#edit-zipcode").val(data.static.zipcode);
            $("#edit-email").val(data.static.email); 
            $("#edit-practices").val(data.static.practice_id).trigger('change');
            $("#edit-provider").val(data.static.provider_id).trigger('change');
            if(data.static.practice_id!=null){
                var practiceVal = data.static.practice_id
                $.ajax({
                    url: '/org/get-provider/' + practiceVal,  // The backend route to get provider based on provider[this route in physician package]
                    type: 'GET',
                    success: function(response) {
                             $('#edit-provider').html(response); 
                             $("#edit-provider").val(data.static.provider_id).trigger('change');
                        },
                    error: function(xhr) {
                        console.error("An error occurred while fetching practices.");
                    }
                });
            }
        });
         
    });

    
    $('body').on('click', '.deletePatient', function () {
        var id = $(this).data('id');
        var checkstr = confirm("Are you sure you want to delete this Patient record?");
        if(checkstr == true){ 
            $.ajax({
                type: "get",
                url: "/patients/patient-delete/"+ id +"/patientDelete",
                success: function (data){
                getPatientList(null,null,null,null,null);
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                '<strong> Patient deleted successfully!</strong></div>';     
                $("#msg").html(txt);
                $("#msg").show();
                // Hide the alert after 5 seconds
                setTimeout(function () {
                    $("#msg").fadeOut('slow', function() {
                        $(this).remove(); // Remove the alert element from the DOM
                    });
                }, 5000);

                },
                error: function (data) {
                    console.log('Error:', data);
                }
            });
        }else{
            return false;
        }
    });

     
    $('body').on('click', '.editFunction', function () {
        $.ajax({
            type: "get",
            url: "/patients/patient-edit-surgery/"+ id +"/patientSurgeryedit",
                success: function (data){
                getSurgeryPatientList(patient_id);
                getPatientList(null,null,null,null,null);
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                '<strong> Surgery updated successfully!</strong></div>';     
                $("#error-msg").html(txt);
                $("#error-msg").show();
               
            // Hide the alert after 5 seconds
            setTimeout(function () {
                $("#msg").fadeOut('slow', function() {
                    $(this).remove(); // Remove the alert element from the DOM
                });
            }, 5000);

            },
            error: function (data) {
                console.log('Error:', data);
            }
        });
    });
    
    
    function deleteFunction(id){
        var patient_id = $('#patient_id').val();
        // alert(patient_id);
        var checkstr = confirm("Are you sure you want to delete this surgery?");
        if(checkstr == true){
            $.ajax({
                type: "get",
                url: "/patients/patient-delete-surgery/"+ id +"/patientSurgerydelete",
                success: function (data){
                getSurgeryPatientList(patient_id);
                getPatientList(null,null,null,null,null);
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                '<strong> Surgery deleted successfully!</strong></div>';     
                $("#error-msg").html(txt);
                $("#error-msg").show();
                // Hide the alert after 5 seconds
                setTimeout(function () {
                    $("#error-msg").fadeOut('slow', function() {
                        $(this).remove(); // Remove the alert element from the DOM
                    });
                }, 5000);

                },
                error: function (data) {
                    console.log('Error:', data);
                }
            });
        }else{
            return false;
        }
    };

    

    // function sentQuestions($id){
    //     // e.preventDefault(); // Prevent the form from submitting via the browser
    //     $.ajax({
    //         type: 'POST',
    //         url: "/patients/send-questions-render/"+$id,
    //         headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
    //         success:function(data) {
    //             var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">� </button><strong>'+data.Message+'</strong></div>';
    //                 $("#response-msg").html(txt);
    //                 $("#response-msg").show();
    //                 setTimeout(function () {
    //                     $("#response-msg").hide();
    //                 }, 5000);
                
    //         }
    //     });
    // }
    
    function sentQuestions(){
        $id =  $("#send_Questionpatient_id").val();
        // e.preventDefault(); // Prevent the form from submitting via the browser
          // Serialize form data
        var formData = $("#sendQuestionPatientForm").serialize(); // Replace #your_form_id with the actual form ID
        $.ajax({
            type: 'POST',
            url: "/patients/send-questions-render/"+$id,
            data: formData,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success:function(data) {
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">� </button><strong>'+data.Message+'</strong></div>';
                    $("#response-msg").html(txt);
                    $("#response-msg").show();
                    $("#sendQuestionPatientForm")[0].reset();
                    $('#send_question_modal').modal('hide');
                    setTimeout(function () {
                        $("#response-msg").hide(); 
                    }, 5000);
                
            }
        });
    }

    // var onSendQuestionPatientSaveData = function (formObj, fields, response) {
    //     var form_name = 'sendQuestionPatientForm';//fields.values.form_name;
    //     if (response.status == 200) {
    //         var id = $('#send_Questionpatient_id').val();
    //         getPatientList(null,null,null,null,null);
    //         $("#sendQuestionPatientForm")[0].reset();
    //         var scrollPos = $(".main-content").offset().top;
    //         $(window).scrollTop(scrollPos);
    //         var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
    //                         '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
    //                         '<strong> Questions send successfully!</strong></div>';     
    //         $("#error-msg").html(txt);
    //         $("#error-msg").show();
    //         // Hide the alert after 5 seconds
    //         setTimeout(function () {
    //             $("#error-msg").fadeOut('slow', function() {
    //                 $(this).remove(); // Remove the alert element from the DOM
    //             });
    //         }, 5000);

    //     }
    // };

    // form.ajaxForm("sendQuestionPatientForm", onSendQuestionPatientSaveData, function () {
    //     return true;
    // });

    var surgerycount = 0;
   
    function additionalSurgery(formsObj) {
        var formName = $(formsObj).closest(":has(form)").find('form').attr('name');
        surgerycount++;
        $("form[name='" + formName + "'] #append_surgeries").append('<div class="row btn_remove mb-2" id="btn_removeSuregery_' + surgerycount + '"><div class="col-md-5 form-group mb-3">@selectsurgery("surgery_id[]",["id" =>"surgery_name_' + surgerycount + '" ,"placeholder" => "Enter Surgery Name"])<div class="invalid-feedback"></div></div><div class="col-md-5 form-group mb-3"><input type="date" class="form-control" name="surgery_date[]" id="surgerydate' + surgerycount + '"placeholder ="Enter Imaging"><div class="invalid-feedback"></div></div><i class="col-md-1 remove-icons i-Remove float-right mb-3" id="remove_imaging_' + surgerycount + '" title="Remove Surgery"></i></div>');
        $("form[name='" + formName + "'] #surgery_date" + surgerycount).val('');
    }
    var getPatientList = function(patient_id = null,practice_id = null, provider_id = null,surgery_date = null, que_status = null) {
        var columns = [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'fname',name: 'fname',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(full['mname'] == null && full['suffix']== null){
                            return full['fname']+' '+full['lname'];
                        }
                        else if(full['mname'] == null || full['suffix']!= null){
                            return full['fname']+' '+full['lname']+' '+full['suffix'];
                        }else if(full['mname'] != null || full['suffix']== null){
                            return full['fname']+' '+full['mname']+' '+full['lname'];
                        }else{
                            return full['fname']+' '+full['mname']+' '+full['lname'] +' '+full['suffix'];
                        }
                        
                    }
                },
                orderable: false
            },
            {data: 'dob', type: 'date-dd-mmm-yyyy', name: 'dob',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            {data: 'email', name: 'email'},
            {data: 'mob', name: 'mob'},
            
            // {data: 'providername',name: 'providername'}, 
            {data: 'f_name',name: 'f_name',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(full['l_name'] == null && full['l_name']== null){
                            return full['f_name'];
                        }
                        return full['f_name']+' '+full['l_name'];
                        
                    }
                },
                orderable: false
            },
            
            // {data: 'pracname',name: 'pracname'}, 

            // {data: 'name',name: 'name'},

            {data: 'surgery_date', type: 'date-dd-mmm-yyyy', name: 'surgery_date',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            {data: 'surgery_date', type: 'date-dd-mmm-yyyy', name: 'surgery_date',
                "render":function (value) {
                    if (value === null) { return "" }
                    else{
                        const date = new Date(value);
                        var today = new Date();
                
                        var timeDiff = date.getTime() - today.getTime();
                        var dayDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));
                        return (dayDiff >= 0) 
                ? dayDiff + " days to surgery" // Future date
                : Math.abs(dayDiff) + " days post surgery";
                        
                    
                    }
                } 
            },
            {data: 'add', name: 'add', orderable: false, searchable: false},

            {data: 'total_questions', name:'total_questions', 
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        return full['total_questions'];
                    }
                    return '';
                },
                orderable: false
            },

            {data: 'answer_count.total_answers', name:'answer_count.total_answers',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        return full['answer_count.total_answers'];
                    }
                    return '';
                } ,
                orderable: false
            },
            {data:'enrollment_consent',name:'enrollment_consent',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(full['enrollment_consent'] == 1){
                            return 'Yes';
                        }
                    }
                    return '';
                }
            },
            {data:'text_consent',name:'text_consent',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(full['text_consent'] == 1){
                            return 'Yes';
                        }
                    }
                    return ''; 
                }
            },
            // {data: 'template_id', name:'template_id',
            //     mRender: function(data, type, full, meta){
            //         if(data!='' && data!='NULL' && data!=undefined){
            //             return 'YES';
            //         }
            //         return ''; 
            //     }
            // },
            {data: 'name', name:'questions',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        return full['questions'];
                    }
                    return ''; 
                } 
            }, 
            // {data: 'questions', name: 'questions', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
        if(practice_id==''){practice_id=null;}                        
        if(patient_id==''){ patient_id=null; }
        if(provider_id=='')  { provider_id=null; }
        if(surgery_date==''){surgery_date=null;}
        if(que_status==''){que_status=null;}  
    
        util.renderDataTable('patient-list',"/patients/patients-list/" + patient_id +"/" + practice_id + "/" + provider_id + "/" + surgery_date + "/" + que_status + "/search", columns, "{{ asset('') }}");  
    }
    var getSurgeryPatientList = function(patient_id = null) {
            var columns = [ 
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},

                {data: 'name',name: 'name'},

                {data: 'surgery_date', type: 'date-dd-mmm-yyyy', name: 'surgery_date',
                    "render":function (value) {
                        if (value === null) return "";
                        return moment(value).format('MM-DD-YYYY');
                    } 
                },
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]

            util.renderDataTable('surgeries-list',"/patients/surgery-list/" + patient_id + "/search", columns, "{{ asset('') }}");  
    }

    
        // function formatDate() {
        //     var d = new Date(),
        //     month = '' + (d.getMonth() + 1),
        //     day = '' + d.getDate(),
        //     year = d.getFullYear();
        //     if (month.length < 2) month = '0' + month;
        //     if (day.length < 2) day = '0' + day;
        //     return [year,month, day].join('-');
        // }

        // var currentdate = formatDate();  
        
        $(document).ready(function() { 
                var patient_id = $('#patient').val();
                var practice_id = $('#practices').val();
                var provider_id = $('#provider').val();
                var surgery_date = $('#surgery_date').val();
                var que_status =  $('#questionstatus').val(); 
            // alert(surgery_date);
            getPatientList(patient_id,practice_id,provider_id,surgery_date,que_status);
            
            $("#addPatient").click(function() {
                $("#patient_registration_form")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#add_patient_modal").modal("show")
            });
            
            $("#filters").click(function(){
                var patient_id = $('#patient').val();
                var practice_id = $('#practices').val();
                var provider_id = $('#provider').val();
                var surgery_date = $('#surgery_date').val();
                var que_status = $('#questionstatus').val(); 
                getPatientList(patient_id,practice_id,provider_id,surgery_date,que_status);
            });

            $("#reset").click(function(){
                $('#provider').val('').trigger('change');
                $('#patient').val('').trigger('change');
                $('#practices').val('').trigger('change');
                $('#surgery_date').val('');
                $('#questionstatus').val('').trigger('change'); 
                getPatientList(null,null,null,null,null);
            }); 

            $('#country_code option:contains(United States (US) +1)').attr('selected', 'selected');

            $('body').on('click', '.surgeryPatient', function () {
                var id = $(this).data('id');
                $("#surgeriesPatientForm")[0].reset(),
                $('#append_surgeries').html('');
                $('#surgery_patient_modal').modal('show');
                var change_date_format = id.split('/');
                // var set_date = change_date_format[2] + '-' + change_date_format[1] + '-' + change_date_format[0];
                var pid = change_date_format[0];
                $("#patient_id").val(change_date_format[0]);
                $("#surgery_patient_name").html(change_date_format[1] + ' ' + change_date_format[2]+ ' ' + change_date_format[3]);
                getSurgeryPatientList(pid);
                $("input").removeClass("is-invalid");
                $("select").removeClass("is-invalid");
                $('.invalid-feedback').html(''); 
              
            });

            
            $('body').on('click', '.sendQuestion', function () {
                var id = $(this).data('id');
                $('#send_question_modal').modal('show');
                var change_date_format = id.split('/');
                // var set_date = change_date_format[2] + '-' + change_date_format[1] + '-' + change_date_format[0];
                var pid = change_date_format[0];
                $("#send_Questionpatient_id").val(pid);
                $("#send_question_patient_name").html(change_date_format[1] + ' ' + change_date_format[2]+ ' ' + change_date_format[3]);
                $("input").removeClass("is-invalid");
                $("select").removeClass("is-invalid");
                $('.invalid-feedback').html(''); 
              
            });
            
                     
        var onSurgerySaveData = function (formObj, fields, response) {
            var form_name = 'surgeriesPatientForm';//fields.values.form_name;
            if (response.status == 200) {
                // $('#surgery_patient_modal').modal('hide');
                var id = $('#patient_id').val();
                getSurgeryPatientList(id);
                getPatientList(null,null,null,null,null);
                $('#append_surgeries').html('');
                $("#surgeriesPatientForm")[0].reset();
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                '<strong> Surgery data saved successfully!</strong></div>';     
                $("#error-msg").html(txt);
                $("#error-msg").show();
                // Hide the alert after 5 seconds
                setTimeout(function () {
                    $("#error-msg").fadeOut('slow', function() {
                        $(this).remove(); // Remove the alert element from the DOM
                    });
                }, 5000);

            }
        };

            form.ajaxForm("surgeriesPatientForm", onSurgerySaveData, function () {
                return true;
            });
            //Family Data
            var onPatientData = function (formObj, fields, response) {
                var form_name = 'patient_registration_form';//fields.values.form_name;
                if (response.status == 200) {
                    // debugger;
                    $('#add_patient_modal').modal('hide'); 
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);
                    var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                    '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                    '<strong> Patient data saved successfully!</strong></div>';     
                    $("#msg").html(txt);
                    $("#msg").show();
                    getPatientList(null,null,null,null,null);
                   // Hide the alert after 5 seconds
                    setTimeout(function () {
                        $("#msg").fadeOut('slow', function() {
                            $(this).remove(); // Remove the alert element from the DOM
                        });
                    }, 5000);

                }
            };
            
            form.ajaxForm("patient_registration_form", onPatientData, function () {
                return true;
            });

            var onPatientUpdateData = function (formObj, fields, response) {
                var form_name = 'patient_edit_form';//fields.values.form_name;
                if (response.status == 200) {
                    $('#edit_patient_modal').modal('hide');
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);
                    var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                    '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                    '<strong> Patient data updated successfully!</strong></div>';     
                    $("#msg").html(txt);
                    $("#msg").show();
                    getPatientList(null,null,null,null,null);
                   // Hide the alert after 5 seconds
                    setTimeout(function () {
                        $("#msg").fadeOut('slow', function() {
                            $(this).remove(); // Remove the alert element from the DOM
                        });
                    }, 5000);

                }
            };
            
            form.ajaxForm("patient_edit_form", onPatientUpdateData, function () {
                return true;
            });


            function providerChange(providerVal,filter){
                    if(providerVal ==''){
                        providerVal = null;
                    }
                    // $('#practices').html(''); 
                    // $('#practices_inside_drp').html('');
                  $.ajax({
                    url: '/org/get-practices/' + providerVal,  // The backend route to get practices based on provider [this route in physician package]
                    type: 'GET',
                    success: function(response) {
                        if(filter==1){
                            // Assuming response contains the practice options (HTML <option> tags)
                             $('#practices').html(response); // Update the practices dropdown
                        }else{
                            //  $('#practices_inside_drp').html(response); 
                        }
                    },  
                    error: function(xhr) {
                        console.error("An error occurred while fetching practices.");
                    }
                });
            }

            // function questionnaireRealtedSurgery(que_temp_id){
            //     if(que_temp_id==''){
            //         que_temp_id = null;
            //     }
            //     $.ajax({
            //         url: '/org/get-surgery_name/' + que_temp_id,  // The backend route to get org based on QcTemplate[this route in decisionTree package]
            //         type: 'GET',
            //         success: function(response) { 
            //             // console.log(response[0].surgeries.name+'Response');
            //             $('#send_question_surgery_name').html(response[0].surgeries.name);
            //         }, 
            //         error: function(xhr) {
            //             console.error("An error occurred while fetching practices.");
            //         }
            //     });

            // }

            function practiceChange(practiceVal,filter){
                    if(practiceVal ==''){
                        practiceVal = null;
                    }
                    // $('#provider').html(''); 
                    // $('#provider_inside_drp').html('');
                  $.ajax({
                    url: '/org/get-provider/' + practiceVal,  // The backend route to get provider based on provider[this route in physician package]
                    type: 'GET',
                    success: function(response) { 
                        if(filter==1){
                            // Assuming response contains the practice options (HTML <option> tags)
                             $('#provider').html(response); // Update the provider dropdown
                        }else{
                             $('#provider_inside_drp').html(response);
                             $('#edit-provider').html(response); 
                        }
                    }, 
                    error: function(xhr) {
                        console.error("An error occurred while fetching practices.");
                    }
                });
            }
            function patientChange(providerVal,practiceVal){
                // alert(providerVal +'providerVal'+practiceVal);
                    if(providerVal ==''){
                        providerVal = null;
                    }
                    if(practiceVal ==''){
                        practiceVal = null;
                    }
                    $('#patient').html();
                   $.ajax({ 
                    url: '/org/get-patients/' + providerVal+'/'+practiceVal,  // The backend route to get practices based on provider [this route in physician package]
                    type: 'GET',
                    success: function(response) {
                        // Assuming response contains the practice options (HTML <option> tags)
                        $('#patient').html(response); // Update the practices dropdown
                    },
                    error: function(xhr) {
                        console.error("An error occurred while fetching practices.");
                    }
                });
            }
            
            $("#provider").change(function(){
                var providerVal = $("#provider").val();
                var practiceVal = null;
                var filter = 1;
                $('#practices').html('');
                providerChange(providerVal,filter);
                patientChange(providerVal,practiceVal);
            });

            $("#provider_inside_drp").change(function(){
                var providerVal = $("#provider_inside_drp").val(); 
                var filter = 2; 
                // $('#practices_inside_drp').html('');
                providerChange(providerVal,filter);  
            });
            
 
            $("#practices").change(function(){
                var providerVal = $("#provider").val();
                var practiceVal = $("#practices").val();
                patientChange(providerVal,practiceVal);
                 // Call an AJAX function or update the practices dropdown dynamically based on providerVal
            }); 

            $("#practices_inside_drp").change(function(){
                debugger;
                var practiceVal = $("#practices_inside_drp").val();
                var filter = 2; 
                // $('#provider_inside_drp').html('');
                // providerChange(providerVal,filter);
                practiceChange(practiceVal,filter);
            });
            $("#edit-practices").change(function(){
                var practiceVal = $("#edit-practices").val();
                var filter = 2; 
                practiceChange(practiceVal,filter);
            });
            
             
            // $("#que_temp_id").change(function(){
            //     var que_temp_id = $("#que_temp_id").val();
            //     questionnaireRealtedSurgery(que_temp_id);
            // });
            
    });
    </script>
    @endsection     