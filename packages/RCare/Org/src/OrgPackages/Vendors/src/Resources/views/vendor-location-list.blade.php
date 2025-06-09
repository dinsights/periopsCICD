@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/datatables.min.css') }}">
@endsection

<div class="row">
  <div class="col-lg-12 mb-3">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-10">
            <div class="alert alert-success" id="success-alert" style="display: none;">
              <button type="button" class="close" data-dismiss="alert">x</button>
              <strong>Vendor Data saved successfully! </strong><span id="text"></span>
            </div>
            <div id="vendor_location_success"></div>
          </div>
          <div class="col-md-2">
            <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addVendorLocation">Add Vendor</a>
          </div>
          <div class="separator-breadcrumb border-top"></div>
          @include('Theme::layouts.flash-message')
          <div class="table-responsive">
            <table id="vendorLocationList" class="display table table-striped table-bordered" style="width:100%">
              <thead>
                <tr>
                  <th>Sr No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Vendor Name</th>
                  <th>Hippa Compliant</th>
                  <th>Type</th>
                  <th>NPI</th>
                  <th>Address</th>
                  <th>Phone</th>
                  <th>Services</th>
                  <th>Last Modified By</th>
                  <th>Last Modified On</th>
                  <th>Action</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Vendor Location Modal -->
