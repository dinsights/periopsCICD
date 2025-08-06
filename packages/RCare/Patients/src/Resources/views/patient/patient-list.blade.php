@extends('Theme::layouts_2.to-do-master')

@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">

    <style>
        /* ✅ Custom modal width for file upload modal */
        .custom-modal-width {
            max-width: 95% !important;
            width: 95% !important;
        }

          /* Prevent last_access_time column content from wrapping */
    #uploaded-files-table td:nth-child(3) {
        white-space: nowrap;
    }
    </style>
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
                                @date("surgery_date", ["id" => "filtersurgery_date","placeholder" => "Enter Date"])              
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
            <th>Days to/from Surgery</th>
            <th>Surgeries</th>
            <th>Total Questions</th>
            <th>Pending Questions</th> 
            <!--th>Questionnaire Status</th-->
            <th>Enrollment Consent</th>
            <th>Text Consent</th>
            <th>Send Questionnaire</th>
            <th>Vendor</th>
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
            <label for="email"><span class="error">*</span> Email Address</label>
            @email("email", ["id" => "email", "class" => "email"])
            </div>
            </div>
            <?php if(session()->get('role') =='2'){?>
            <div class="separator-breadcrumb border-top"></div>  
            <h5>Surgery Details</h5>
            <div class="separator-breadcrumb border-top"></div>   
            <div class="row">
            <div class="col-md-6 form-group mb-3">
            <label for="surgeryname">Surgery Name</label>
            @selectsurgery("surgery_id",["id" =>"surgery_regi_name","placeholder" => "Enter Surgery Name"])
            </div> 
            <div class="col-md-6 form-group mb-3">
            <label for="surgerydate">Surgery Date</label>
            @date("surgery_date", ["placeholder" => "Enter Surgery Date","id"=>"surgery_regi_date"])
            </div> 

            </div>
            <?php }?>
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
            <label for="practicename">Clinic<span class="error">*</span></label>
                @selectpracticespcp("practice_id", ["id" => "edit-practices"]) 
            </div>

            <div class="col-md-6 form-group mb-3">
            <label for="providername">Physician<span class="error">*</span></label>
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
            <label for="email"><span class="error">*</span> Email Address</label>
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
    <input type="hidden" name="hidden_edit_surgery_id" id="hidden_edit_surgery_id"> 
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
    @date("surgery_date[]", ["placeholder" => "Enter Surgery Date","id"=>"surgery_date"])
    </div>     
    </div>
    <div class="col-md-12 form-group mb-3" id="append_surgeries"></div>
    <i class="plus-icons i-Add" id="plus_icon_surgery_btn" class="btn btn-sprimary float-left"  onclick="additionalSurgery(this)" title="Add Surgeries"></i>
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
            <th>Surgery Date</th>
            <th>Created Date</th>
            <th>Updated Date</th>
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


