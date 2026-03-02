@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/datatables.min.css') }}">
@endsection
<div id="newVendor_success" class="alert alert-success" style="display:none;"></div>
<div id="newVendor_error" class="alert alert-danger" style="display:none;"></div>
<div class="row">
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
                        <label for="addnew_vendor_name">Vendor Name <span class="error">*</span></label>
                        @text("vendor_name", ["id" => "vendor_name"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="addnew_vendor_type">Select Vendor Type <span class="error">*</span></label>
                        @selectvendortype("vendor_type_id", ["id" => "vendor_type_id"])
                    </div>
                    
                    <div class="col-md-4 form-group mb-3">
                        <label for="fax_number">Fax Number <span class="error">*</span></label>
                        @phone("fax_number", ["id" => "fax_number"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="npi_number">NPI Number</label>
                        @text("npi_number", ["id" => "npi_number"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="tax_id">Tax ID</label> 
                        @text("tax_id", ["id" => "tax_id"])
                    </div>
                    <div class="col-md-4 form-group mb-3 ">
                      <label for="address1">Address1  </label>
                      @text("address1",["id" => "address1"])
                    </div>
                    <!-- <div class="col-md-6 form-group mb-3 ">
                      <label for="address2">Address2 </label>
                      @text("addnew_vendor_address_2",["id" => "addnew_vendor_address_2"])
                    </div> -->
                    <div class="col-md-3 form-group mb-3 ">
                        <label for="city">City <span class="error">*</span></label>
                        @text("city", ["id" => "city", "class" => "capitalize"])
                    </div>
                    <div class="col-md-3 form-group mb-3 ">
                      <label for="state">State <span class="error">*</span></label>
                      @selectstate("state", ["id" => "state"])
                    </div>
                    <div class="col-md-3 form-group mb-3">
                      <label for="zip">Zip Code <span class="error">*</span></label>
                      @text("zip_code", ["id" => "zip_code"])
                    </div>
                    
                    <div class="col-md-3 form-group mb-3">
                        <label for="hippa_compliment"> HIPAA Compliant</label>
                        <select name="hipaa_compliant" id="hipaa_compliant" class="form-select custom-select show-tick">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <!-- ✅ Vendor User Details -->
                    <input type="hidden" id="user_id" name="user_id">
                    <div class="col-md-12">
                        <h6 class="mt-3 mb-2 font-weight-bold">Vendor User Details</h6>
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="f_name">First Name</label>
                        @text("first_name", ["id" => "first_name", "class" => "capital-first"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="m_name">Middle Name</label>
                        @text("middle_name", ["id" => "middle_name", "class" => "capital-first"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="l_name"> Last Name</label>
                        @text("last_name", ["id" => "last_name", "class" => "capital-first"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="country_code"> Country Code <span class="error">*</span> </label>
                        @selectcountrycode("country_code", ["id" => "country_code"])
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label for="mob">Phone Number <span class="error">*</span> </label>
                        @phone("phone_number", ["id" => "phone_number"])
                    </div>
                    
                    <div class="col-md-4 form-group mb-3">
                        <label for="email">Email <span class="error">*</span> </label>
                        @text("email", ["id" => "email"])
                    </div>

                     <div class="col-md-12 form-group mb-3">
                        <label for="notes">Notes</label><br>
                        <textarea name="comment" class="form-control" id="note"></textarea>  
                            <div class="invalid-feedback comments_error"></div>  
                        </div>

                        <!-- ✅ Add checkbox here -->
                        <div class="col-md-12 form-group mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="default" name="default" value="1">
                                <label class="form-check-label" for="default">
                                    Set as default vendor for physician
                                </label>
                            </div>
                        </div>
                </div>
            </div>
            <!-- <div class="row form-group mb-3" id="password_fields">
                <div class="col-md-6">
                    <label for="password">Password <span class="error">*</span></label>
                    @text("addnew_vendor_password", ["id" => "addnew_vendor_password", "type" => "password"])
                </div>

                <div class="col-md-6">
                    <label for="cp">Confirm Password <span class="error">*</span></label>
                    @text("addnew_vendor_password_confirmation", ["id" => "addnew_vendor_password_confirmation", "type" => "password"])
                </div>
            </div> -->
        </div>

        <!-- 🔹 Card Footer -->
        <div class="card-footer">
            <div class="row">
                <div class="col-lg-12 text-right">
                    <button type="submit" class="btn btn-primary m-1">Save</button>
                    <button type="button" class="btn btn-outline-secondary m-1" id="cancel_addnew_vendor">Cancel</button>
                </div>
            </div>
        </div> 
    </form>
</div>

<!-- 🔹 Vendor List Table -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="table-responsive">
            <table id="addnewvendors-list" class="display table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th width="10px">Sr No.</th>
                        <th width="30px">Vendor Name</th>
                        <th width="30px">User Name</th>
                        <th width="30px">Type</th>
                        <th width="30px">Email</th>
                        <th width="30px">Fax</th>
                        <th width="30px">Status</th>
                        <th width="20px">Notes</th>
                        <th width="20px">Request Date</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal for vendor Order History List -->
<div class="modal fade" id="PhysicianResponseListModal" tabindex="-1" role="dialog" aria-labelledby="referralListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- XL size for wider table -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Vendor Order History</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body"> 
              <ul class="nav nav-tabs" id="myIconTab" role="tablist">
                  <li class="nav-item">
                      <a class="nav-link active" id="order-icon-tab" data-toggle="tab" href="#order" role="tab" aria-controls="order" aria-selected="true">
                          <i class="nav-icon color-icon i-Telephone mr-1"></i>Order Details Note</a> 
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" id="response-icon-tab" data-toggle="tab" href="#response" role="tab" aria-controls="response" aria-selected="false">
                          <i class="nav-icon color-icon i-Home1 mr-1"></i>Response to Physician</a>
                  </li>
              </ul>
              <div class="tab-content" id="myIconTabContent">
                  <div class="tab-pane show active" id="order" role="tabpanel" aria-labelledby="order-icon-tab">
                      @include('Patients::vendor-refferal.physician-order-details-note')
                  </div>
                  
                  <div class="tab-pane " id="response" role="tabpanel" aria-labelledby="response-icon-tab">
                    @include('Patients::vendor-refferal.vendor-order-response-to-physician')
                  </div>
              </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal" id="close_order">Close</button>
            </div>
        </div>
    </div>
</div>