<div class="modal fade" id="edit_vendor_location_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="user_modal_heading">Edit Vendor Location</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <ul class="nav nav-tabs" id="editUserTab" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="basic-details-tab" data-toggle="tab" href="#basicDetails" role="tab" aria-controls="basicDetails" aria-selected="true">Vendor Location Details</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="manage-password-tab" data-toggle="tab" href="#managePassword" role="tab" aria-controls="managePassword" aria-selected="false">Change Password</a>
          </li>
        </ul>
        <div class="tab-content" id="editUserTabContent">
          <!-- Basic Details Tab -->
          <div class="tab-pane fade show active" id="basicDetails" role="tabpanel" aria-labelledby="basic-details-tab">
           <form action="{{ route('update_org_vendor_location') }}" method="POST" id="EditVendorLocationForm" name="EditVendorLocationForm" class="form-horizontal">
                {{ csrf_field() }}
                <!--begin::form-->
                <div class="card mb-4">
                  <div class="card-header">Edit Vendor Details</div>
                  <!-- <div id="edit-vendor-msg"></div> -->
                  <input type="hidden" name="id" id="rowid">
                  <input type="hidden" name="vendor_location_id" id="vendor_location_id">
                  <div class="card-body">
                    <div class="form-group">
                      <div class="row">
                        <div class="col-md-6 form-group mb-3">
                          <label for="f_name"><span class="error">*</span> Vendor Name</label>
                          @selectvendor("vendor_id",["id"=>"vendor_id"])
                        </div>
                        <div class="col-md-6  form-group mb-3">
                          <label for="Vendor_type">Select Vendor Type <span class='error'>*</span></label>
                          <select name="vendor_type" id="vendor_type" class="form-select custom-select show-tick">
                            <option value ="1">Hospital</option>
                            <option value ="2">Pharmacy</option> 
                            <option value ="3">Lab</option>
                          </select>
                        </div>
                        
                        <div class="col-md-6 form-group mb-3">
                          <label for="NPI_number"> NPI Number</label>
                          @text("npi_number", ["id" => "npi_number"])
                        </div>
                        <div class="col-md-6 form-group mb-3">
                          <label for="tax_id"><span class="error">*</span> Tax ID</label>
                          @text("tax_id", ["id" => "tax_id"])
                        </div>

                        <div class="col-md-6 form-group mb-3">
                          <label for="hipaa_compliant"><span class="error">*</span> HIPAA Compliant</label>
                          <select name="hippa_compliment" id="hippa_compliment" class="form-select custom-select show-tick">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                          </select>
                        </div>
                        <div class="col-md-6  form-group mb-3 ">
                          <label for="email">Email<span class='error'>*</span></label>
                          @text('email',["id"=>"email"])
                        </div>
                        <div class="col-md-4 form-group mb-3" >
                            <label for="username"><span class="error">*</span> First Name</label>
                            @text("f_name", ["id" => "f_name", "class" => "capital-first "])
                        </div>
                        <div class="col-md-4 form-group mb-3">
                            <label for="username">Middle Name</label>
                            @text("m_name", ["id" => "m_name","class" => "capital-first"])
                        </div>
                        <div class="col-md-4 form-group mb-3">
                            <label for="username"><span class="error">*</span> Last Name</label>
                            @text("l_name", ["id" => "l_name","class" => "capital-first"])
                        </div>

                        <div class="col-md-12  form-group mb-3 ">
                            <label for="address">Address <span class='error'>*</span></label>
                          <textarea name="address" id="address" class="form-select custom-select"></textarea>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                          <label for="country_code"><span class="error">*</span>Country Code</label>
                          @selectcountrycode("country_code", ["id" => "country_code"])
                        </div>
                        <div class="col-md-6  form-group mb-3 ">
                          <label for="phone">Phone Number<span class='error'>*</span></label>
                          @phone('mob',["id"=>"mob"])
                        </div>
                      </div>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                          <div class="col-lg-12 text-right">
                            <button type="submit" class="btn  btn-primary m-1">Update</button>
                            <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
                          </div>
                      </div>
                    </div>
                  </div>
                  <!-- end::form -->
                </div>
              </form>
          </div>
          <!-- Change Password Tab -->
          <div class="tab-pane fade" id="managePassword" role="tabpanel" aria-labelledby="manage-password-tab">
            <!-- Include your ChangePasswordForm here -->
             <div class="card mb-4">
                  <div class="card-header">
                      Change Password
                  </div>
                  <!--begin::form-->
                  <div id="edit-user-password-msg"></div>
                  <form action="{{ route("ajax.vendorlocation.password.update") }}" id="change_password" name="change_password" method="POST" class="form-horizontal">
                  {{ csrf_field() }} 
                  <input type="hidden" name="vendor_location_id" id="vendor_location_id_change_pwd">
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
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Add Vendor Location Modal -->
<div class="modal fade" id="add_vendor_location_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Add Vendor Location</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('create_org_vendor_location') }}" name="AddVendorLocationForm" id="AddVendorLocationForm" method="post">
        {{ csrf_field() }}
         <div class="modal-body"> 
           <div class="form-group">
             <div class="row">
               <div class="col-md-6 form-group mb-3">
                 <label for="name"><span class="error">*</span> Vendor Name</label>
                 @selectvendor("vendor_id",["id"=>"vendor_id"])
               </div>
               <div class="col-md-6  form-group mb-3">
                 <label for="Vendor_type">Select Vendor Type <span class='error'>*</span></label>
                 <select name="vendor_type" id="vendor_type" class="form-select custom-select show-tick">
                    <option value ="1">Hospital</option>
                    <option value ="2">Pharmacy</option> 
                    <option value ="3">Lab</option>
                 </select>
               </div>

               <div class="col-md-6 form-group mb-3">
                 <label for="NPI_number"> NPI Number</label>
                 @text("npi_number", ["id" => "npi_number"])
               </div>
               <div class="col-md-6 form-group mb-3">
                 <label for="tax_id"><span class="error">*</span> Tax ID</label>
                 @text("tax_id", ["id" => "tax_id"])
               </div>

               <div class="col-md-6 form-group mb-3 ">
                 <label for="status">Status <span class='error'>*</span></label>
                 <select name="status" id="status" class="form-select custom-select show-tick">
                   <option value="1">Active</option>
                   <option value="0">Inactive</option>
                   <option value="2">Suspended</option>
                 </select>
               </div>
               <div class="col-md-6 form-group mb-3">
                 <label for="hipaa_compliant"><span class="error">*</span> HIPAA Compliant</label>
                 <select name="hippa_compliment" id="hippa_compliment" class="form-select custom-select show-tick">
                   <option value="1">Yes</option>
                   <option value="0">No</option>
                 </select>
               </div>
               <div class="col-md-12  form-group mb-3 ">
                 <label for="address">Address <span class='error'>*</span></label>
                 <textarea name="address" id="address" class="form-select custom-select"></textarea>
               </div>
                <div class="col-md-4 form-group mb-3" >
                  <label for="username"><span class="error">*</span> First Name</label>
                  @text("f_name", ["id" => "f_name", "class" => "capital-first "])
                </div>
                <div class="col-md-4 form-group mb-3">
                    <label for="username">Middle Name</label>
                    @text("m_name", ["id" => "m_name","class" => "capital-first"])
                </div>
                <div class="col-md-4 form-group mb-3">
                    <label for="username"><span class="error">*</span> Last Name</label>
                    @text("l_name", ["id" => "l_name","class" => "capital-first"])
                </div>
               <div class="col-md-6 form-group mb-3">
                 <label for="country_code"><span class="error">*</span>Country Code</label>
                 @selectcountrycode("country_code", ["id" => "country_code"])
               </div>
               <div class="col-md-6  form-group mb-3 ">
                 <label for="phone">Phone Number<span class='error'>*</span></label>
                 @phone('mob',["id"=>"mob"])
               </div>
                <div class="col-md-6  form-group mb-3 ">
                 <label for="email">Email<span class='error'>*</span></label>
                 @text('email',["id"=>"email"])
               </div>
               <div class="col-md-6  form-group mb-3 ">
                 <label for="phone">Password<span class='error'>*</span></label>
                 @text('password',["id"=>"password"])
               </div>
             </div>
           </div>
         </div>
       </form>
     </div>
   </div>
 </div>

 <!-- Services Modal -->
 <div class="modal fade" id="servicesModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
     <div class="modal-content">
       <div class="modal-header">
         <h4 class="modal-title" id="vendorServicesTitle">Vendor Services</h4>
         <button type="button" class="close" data-dismiss="modal">&times;</button>
       </div>
      <form action="{{ route('create_org_vendor_services') }}" method="POST" name="servicesForm" id="servicesForm">
        {{ csrf_field() }}
       <div class="modal-body">
          <input type="hidden" name="id" id="hidden_vendor_Services_id">
          <input type="hidden" name="vendor_id" id="hidden_vendor_id">
           <div id="error-msg"></div>
           
           <div id="vendor_services_success"></div>
           <div id="original_service_row">
            <div class="form-group">
              <div class="row">
                  <div class="col-md-4  form-group mb-3 pl-3">
                    <label for="name">Service Name</label><span class='error'>*</span>
                    @selectservice("service_id",["id"=>"service_id"])
                  </div>
                  <div class="col-md-4  form-group mb-3">
                    <label for="cpt_code">CPT Code<span class='error'>*</span></label>
                    @text("cpt_code", ["id" => "cpt_code"])
                  </div>
                    
                  <div class="col-md-4 form-group mb-3">
                    <label for="name">Select Devices</label> 
                    <!-- <span class='error'>*</span> -->
                    @selectservicedevice("device_id", ["id" => "device_id","class"=>"select2","multiple"=>"multiple"])
                  </div>

                </div>
              <div class="col-md-12 form-group mb-3" id="append_services"></div>
              <i class="plus-icons i-Add" id="plus_icon_service_btn" class="btn btn-sprimary float-left" onclick="additionalService(this)" title="Add Surgeries"></i>
            </div>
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
             <table id="service-list" class="display table table-striped table-bordered" style="width:95%">
               <thead>
                 <tr>
                   <th>Service Name</th>
                   <th>CPT Code</th>
                   <th>Device</th>
                   <th>Updated By</th>
                   <th>Updated At</th>
                   <th>Action</th>
                    <!--<th>Category</th> -->
                 </tr>
               </thead>
             </table>
           </div>
         </div>
       </div>
      </form>
    </div>
  </div>
