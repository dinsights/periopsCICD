 @section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
   <div class="row">
    <div class="col-lg-12 mb-3">
      <div class="card">
        <div class=" card-body">
          <div class="row">
            <div class="col-md-10">
             <div class="alert alert-success" id="success-alert" style="display: none;">
                <button type="button" class="close" data-dismiss="alert">x</button>
                <strong>Physician Data saved successfully! </strong><span id="text"></span>
              </div>
              <div id ="provider_success"></div>
            </div>
            <div class="col-md-2">
              <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addProvider">Add Physician</a>  
            </div>
            <div class="separator-breadcrumb border-top"></div>
          <!--  <a class="btn btn-success btn-sm " href="javascript:void(0)" id="addUser"> Add Role</a>    -->            
              @include('Theme::layouts.flash-message')
            <div class="table-responsive">
              <table id="providerList" class="display table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                    <th width='10px'>Sr No.</th>
                    <th width='10px'>Physician </th>
                    <th width='10px'>Clinic </th>
                    <th width='10px'>Speciality</th>
                    <th width='10px'>Phone Number</th>
                    <th width='10px'>Email ID</th>   
                    <th width='10px'>Created At</th>   
                    <th width='10px'>Last Modifed By</th>
                    <th width='10px'>Last Modifed On</th> 
                    <th width='10px'>Vendor Response</th>  
                    <th width='10px'>Action</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="edit_provider_modal" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">  
            <div class="modal-header">
              <h4 class="modal-title" id="user_modal_heading">Edit Physician</h4>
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
              </ul>
              <div class="tab-content" id="editUserTabContent">
                  <div class="tab-pane fade show active" id="basicDetails" role="tabpanel" aria-labelledby="basic-details-tab">
                      <form action="{{ route('update_org_provider') }}" method="POST" id="EditProviderForm" name="EditProviderForm" class="form-horizontal">
                          {{ csrf_field() }}
                          <!--begin::form-->
                          
                        <div class="card mb-4">
                          <div class="card-header">Edit Physician Details</div>
                          <div id="edit-user-msg"></div>
                          <input type="hidden" name="id" id="id">
                          <input type="hidden" name="uid" id="uid">
                          <div class="card-body">
                            <div class="form-group">
                              <div class="row">
                                <div class="col-md-6  form-group mb-3 ">
                                  <label for="physicianame">Select Clinic <span class='error'>*</span></label>
                                  @selectpractices("practice_id", ["id" => "practice_id", "placeholder" => "Select Clinic Name" ])
                                </div>
                                <div class="col-md-6  form-group mb-3" >
                                  <label for="speciality">Select Speciality</label>
                                  @selectspeciality("speciality_id",["id" => "speciality_id", "placeholder" => "Select Speciality" ])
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
                                <!-- <div class="col-md-6 form-group mb-3">
                                    <label>Date of Birth</label>
                                    @date("dob",["id" =>"dob"])
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>Gender</label>
                                    @select("Gender", "gender", [ 0 => "Male", 1 => "Female"], ['id' => 'gender'])
                                </div> -->
                                <div class="col-md-12  form-group mb-3 ">
                                  <label for="physicianname">Email <span class='error'>*</span></label>
                                  @email('email',["id" => "email"])
                                </div> 
                                <!-- <div class="col-6 form-group mb-3">
                                    <label for="city">City</label>
                                    @text("city", ["id" => "city", "class" => "capitalize"])
                                </div> -->
                                <div class="col-md-6 form-group mb-3">
                                  <label>Country Code</label>
                                  @selectcountrycode("country_code", ["id" => "country_code"]) 
                                </div>
                                <div class="col-md-6  form-group mb-3 ">
                                  <label for="name">Phone Number<span class='error'>*</span></label>
                                  @phone('phone',["id"=>"phone"])
                                </div> 
                                <!-- <div class="col-md-12  form-group mb-3 ">
                                <label for="physicianname">Address<span class='error'>*</span></label>
                                @text('address',["id"=>"address"])
                                </div> -->
                                
                                <div class="col-md-6 form-group mb-3" > 
                                    <label for="extn">Licenese Number</label>
                                    @text("licenese_number", ["id" =>"licenese_number"])
                                </div>
                                <div class="col-md-6 form-group mb-3" > 
                                    <label for="extn">Qualification</label>
                                    @text("qualification", ["id" =>"qualification"])
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="surgery_select" class=""> Surgery</label>
                                    <select name="surgery_id" id="surgery_id" class="select2" multiple="multiple">
                                        <option value="0">Select All Surgery</option>
                                        <!-- Dynamically populate the rest of the options -->
                                        @foreach($Medications as $Medication)
                                            <option value="{{ $Medication->id }}"> {{ $Medication->name }} </option>
                                        @endforeach
                                    </select>
                                </div>    
                                
                              </div>
                            </div> 
                            <div class="card-footer">
                              <div class="mc-footer">
                                <div class="row">
                                  <div class="col-lg-12 text-right">
                                    <button type="submit"  class="btn  btn-primary m-1">Update</button>
                                    <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!-- end::form -->   
                        </div> 
                      </form> 
                  </div>
                    <div class="tab-pane fade" id="managePassword" role="tabpanel" aria-labelledby="manage-password-tab-tab">
                      <div class="card mb-4">
                          <div class="card-header">
                              Change Password
                          </div>
                          <!--begin::form-->
                          <div id="edit-user-password-msg"></div>
                          <form action="{{ route("ajax.provider.password.update") }}" id="change_password" name="change_password" method="POST" class="form-horizontal">
                          {{ csrf_field() }}
                          <input type="hidden" name="phy_id" id="phy_id">
                              <div class="card-body">
                                <div class="form-group">
                                    <div class="row">
                                      <div class="col-md-6 form-group mb-3">
                                          <label for="password"><span class="error">*</span> Password</label>
                                          <div class="input-group">
                                          @password("password", ["id" => "edit-password",  "placeholder" => "Enter Password" , "class" => "form-control"])
                                       <div class="input-group-append">
                                          <button type="button" class="toggleEditPassword  btn btn-light" data-target="#edit-password">
                                              <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                                          </button>
                                        </div>
                                        </div>
                                        </div>
                                      <div class="col-md-6 form-group mb-3" >
                                          <label for="repassword"><span class="error">*</span> Confirm Password</label>
                                           <div class="input-group">
                                          @password("password_confirmation", ["id" => "edit-password_confirmation",  "placeholder" => "Confirm password" , "class" => "form-control"])
                                           <div class="input-group-append">
                                          <button type="button" class="toggleEditPassword  btn btn-light" data-target="#edit-password_confirmation">
                                              <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                                          </button>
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
                                              <button type="submit" class="btn  btn-primary m-1" id="edit-password-btn">Update Changes</button>
                                              <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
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


     


      <!-- <div class="card-footer">
          <div class="mc-footer">
              <div class="row">
                  <div class="col-lg-12 text-right">
                      <span id="button_div"></span>
                       <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
                  </div>
              </div>
          </div>
      </div> -->
    </div>
