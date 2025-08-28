<div class="card-body">
  <div class="row">
    <div class="col-md-12  form-group mb-3">
      <label for="Vendor_type">Select Vendor Type <span class='error'>*</span></label>
        @selectvendortype("vendor_type",["id" => "type"])
    </div>
    <div class="col-md-12 form-group mb-3">
      <label for="f_name"><span class="error">*</span> Vendor Name</label>
      @selectvendor("vendor_id",["id"=>"vendor_id"])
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

                {{-- Address Fields (Hidden) --}}
                <div class="row" style="display:none">
                    <div class="col-6 form-group mb-3">
                        <label for="address">Address</label>
                        @text("address", ["id" => "edit-address", "disabled" => true])
                    </div>
                    <div class="col-6 form-group mb-3">
                        <label for="city">City</label>
                        @text("city", ["id" => "edit-city", "class" => "capitalize", "disabled" => true])
                    </div>
                    <div class="col-6 form-group mb-3">
                        <label for="state">State</label>
                        @selectstate("state", request()->input("state"))
                    </div>
                    <div class="col-6 form-group mb-3">
                        <label for="zipcode">Zipcode</label>
                        @text("Zipcode", ["id" => "edit-zipcode", "class" => "capitalize", "disabled" => true])
                    </div>
                </div>
            </div>
            <div class="form-group">
                <form action="{{ route('patient.vendorpatient.save') }}" method="POST" name="patient_edit_form" id="patient_edit_form">
                    {{ csrf_field() }}
                    <input type="hidden" id="edit_hidden_patient_id" name="hidden_patient_id">
                    <div class="row">
                      <div class="col-md-12 form-group mb-3">
                          <label for="comments">Comments</label><br>
                          <textarea name="comments" class="form-control" id="comments"></textarea>  
                          <div class="invalid-feedback comments_error"></div>  
                      </div>   
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label>Scheduled start date <span style="color:red">*</span> </label>
                                @date("scheduled_date", ["placeholder" => "Enter Scheduled Date","id"=>"schduled_date"])       
                        </div>
                        <div class="col-md-6 form-group mb-3"> 
                            <label for="time">Execution Time (CST) <span style="color:red">*</span></label>     
                                @timetext("time_of_execution",["id" => "time_of_execution"]) 
                        </div>
                        <div class="col-md-5 form-group mb-3">
                            <div id="device-container" class="mt-3">
                                <label>Select Devices</label>
                                <div id="device_list"></div> {{-- This will be populated dynamically --}}
                            </div>
                        </div>
                    </div>
                </form>
            </div> 
          </div>
          <div class="card-footer text-right">
              <button type="submit" class="btn btn-primary m-1">Save</button>
              <button type="button" class="btn btn-info m-1" id="patient_vendor_print">Print</button>
              <button type="button" class="btn btn-outline-secondary m-1" onclick="window.history.back()">Cancel</button>
          </div>
      </div>
    </div>
  </div> 
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript"> 
$("#patient_vendor_print").click(function(){
  var patientId = $("#edit_hidden_patient_id").val(); // get dynamically
  var vendor_type = $("#type").val();
  var vendor_id = $("#vendor_id").val();
  var surgery_id = $("#edit-surgery-name").val();
  var printUrl = '/patients/patient-populate/' + patientId + '/' + vendor_type + '/' + vendor_id + '/' + surgery_id +'/vendorpatientprint';
  window.open(printUrl, '_blank');
});
</script>