<!-- Edit upload file  -->
<div class="modal fade" id="uploadfile_patient_modal" aria-hidden="true" style="display:none">
    <!-- <div class="modal-dialog"> -->
        <div class="modal-dialog modal-xl custom-modal-width">
        <div class="modal-content">
        
            <div class="modal-header">
                <h4 class="modal-title">Attach Files & Message for Patient</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <form method="POST" enctype="multipart/form-data" name ="uploadfilePatientForm" id="uploadfilePatientForm">
                    {{ csrf_field() }}

                    <div id ="error-msg-upload"></div>
                    <input type="hidden" name="hidden_edit_uploadfile_id" id="hidden_edit_uploadfile_id"> 
                    <input type="hidden" name="upload_patient_id" id="upload_patient_id">
                    <div class="row">
                        <div class="form-group">
                            <div class="col-md-12  form-group mb-3"><b>Patient Name : </b> <span id ="upload_patient_name"></span></div>
                        </div>
                    </div>

                    <!-- File Upload Input (Multiple) -->
                    <div class="form-group">
                        <label for="upload_file">Select Files <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="upload_file[]" id="upload_file" multiple accept=".pdf,.docx,.png,.jpg" required>
                        <small class="form-text text-muted">Allowed types: PDF, DOCX, PNG, JPG. Max size per file: 10MB.</small>
                    </div>

                    <!-- ✅ Add File Preview HERE -->
                    <!-- <div id="file-preview" style="margin-top:10px;"></div> -->
                    <div id="file-preview" style="display:flex; gap:10px; flex-wrap: wrap;"></div>


                    <!-- Text Area for message / note -->
                    <div class="form-group">
                        <label for="message_text">Message<span class="text-danger">*</span></label>
                        <textarea class="form-control" name="message_text" id="message_text" rows="4" placeholder="Enter your message or instructions here..."></textarea>
                    </div>



                    <!-- Action Buttons -->
                    <div class="text-right mt-3">
                        <button type="button" onClick="sentFile()"  class="btn btn-primary">Send</button>
                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>

                 <!-- 📄 DataTable for Uploaded Files -->
                  
              <div class="table-responsive" style="margin:10px;">
                    <table id="uploaded-files-table" class="display table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Sr No.</th>
                                <th>Uploaded File</th>
                                <th>Last Access Time</th>
                                <th>Preview Count</th>  
                                <th>Status</th>        
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dynamically populated via JS -->
                        </tbody>
                    </table>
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

<!-- select Vendor -->
<div id="select_vendor_modal" class="modal fade" role="dialog" style="display:none">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="modelHeading1">Vendor</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="selectVendorPatient_id" id="selectVendorPatient_id">
            <div class="row">
                <div class="form-group">
                    <div class="col-md-12  form-group mb-3"><b>Patient Name : </b> <span id ="select_vendor_patient_name"></span></div>
                </div>
            </div>
            <div class="form-group"> 
                <div class="row">
                    <div class="col-md-12  form-group mb-3 pl-3">   
                        @include('Patients::components.SubVendors.vendor-main')               
                    </div> 
                </div>
            </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn  btn-primary m-1 selectVendorServices">Next</button>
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
    
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('upload_file');
    const previewContainer = document.getElementById('file-preview');

    function updatePreview() {
        previewContainer.innerHTML = '';  // Clear preview area
        const files = input.files;

        Array.from(files).forEach((file, index) => {
            const fileDiv = document.createElement('div');
            fileDiv.style.position = 'relative';
            fileDiv.style.border = '1px solid #ddd';
            fileDiv.style.padding = '5px';
            fileDiv.style.borderRadius = '4px';
            fileDiv.style.width = '100px';
            fileDiv.style.textAlign = 'center';

            // Remove button (top right)
            const removeBtn = document.createElement('button');
            removeBtn.textContent = '×';  // Cross icon
            removeBtn.style.position = 'absolute';
            removeBtn.style.top = '2px';
            removeBtn.style.right = '2px';
            removeBtn.style.background = 'red';
            removeBtn.style.color = 'white';
            removeBtn.style.border = 'none';
            removeBtn.style.borderRadius = '50%';
            removeBtn.style.width = '20px';
            removeBtn.style.height = '20px';
            removeBtn.style.cursor = 'pointer';
            removeBtn.title = 'Remove this file';
            removeBtn.onclick = () => removeFile(index);

            fileDiv.appendChild(removeBtn);

            // Create clickable link to open file
            const fileLink = document.createElement('a');
            fileLink.href = URL.createObjectURL(file);
            fileLink.target = '_blank';           // Open in new tab
            fileLink.style.textDecoration = 'none';
            fileLink.style.color = 'inherit';
            fileLink.style.display = 'block';

            // Preview content inside the link
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.style.maxWidth = '90px';
                img.style.maxHeight = '90px';
                img.style.display = 'block';
                img.style.margin = 'auto';

                const reader = new FileReader();
                reader.onload = (e) => {
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);

                fileLink.appendChild(img);
            } else {
                const icon = document.createElement('div');
                icon.textContent = '📄'; // simple file icon
                icon.style.fontSize = '50px';
                icon.style.margin = 'auto';
                fileLink.appendChild(icon);
            }

            // Filename below image/icon inside link
            const fileName = document.createElement('div');
            fileName.style.fontSize = '12px';
            fileName.style.marginTop = '5px';
            fileName.style.wordBreak = 'break-word';
            fileName.textContent = file.name;
            fileLink.appendChild(fileName);

            fileDiv.appendChild(fileLink);
            previewContainer.appendChild(fileDiv);
        });
    }

    function removeFile(indexToRemove) {
        const dt = new DataTransfer();
        Array.from(input.files).forEach((file, i) => {
            if (i !== indexToRemove) dt.items.add(file);
        });
        input.files = dt.files;
        updatePreview();
    }

    input.addEventListener('change', updatePreview);
});

    // This regenerates a fake FileList for form submission
    function refreshFileInput() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        document.getElementById('upload_file').files = dataTransfer.files;
    }
    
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
                // var scrollPos = $(".main-content").offset().top;
                // $(window).scrollTop(scrollPos);
                // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                //                 '<strong> Patient deleted successfully!</strong></div>';     
                // $("#msg").html(txt);
                // $("#msg").show();
                // // Hide the alert after 5 seconds
                // setTimeout(function () {
                //     $("#msg").fadeOut('slow', function() {
                //         $(this).remove(); // Remove the alert element from the DOM
                //     });
                // }, 5000);

                $("#msg").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Patient deleted successfully!</strong></div>';
                $("#msg").html(txt);
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function () { $("#msg").hide(); }, 5000);

                },
                error: function (data) {
                    console.log('Error:', data);
                }
            });
        }else{
            return false;
        }
    });

     
    // $('body').on('click', '.editFunction', function () {
    function editFunction(id){
        $('#append_surgeries').html('');
        $("#surgeriesPatientForm")[0].reset();
        $('#hidden_edit_surgery_id').val(id);
        $("input").removeClass("is-invalid");
        $("select").removeClass("is-invalid");
        $('.invalid-feedback').html('');  
        $.get("/patients/patient-edit-surgery/"+ id +"/patientSurgeryedit", function (data) {
            $("#surgery_name").val(data.static.surgery_id).trigger('change');
            if (data.static.surgery_date && data.static.surgery_date !== 'null') {
                const surgeryDate = data.static.surgery_date.split(' ')[0];
                $("#surgery_date").val(surgeryDate); // Set the date without time
            } else {
                console.warn("Surgery date is either null or invalid.");
            }
        });

    };
    
    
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

    

