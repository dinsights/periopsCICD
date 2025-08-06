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
                  <th>User Name</th>
                  <th>Vendor Name</th>
                  <th>Email</th>
                  <th>Phone</th>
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
                        <div class="col-md-12 form-group mb-3">
                          <label for="f_name"><span class="error">*</span> Vendor Name</label>
                          @selectvendor("vendor_id",["id"=>"vendor_id"])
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
               <div class="col-md-12 form-group mb-3">
                 <label for="name"><span class="error">*</span> Vendor Name</label>
                 @selectvendor("vendor_id",["id"=>"vendor_id"])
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
           </div>
         </div>
      </form>
    </div>
  </div>
</div>

