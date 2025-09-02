<div class="card-body">
<form action="{{ route('patient.vendorpatient.save') }}" method="POST" name="patient_vendor_reffer_form" id="patient_vendor_reffer_form">  
@csrf     
  <div class="row">   
    <div class="col-md-12  form-group mb-3">
      <label for="Vendor_type">Select Vendor Type <span class='error'>*</span></label>
        @selectvendortype("vendor_type",["id" => "type"])
    </div>

    <div class="col-md-12 form-group mb-3" id="show_needed_vendor">
      <label for="f_name"><span class="error">*</span> Recommended Vendor</label> 
      @selectvendor("vendor_id",["id"=>"vendor_id"]) 
    </div>  

    <div class="col-md-12 form-group mb-3" id="show_all_vendor" style="display:none">
      <label for="f_name"><span class="error">*</span> All Vendor</label> 
      @selectvendor("all_vendor_id",["id"=>"all_vendor_id"])
    </div> 

    <div class="col-md-12  form-group mb-3" id="edit_patient_modal" style="display: none;">
      <div class="card">
        <div class="card-header">
            <h4 class="card-title">Patient Details</h4>
        </div>
          <div class="card-body">
            <div class="form-group">
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label for="practicename">Clinic <span class="error">*</span></label>
                        @selectpracticespcp("practice_id", ["id" => "edit-practices", "disabled" => true]) 
                    </div>

                    <div class="col-md-6 form-group mb-3">
                        <label for="providername">Physician <span class="error">*</span></label>
                        @selectpcpprovider("provider_id", ["id" => "edit-provider", "disabled" => true]) 
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label for="fname"><span class="error">*</span> First Name</label>
                        @text("fname", ["id" => "edit-fname", "class" => "capital-first", "disabled" => true])
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label for="lname"><span class="error">*</span> Last Name</label>
                        @text("lname", ["id" => "edit-lname", "class" => "capital-first", "disabled" => true])
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label for="mname">Middle Name</label>
                        @text("mname", ["id" => "edit-mname", "class" => "capital-first", "disabled" => true])
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label for="suffix">Suffix</label>
                        @text("suffix", ["id" => "edit-suffix", "class" => "capital-first", "disabled" => true])
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label><span class="error">*</span> Date of Birth</label>
                        @date("dob", ["id" => "edit-dob", "disabled" => true])
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label><span class="error">*</span> Gender</label>
                        @select("Gender", "gender", [0 => "Male", 1 => "Female", 2 => "Other", 3 => "Prefer Not to Say"], ['id' => 'edit-gender', 'disabled' => true])
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label>Country Code</label>
                        @selectcountrycode("country_code", ["id" => "edit-country_code", "disabled" => true]) 
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label for="mob"><span class="error">*</span> Contact Number</label>
                        @phone("mob", ["id"=> "edit-number", "disabled" => true])
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label for="email"><span class="error">*</span> Email Address</label>
                        @email("email", ["id" => "edit-email", "class" => "email", "disabled" => true])
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label for="surgeryname">Surgery <span class="error">*</span></label>
                        @selectsurgery("surgery_id",["id" =>"edit-surgery-name","placeholder" => "Enter Surgery Name", "disabled" => true])   
                    </div>

                    <div class="col-md-6 form-group mb-3">
                        <label for="surgeryDate">Surgery Date <span class="error">*</span></label>
                        @date("surgery_date", ["placeholder" => "Enter Surgery Date","id"=>"edit-surgery-date", "disabled" => true])
                    </div>
                </div>
            </div>
              <div class="form-group">
                <input type="hidden" id="edit_hidden_patient_id" name="hidden_patient_id">
                  <div class="row">
                    <div class="col-md-12 form-group mb-3">
                      <label for="comments">Comments</label><br>
                      <textarea name="comment" class="form-control" id="comment"></textarea>  
                        <div class="invalid-feedback comments_error"></div>  
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label for="relevant_clinical_notes">relevant clinical notes</label><br>
                        <textarea name="relevant_clinical_notes" class="form-control" id="relevant_clinical_notes"></textarea>  
                          <div class="invalid-feedback relevant_clinical_notes_error"></div>  
                    </div>
                    <div class="col-md-6 form-group mb-3">
                          <label for="site_specific_instructions">site specific instructions</label><br>
                          <textarea name="site_specific_instructions" class="form-control" id="site_specific_instructionsment"></textarea>  
                            <div class="invalid-feedback site_specific_instructions_error"></div>  
                    </div> 
                  </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label>Scheduled start date <span style="color:red">*</span> </label>
                            @date("schedule_start_date", ["placeholder" => "Enter Scheduled Date","id"=>"schedule_start_date"])       
                    </div>
                    <div class="col-md-6 form-group mb-3"> 
                        <label for="time">Execution Time (CST) <span style="color:red">*</span></label>     
                            @timetext("schedule_time",["id" => "schedule_time"]) 
                    </div>
                    <div class="col-md-5 form-group mb-3">
                        <div id="device-container" class="mt-3">
                            <label>Select Devices</label>
                            <div id="device_list"></div> {{-- This will be populated dynamically --}}
                        </div>
                    </div>
                </div>
              </div> 
          </div>
          <div class="card-footer text-right">
              <button type="button" class="btn btn-primary" data-toggle="modal" id="preview_vendor">Preivew Vendor Data</button>
              <button type="submit" class="btn btn-primary m-1" id="save_vendor" style="display:none">Save</button>
              <button type="button" class="btn btn-info m-1" id="patient_vendor_print" style="">Print</button>
              <button type="button" class="btn btn-outline-secondary m-1" id="unblock_preview" style="display:none">back</button>
              <!-- <button type="button" class="btn btn-outline-secondary m-1" onclick="window.history.back()">Close</button> -->
          </div>
      </div>
    </div>
  </div> 
</form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript"> 

$("#preview_vendor").click(function() {
    $("#unblock_preview").show();
    $("#save_vendor").show();
    $("#preview_vendor").hide();
    $("#patient_vendor_reffer_form").find("input[type='text'],input[type='checkbox'], select, input[type='time'], input[type='date'], textarea").prop("readonly", true);
});

$("#unblock_preview").click(function() {
    $("#preview_vendor").show();
    $("#save_vendor").hide();
    $("#unblock_preview").hide();
    $("#patient_vendor_reffer_form").find("input[type='text'],input[type='checkbox'], select, input[type='time'], input[type='date'], textarea").prop("readonly", false);
});


$("#patient_vendor_print").click(function(){
  var patientId = $("#edit_hidden_patient_id").val(); // get dynamically
  var vendor_type = $("#type").val();
  var vendor_id = $("#vendor_id").val();
  var surgery_id = $("#edit-surgery-name").val();
  var printUrl = '/patients/patient-populate/' + patientId + '/' + vendor_type + '/' + vendor_id + '/' + surgery_id +'/vendorpatientprint';
  window.open(printUrl, '_blank');
});


  
</script>