<<<<<<< HEAD
=======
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

    var getUploadedFileList = function(patient_id = null) {

    var columns = [
        { data: 'DT_RowIndex', name: 'DT_RowIndex' },
        { data: 'file_url', name: 'file_url' },
        { data: 'last_access_time', name: 'last_access_time',
            "render": function (value) {
                if (!value) return '';
                return moment(value).format('MM-DD-YYYY hh:mm A');
            }
        },
        { data: 'preview_count', name: 'preview_count' },
         { data: 'status', name: 'status' } // ✅ Add status column
    ];



    util.renderDataTable('uploaded-files-table', "/patients/upload-files/" + patient_id + "/search", columns, "{{ asset('') }}");
};




>>>>>>> a136a5b200ef1f589e691766e71e53ce9f8ee8bf
    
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

<<<<<<< HEAD
=======
    function sentFile() {
        var form = $('#uploadfilePatientForm')[0];  // Get raw form element
        var formData = new FormData(form);          // Use FormData for file uploads

        // Clear previous messages
    $("#error-msg-upload").html('');
    $("#response-msg").html('');

        $.ajax({
            type: 'POST',
            url: "/patients/patient-upload-file",
            data: formData,
            processData: false,   // Important for FormData
            contentType: false,   // Important for FormData
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(data) {
                var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">×</button><strong>' + data.Message + '</strong></div>';
                $("#response-msg").html(txt).show();
                $("#uploadfilePatientForm")[0].reset();
                $('#uploadfile_patient_modal').modal('hide');
                
                setTimeout(function () {
                    $("#response-msg").hide();
                }, 5000);
            },
           error: function (xhr) {
            let errorHtml = '<div class="alert alert-danger"><ul>';

            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                let errors = xhr.responseJSON.errors;
                $.each(errors, function (key, messages) {
                    $.each(messages, function (index, message) {
                        errorHtml += '<li>' + message + '</li>';
                    });
                });
            } else {
                errorHtml += '<li>Something went wrong. Please try again.</li>';
            }

            errorHtml += '</ul></div>';
           // $("#error-msg-upload").html(errorHtml).hide().fadeIn();
            $("#error-msg-upload").hide().html(errorHtml).slideDown();
           // $("#error-msg-upload").html(errorHtml).show();



    //         // ⏱️ Hide after 5 seconds
    // setTimeout(function () {
    //     $('#upload-error-alert').fadeOut();
    // }, 5000);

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

>>>>>>> a136a5b200ef1f589e691766e71e53ce9f8ee8bf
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
            {
                data: 'surgery_date',
                type: 'date-dd-mmm-yyyy',
                name: 'surgery_date',
                "render": function(value) {
                    if (value === null) { 
                        return ""; 
                    } else {
                        const date = new Date(value);
                        var today = new Date();

                        // Calculate the time difference between today and the surgery date
                        var timeDiff = date.getTime() - today.getTime();
                        var dayDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));

                        // Return the appropriate message
                        if (dayDiff > 0) {
                            return dayDiff + " days to surgery"; // Future surgery
                        } else if (dayDiff < 0) {
                            return Math.abs(dayDiff) + " days post surgery"; // Past surgery
                        } else {
                            return "Surgery day"; // Surgery is today
                        }
                    }
                }
            },
            {data: 'add', name: 'add', orderable: false, searchable: false},
            {data: 'total_ques_resp', name:'total_ques_resp', 
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        return full['total_ques_resp'];
                    }
                    return '';
                },
                orderable: false
            },


            // {data: 'pending_ques_resp', name:'pending_ques_resp',
            //     mRender: function(data, type, full, meta){
            //         if(data!='' && data!='NULL' && data!=undefined){
            //             return full['pending_ques_resp'];
            //         }
            //         return '';
            //     } ,
            //     orderable: false
            // },
            { 
                data: 'pending_ques_resp', 
                name: 'answered_ques_resp',
                orderable: false,
                mRender: function(data, type, full, meta) {
                    if (full['total_ques_resp'] !== undefined && full['pending_ques_resp'] !== undefined) {
                        // If total_ques_resp is available, calculate the difference
                        const answeredQuestions = full['total_ques_resp'] - full['pending_ques_resp'];
                        return answeredQuestions >= 0 ? answeredQuestions : '';

                    }
                    // If total_ques_resp is missing, return blank
                    return '';
                }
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
                    if (full['surgery_date'] !== undefined && full['surgery_date'] !== undefined && full['surgery_date'] !== '' && full['surgery_date'] !== null) {
                        return full['questions'];
                    }
                    return ''; 
                } 
            }, 