</div>
</div>




<div class="modal fade" id="add_provider_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Add Physician</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('create_org_provider') }}" name="AddProviderForm" id="AddProviderForm" method="post">
          {{ csrf_field() }}
        <div class="modal-body">
          <div class="form-group"> 
            <div class="row"> 
             <input type="hidden" name="role" value="2">
              <div class="col-md-6  form-group mb-3"> 
                <label for="physicianame">Select Clinic <span class='error'>*</span></label>
                @selectpractices("practice_id", ["placeholder" => "Select Clinic Name" ])
              </div>
               <div class="col-md-6  form-group mb-3" >
                <label for="speciality">Select Speciality</label>
                @selectspeciality("speciality_id",["id" =>"speciality_add","placeholder" => "Select Speciality" ])
              </div>
              <div class="col-md-4 form-group mb-3" >
                  <label for="username"><span class="error">*</span> First Name</label>
                  @text("f_name", ["id" => "f_name", "class" => "capital-first "])
              </div>
              <div class="col-md-4 form-group mb-3">
                  <label for="username"> Middle Name</label>
                  @text("m_name", ["id" => "m_name","class" => "capital-first"])
              </div>
              <div class="col-md-4 form-group mb-3">
                  <label for="username"><span class="error">*</span> Last Name</label>
                  @text("l_name", ["id" => "l_name","class" => "capital-first"])
              </div>
              <!-- <div class="col-md-6 form-group mb-3">
                  <label><span class="error">*</span>Date of Birth</label>
									@date("dob")
              </div>
              <div class="col-md-6 form-group mb-3">
                  <label><span class="error">*</span>Gender</label>
                  @select("Gender", "gender", [ 0 => "Male", 1 => "Female"])
              </div> -->
              <div class="col-md-12  form-group mb-3 ">
               <label for="physicianname">Email <span class='error'>*</span></label>
               @email('email')
              </div> 
              <div class="col-md-6 form-group mb-3">
                  <label for="password"><span class="error">*</span> Password</label>
                  <div class="input-group">
                  @password("password", ["id" => "password",  "placeholder" => "Enter Password" , "class" => "form-control"])
                  <div class="input-group-append">
                  <button type="button" class="togglePassword btn btn-light" data-target="#password">
                      <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                  </button>
                </div>
                 </div>
              </div>
              <div class="col-md-6 form-group mb-3" >
                  <label for="repassword"><span class="error">*</span> Confirm Password</label>
                    <div class="input-group">
                  @password("password_confirmation", ["id" => "password_confirmation",  "placeholder" => "Confirm password" , "class" => "form-control"])
                  <div class="input-group-append">
                   <button type="button" class="togglePassword btn btn-light" data-target="#password_confirmation">
            <i class="text-20 i-Eye" style="color: #2196F3;"></i>
              </button>
              </div>
              </div>
              </div>
              <!-- <div class="col-6 form-group mb-3">
                  <label for="city">City</label>
                  @text("city", ["id" => "city", "class" => "capitalize"])
              </div> -->
              <div class="col-md-6 form-group mb-3">
								<label><span class="error">*</span>Country Code</label>
								@selectcountrycode("country_code", ["id" => "country_code"]) 
							</div>
              <div class="col-md-6  form-group mb-3 ">
               <label for="name">Phone Number<span class='error'>*</span></label>
               @phone('phone')
              </div> 
              <!-- <div class="col-md-12  form-group mb-3 ">
               <label for="physicianname">Address<span class='error'>*</span></label>
               @text('address')
              </div> -->
              <div class="col-md-6 form-group mb-3" > 
                  <label for="extn">Licenese Number</label>
                  @text("licenese_number", ["id" =>"licenese_number"])
              </div>
              <div class="col-md-6 form-group mb-3" > 
                  <label for="extn">Qualification</label>
                  @text("qualification", ["id" =>"qualification"])
              </div>
              <div class="col-md-6 form-group mb-3">
                  <label for="surgery_select" class=""> Surgery</label>
                  @selectsurgerymulti("surgery_id",["id"=>"surgery_name", "class"=>"select2","multiple"=>"multiple"])
              </div>  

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
      </form>
    </div>
  </div> 
</div>


<!-- Modal for vendor Order History List -->
<div class="modal fade" id="VendorOrderHistoryListModal" tabindex="-1" role="dialog" aria-labelledby="referralListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- XL size for wider table -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Vendor Order History</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                 <table id="vendor-order-table" class="display table table-striped table-bordered nowrap" style="width: 100%; font-size: small;">
            <thead>
                <tr>
                    <th>Sr no</th>
                    <th>Patient Name</th> 
                    <th>Vendor Name</th>
                    <th>Vendor Type</th> 
                    <th>Order ID</th>
                    <th>Order Status</th>
                </tr>
            </thead>
            <tbody>
                <!-- Populated by DataTable -->
            </tbody>
        </table>


    <!-- ✅ Dynamic Content Injected Here -->
                <div id="dynamic-order-details">
                    <!-- This will be filled via AJAX -->
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal" id="close_order">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
  // $(document).ready(function(){
  //       // var selectedsurgery = <?php //echo json_encode($surgery); ?>;
  //       // console.log(selectedsurgery);
  //       // $("#surgery_name").select2();
  //       // $("#surgery_name").val(selectedsurgery).trigger('change');
  //     });

    
</script>