</div>

<!-- Services Modal -->
<div class="modal fade" id="servicesModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="vendorServicesTitle">Vendor Services</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('create_org_vendor_services') }}" method="POST" name="servicesForm" id="servicesForm">
        {{ csrf_field() }}
        <div class="modal-body">
          <div id="error-msg"></div>
          <div class="form-group">
            <div class="row">
              <div class="col-md-4 form-group mb-3 pl-3">
                <label for="service_name">Service Name<span class='error'>*</span></label>
                <select id="service_name" name="service_name[]" class="form-select custom-select show-tick">
                  <option value="">Select Service</option>
                  <option value="1">Home health</option>
                  <option value="2">Physical therapy</option>
                  <option value="3">DME</option>
                </select>
              </div>
              <div class="col-md-4 form-group mb-3">
                <label for="cpt_code">CPT Code<span class='error'>*</span></label>
                @text("cpt_code", ["id" => "cpt_code"])
              </div>
              <div class="col-md-4 form-group mb-3">
                <label for="devices">Select Devices<span class='error'>*</span></label>
                <div class="wrapper">
                  <button class="form-control toggle-next ellipsis" type="button">Select Devices</button>
                  <div class="checkboxes" id="Lorems">
                    <div class="inner-wrap">
                      <label>
                        <input type="checkbox" value="dolor" class="ckkBox val" />
                        <span>Test device 1</span>
                      </label>
                      <label>
                        <input type="checkbox" value="lorem" class="ckkBox val" />
                        <span>Test device 2</span>
                      </label>
                      <!-- Add more devices as needed -->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <div class="mc-footer">
            <div class="row">
              <div class="col-lg-12 text-right">
                <button type="submit" class="btn btn-primary m-1">Save</button>
                <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