<<<<<<< HEAD
            {data: 'vendor', name: 'vendor', orderable: false, searchable: false},
=======
            
            {data: 'addfile', name: 'addfile', orderable: false, searchable: false},
>>>>>>> a136a5b200ef1f589e691766e71e53ce9f8ee8bf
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
                {data: 'created_at', type: 'date-dd-mmm-yyyy', name: 'created_at',
                    "render":function (value) {
                        if (value === null) return "";
                        return moment(value).format('MM-DD-YYYY');
                    } 
                },
                {data: 'updated_at', type: 'date-dd-mmm-yyyy', name: 'updated_at',
                    "render":function (value) {
                        if (value === null) return "";
                        return moment(value).format('MM-DD-YYYY');
                    } 
                },
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]

            util.renderDataTable('surgeries-list',"/patients/surgery-list/" + patient_id + "/search", columns, "{{ asset('') }}");  
    }
   
    function refreshPatientDropdown() {   
        var url = '<?php echo (session()->get('role') != 2) ? '/patients/get-all-patient' : '/patients/get-assignpatients'; ?>';
        
        $.ajax({
            url: url, // The URL dynamically set based on the role
            type: 'GET',
            success: function (data) { 
                var $dropdown = $('#patient'); // Get the dropdown by ID
                $dropdown.empty(); // Clear existing options
                $dropdown.append('<option value="">Select Patient</option>'); // Default option

                $.each(data, function (index, Patient) {
                    console.log(Patient); // Debugging each object
                    // Concatenation corrected here
                    $dropdown.append('<option value="' + Patient.pid + '">' + Patient.fname + ' ' + Patient.lname + '</option>');
                });
            },
            error: function () {
                console.error("Error fetching updated patient.");
            }
        });
    }

        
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
            var surgery_date = $('#filtersurgery_date').val();
            var que_status = $('#questionstatus').val(); 
            getPatientList(patient_id,practice_id,provider_id,surgery_date,que_status);
        });

        $("#reset").click(function(){
            $('#provider').val('').trigger('change');
            $('#patient').val('').trigger('change');
            $('#practices').val('').trigger('change');
            $('#filtersurgery_date').val('');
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
        

        
        $('body').on('click', '.selectVendor', function () {
            var id = $(this).data('id');
            $('#select_vendor_modal').modal('show');
            var change_date_format = id.split('/');
            // var set_date = change_date_format[2] + '-' + change_date_format[1] + '-' + change_date_format[0];
            var pid = change_date_format[0];
            $("#selectVendorPatient_id").val(pid);
            $("#select_vendor_patient_name").html(change_date_format[1] + ' ' + change_date_format[2]+ ' ' + change_date_format[3]);
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
            
        });

            
        var onSurgerySaveData = function (formObj, fields, response) {
            var form_name = 'surgeriesPatientForm';
            if (response.status == 200) {
                // Get the patient ID
                var id = $('#patient_id').val();
                // Refresh patient surgery list and general patient list
                getSurgeryPatientList(id);
                getPatientList(null, null, null, null, null);
                // Clear the form fields and reset the form
                $('#append_surgeries').html('');
                $("#" + form_name)[0].reset();

                // Scroll to the top of the main content area
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);

                // Display the response message
                $("#error-msg").html(response.data.html);
                $("#error-msg").show();

                // Hide the alert after 5 seconds
                setTimeout(function () {
                    $("#error-msg").fadeOut('slow', function() {
                        $(this).html(''); // Clear the alert content instead of removing the element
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
            //     $('#add_patient_modal').modal('hide'); 
            //     var scrollPos = $(".main-content").offset().top;
            //     $(window).scrollTop(scrollPos);
            //     var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
            //                     '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
            //                     '<strong> Patient data saved successfully!</strong></div>';     
            //     $("#msg").html(txt);
            //     $("#msg").show();
            //     getPatientList(null,null,null,null,null);
            //    // Hide the alert after 5 seconds
            //     setTimeout(function () {
            //         $("#msg").fadeOut('slow', function() {
            //             $(this).remove(); // Remove the alert element from the DOM
            //         });
            //     }, 5000);
                
            

            getPatientList(null,null,null,null,null);
            $("#msg").show();
            var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Patient data Added Successfully!</strong></div>';
            $("#msg").html(txt);
            // $("#success").html('<strong>User Saved Successfully!</strong>');        
            // $('#AddProviderSpecialityForm').trigger("reset");
            $('#add_patient_modal').modal('hide');
            var scrollPos = $(".main-content").offset().top;
            $(window).scrollTop(scrollPos);
            setTimeout(function () { $("#msg").hide(); }, 5000);
            refreshPatientDropdown();

            }
        };
        
        form.ajaxForm("patient_registration_form", onPatientData, function () {
            return true;
        });

        var onPatientUpdateData = function (formObj, fields, response) {
            var form_name = 'patient_edit_form';//fields.values.form_name;
            if (response.status == 200) {
                
            //     $('#edit_patient_modal').modal('hide');
            //     var scrollPos = $(".main-content").offset().top;
            //     $(window).scrollTop(scrollPos);
            //     var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
            //                     '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
            //                     '<strong> Patient data updated successfully!</strong></div>';     
            //     $("#msg").html(txt);
            //     $("#msg").show();
            //     getPatientList(null,null,null,null,null);
            //    // Hide the alert after 5 seconds
            //     setTimeout(function () {
            //         $("#msg").fadeOut('slow', function() {
            //             $(this).remove(); // Remove the alert element from the DOM
            //         });
            //     }, 5000);
                

            getPatientList(null,null,null,null,null);
            $("#msg").show();
            var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Patient data Updated Successfully!</strong></div>';
            $("#msg").html(txt);
            //$('#user_details').trigger("reset");
            $('#edit_patient_modal').modal('hide');
            var scrollPos = $(".main-content").offset().top;
            $(window).scrollTop(scrollPos);
            setTimeout(function () { $("#msg").hide(); }, 5000);
            refreshPatientDropdown();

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
<<<<<<< HEAD
        function practiceChange(practiceVal,filter){
                if(practiceVal ==''){
                    practiceVal = null;
                }
                // $('#provider').html(''); 
=======

        
        $(document).ready(function() { 
                var patient_id = $('#patient').val();
                var practice_id = $('#practices').val();
                var provider_id = $('#provider').val();
                var surgery_date = $('#surgery_date').val();
                // var que_status =  $('#questionstatus').val(); 
            // alert(surgery_date);
            getPatientList(patient_id,practice_id,provider_id,surgery_date,null);
            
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
                var surgery_date = $('#filtersurgery_date').val();
                // var que_status = $('#questionstatus').val(); 
                getPatientList(patient_id,practice_id,provider_id,surgery_date,null);
            });

            $("#reset").click(function(){
                $('#provider').val('').trigger('change');
                $('#patient').val('').trigger('change');
                $('#practices').val('').trigger('change');
                $('#filtersurgery_date').val('');
                // $('#questionstatus').val('').trigger('change'); 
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

           $(document).ready(function() {
            $('body').on('click', '.uploadfile', function () { 
                var id = $(this).data('id');
                $('#error-msg-upload').text('');
                $('#message_text').val('');
                $('#upload_patient_id').val('');
                $('#hidden_edit_uploadfile_id').val('');
                $('#file-preview').html('').show();  // Clear file preview and show again
                $('#upload_file').val(''); 
                var parts = id.split('/');
                var pid = parts[0];
                $("#upload_patient_id").val(parts[0]);
                $("#upload_patient_name").html(parts[1] + ' ' + parts[2] + ' ' + parts[3]);
                 // ✅ Load the uploaded file DataTable
                getUploadedFileList(pid);
                $('#uploadfile_patient_modal').modal('show');
                $("input").removeClass("is-invalid");
                $("select").removeClass("is-invalid");
                $('.invalid-feedback').html('');
            });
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
            
            // var onSurgerySaveData = function (formObj, fields, response) {
            //     var form_name = 'surgeriesPatientForm'; // fields.values.form_name;
            //     if (response.status == 200) {
            //         var id = $('#patient_id').val();
            //         getSurgeryPatientList(id);
            //         getPatientList(null, null, null, null, null);
            //         $('#append_surgeries').html('');
            //         $("#surgeriesPatientForm")[0].reset();
                    
            //         var scrollPos = $(".main-content").offset().top;
            //         $(window).scrollTop(scrollPos);
            //         $("#error-msg").html(response.data.html);
            //         $("#error-msg").show();
            //         // Hide the alert after 5 seconds
            //         setTimeout(function () {
            //             $("#error-msg").fadeOut('slow', function() {
            //                 $(this).remove(); // Remove the alert element from the DOM
            //             });
            //         }, 5000);
            //     }
            // };
             

            var onSurgerySaveData = function (formObj, fields, response) {
                var form_name = 'surgeriesPatientForm';
                if (response.status == 200) {
                    // Get the patient ID
                    var id = $('#patient_id').val();
                    // Refresh patient surgery list and general patient list
                    getSurgeryPatientList(id);
                    getPatientList(null, null, null, null, null);
                    // Clear the form fields and reset the form
                    $('#append_surgeries').html('');
                    $("#" + form_name)[0].reset();

                    // Scroll to the top of the main content area
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);

                    // Display the response message
                    $("#error-msg").html(response.data.html);
                    $("#error-msg").show();

                    // Hide the alert after 5 seconds
                    setTimeout(function () {
                        $("#error-msg").fadeOut('slow', function() {
                            $(this).html(''); // Clear the alert content instead of removing the element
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
                //     $('#add_patient_modal').modal('hide'); 
                //     var scrollPos = $(".main-content").offset().top;
                //     $(window).scrollTop(scrollPos);
                //     var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                //                     '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                //                     '<strong> Patient data saved successfully!</strong></div>';     
                //     $("#msg").html(txt);
                //     $("#msg").show();
                //     getPatientList(null,null,null,null,null);
                //    // Hide the alert after 5 seconds
                //     setTimeout(function () {
                //         $("#msg").fadeOut('slow', function() {
                //             $(this).remove(); // Remove the alert element from the DOM
                //         });
                //     }, 5000);
                    
                

                getPatientList(null,null,null,null,null);
                $("#msg").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Patient data Added Successfully!</strong></div>';
                $("#msg").html(txt);
                // $("#success").html('<strong>User Saved Successfully!</strong>');        
                // $('#AddProviderSpecialityForm').trigger("reset");
                $('#add_patient_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function () { $("#msg").hide(); }, 5000);
                refreshPatientDropdown();

                }
            };
            
            form.ajaxForm("patient_registration_form", onPatientData, function () {
                return true;
            });

            var onPatientUpdateData = function (formObj, fields, response) {
                var form_name = 'patient_edit_form';//fields.values.form_name;
                if (response.status == 200) {
                    
                //     $('#edit_patient_modal').modal('hide');
                //     var scrollPos = $(".main-content").offset().top;
                //     $(window).scrollTop(scrollPos);
                //     var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                //                     '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                //                     '<strong> Patient data updated successfully!</strong></div>';     
                //     $("#msg").html(txt);
                //     $("#msg").show();
                //     getPatientList(null,null,null,null,null);
                //    // Hide the alert after 5 seconds
                //     setTimeout(function () {
                //         $("#msg").fadeOut('slow', function() {
                //             $(this).remove(); // Remove the alert element from the DOM
                //         });
                //     }, 5000);
                    

                getPatientList(null,null,null,null,null);
                $("#msg").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Patient data Updated Successfully!</strong></div>';
                $("#msg").html(txt);
                //$('#user_details').trigger("reset");
                $('#edit_patient_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function () { $("#msg").hide(); }, 5000);
                refreshPatientDropdown();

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
                // debugger;
                var practiceVal = $("#practices_inside_drp").val();
                var filter = 2; 
>>>>>>> a136a5b200ef1f589e691766e71e53ce9f8ee8bf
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
            // debugger;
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
        
    });

    //vendor next page
    $('body').on('click', '.selectVendorServices', function () {   
        var patientId = $("#selectVendorPatient_id").val();
        var serviceId = $('.vendor_service_type').val();
        var selectedVendorId = $('.vendor_service_type_vednor_id').val();
        // alert(serviceId);
        if (patientId) { 
            const url = `/patients/vendorpatientdetails/${patientId}/${serviceId}/${selectedVendorId}`;
            window.open(url, '_blank'); // Open in new tab
        } else {
            alert("Patient ID not found.");
        }
    });

    </script>
    @endsection     