@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card text-left">   
            <div class="card-body">
                <form id="" name="" method="post" action ="">
                    @csrf
                    <div class="form-row">
                        <?php if(session()->get('role')!=2)?>
                        <div class="col-md-3 form-group mb-6">
                            <label for="providerename">Physician</label>
                            @selectpcpprovider("provider_id", ["id" => "provider"]) 
                        </div>
                        <div class="col-md-3 form-group mb-6">
                            <label for="status">Status</label>
                            <select name="statusfilter" id="statusfilter" class="custom-select show-tick form-control">
                                <option value="">Select Status</option>
                                <option value="submitted" {{ old('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                                <option value="accepted" {{ old('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="denied" {{ old('status') == 'denied' ? 'selected' : '' }}>Denied</option>
                            </select>
                        </div>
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

<div class="tsf-step-content">
  <div class="row">
    <div class="col-lg-12 mb-3">
      <div class="card">
        <div id="approve-reject-message"></div>
        <div class=" card-body">
          <div class="row">
           <div class="col-md-10">
          </div>
          <div class="separator-breadcrumb border-top"></div>
          @include('Theme::layouts.flash-message')
          <div class="table-responsive">
            <table id="pendingvendorlist" class="display table table-striped table-bordered" style="width:100%">
              <thead>
                <tr>
                  <th width="20px">Sr No.</th>
                  <th>Vendor Name</th>
                    <th>Type</th>
                    <th>Physician</th>
                    <th>City</th>
                    <th>Fax</th>
                    <th>Notes</th>
                    <th>Email</th>
                    <th>Created at</th>
                    <th>Action</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <div class="mc-footer">
         <div class="row">
          <div class="col-lg-12 text-right" id="call-save-button" >
          </div>
        </div>
      </div>
    </div>
    </div>
    </div>
</div>
</div>



<div class="modal fade" id="approveVendorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Approve Vendor</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div id="loader" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); z-index:9999; text-align:center;">
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);">
                <div class="spinner-border text-light" role="status"></div>
                <p style="color:white; margin-top:10px;">Processing...</p>
            </div>
        </div>
        <!-- Your form will be loaded here -->
        <form action="{{ route('new.vendor.save') }}" method="POST" id="NewVendorForm" name="NewVendorForm" class="form-horizontal">
        @csrf
        <input type="hidden" name="vendormaster_form_id" id="vendormaster_form_id">
        <!-- 🔹 Card Body --> 
        <div class="card-body">
            <div class="form-group">
                <div class="row">
                    <!-- ✅ Vendor Info -->
                    <input type="hidden" name="vendormaster_id" id="vendormaster_id">
                    <div class="col-md-4 form-group mb-3">
                        <label for="addnew_vendor_name"><span class="error">*</span> Vendor Name</label>
                        @text("addnew_vendor_name", ["id" => "addnew_vendor_name"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="addnew_vendor_type">Select Vendor Type <span class="error">*</span></label>
                        @selectvendortype("addnew_vendor_type", ["id" => "addnew_vendor_type"])
                    </div>
                    
                    <div class="col-md-4 form-group mb-3">
                        <label for="fax_number">Fax Number</label>
                        @phone("addnew_vendor_fax_number", ["id" => "addnew_vendor_fax_number"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="npi_number">NPI Number</label>
                        @text("addnew_vendor_npi_number", ["id" => "addnew_vendor_npi_number"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="tax_id">Tax ID</label> 
                        @text("addnew_vendor_tax_id", ["id" => "addnew_vendor_tax_id"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="hippa_compliment"><span class="error">*</span> HIPAA Compliant</label>
                        <select name="addnew_vendor_hippa_compliment" id="addnew_vendor_hippa_compliment" class="form-select custom-select show-tick">
                            <option value="1" selected>Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group mb-3 ">
                      <label for="address1">Address1 <span class="error">*</span> </label>
                      @text("addnew_vendor_address_1",["id" => "addnew_vendor_address_1"])
                    </div>
                    <div class="col-md-6 form-group mb-3 ">
                      <label for="address2">Address2 </label>
                      @text("addnew_vendor_address_2",["id" => "addnew_vendor_address_2"])
                    </div>
                    <div class="col-md-4 form-group mb-3 ">
                        <label for="city">City <span class='error'>*</span></label>
                        @text("addnew_vendor_city", ["id" => "addnew_vendor_city", "class" => "capitalize"])
                    </div>
                    <div class="col-md-4 form-group mb-3 ">
                      <label for="state">State <span class='error'>*</span></label>
                      @selectstate("addnew_vendor_state", ["id" => "addnew_vendor_state"])
                    </div>
                    <div class="col-md-4 form-group mb-3">
                      <label for="zip">Zip Code</label>
                      @text("addnew_vendor_zipcode", ["id" => "addnew_vendor_zipcode"])
                    </div>
                    <!-- ✅ Vendor User Details -->
                    <input type="hidden" id="user_id" name="user_id">
                    <div class="col-md-12">
                        <h6 class="mt-3 mb-2 font-weight-bold">Vendor User Details</h6>
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="f_name"><span class="error">*</span> First Name</label>
                        @text("addnew_vendor_f_name", ["id" => "addnew_vendor_f_name", "class" => "capital-first"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="m_name">Middle Name</label>
                        @text("addnew_vendor_m_name", ["id" => "addnew_vendor_m_name", "class" => "capital-first"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="l_name"><span class="error">*</span> Last Name</label>
                        @text("addnew_vendor_l_name", ["id" => "addnew_vendor_l_name", "class" => "capital-first"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="country_code"><span class="error">*</span> Country Code</label>
                        @selectcountrycode("addnew_vendor_country_code", ["id" => "addnew_vendor_country_code"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="mob">Phone Number <span class="error">*</span></label>
                        @phone("addnew_vendor_mob", ["id" => "addnew_vendor_mob"])
                    </div>
                    
                    <div class="col-md-4 form-group mb-3">
                        <label for="email">Email <span class="error">*</span></label>
                        @text("addnew_vendor_email", ["id" => "addnew_vendor_email"])
                    </div>
                </div>
            </div>
            <div class="row form-group mb-3" id="password_fields">
              <div class="col-md-6 position-relative">
                  <label for="password">Password <span class="error">*</span></label>
                  <div class="input-group">
                      @text("addnew_vendor_password", ["id" => "addnew_vendor_password", "type" => "password", "class" => "form-control"])
                      <button type="button" class="togglePassword" data-target="#addnew_vendor_password">
                          <i class="text-20 i-Eye" style="color: #2196F3;"></i> 
                      </button>
                  </div>
              </div>

              <div class="col-md-6 position-relative">
                  <label for="cp">Confirm Password <span class="error">*</span></label>
                  <div class="input-group">
                      @text("addnew_vendor_password_confirmation", ["id" => "addnew_vendor_password_confirmation", "type" => "password", "class" => "form-control"])
                      <button type="button" class="togglePassword" data-target="#addnew_vendor_password_confirmation">
                          <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                      </button>
                  </div>
              </div>

              <div class="col-md-12 form-group mb-3">
              <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="default_clinic" name="default_clinic" value="1">
                  <label class="form-check-label" for="default_clinic">
                      Set as default vendor for physician
                  </label>
              </div>
          </div>





          </div>

        </div>

        <!-- 🔹 Card Footer -->
        <div class="card-footer">
            <div class="row">
                <div class="col-lg-12 text-right">
                    <button type="submit" class="btn btn-primary m-1">Save</button>
                    <button type="button" class="btn btn-outline-secondary m-1"  data-dismiss="modal" id="cancel_addnew_vendor">Cancel</button>
                </div>
            </div>
        </div>
    </form>
      </div>
    </div>
  </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="rejectForm">
        @csrf
        <input type="hidden" name="vendor_id" id="rejectVendorId">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Vendor</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Reason for Rejection <span class="text-danger">*</span></label>
                    <textarea name="admin_notes" id="admin_notes" class="form-control"></textarea>
                    <div class="invalid-feedback admin_notes_error"></div>
                    <!-- <textarea name="admin_notes" class="form-control" required></textarea> -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger">Reject</button>
                 <button type="button" class="btn btn-outline-secondary m-1"  data-dismiss="modal" id="cancel_reject_vendor">Cancel</button>
                <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button> -->
            </div>
        </div>
    </form>
  </div>
</div>
    
