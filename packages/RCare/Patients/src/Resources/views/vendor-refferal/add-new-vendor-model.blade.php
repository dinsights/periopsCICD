@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/datatables.min.css') }}">
@endsection

<div class="row">
    <form action="{{ route('new.vendor.save') }}" method="POST" id="NewVendorForm" name="NewVendorForm" class="form-horizontal">
        @csrf
        <input type="hidden" name="id" id="id">

        <!-- 🔹 Card Body -->
        <div class="card-body">
            <div class="form-group">
                <div class="row">

                    <!-- ✅ Vendor Info -->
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
                        @text("addnew_vendor_fax_number", ["id" => "addnew_vendor_fax_number"])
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
                            <option value="1">Yes</option>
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
                
                    <div class="col-md-6 form-group mb-3">
                        <label for="password">Password <span class="error">*</span></label>
                        @text("addnew_vendor_password", ["id" => "addnew_vendor_password"])
                    </div>
                    
                    <div class="col-md-6 form-group mb-3">
                        <label for="cp">Confirm Password</label>
                        @text("addnew_vendor_confirm_password", ["id" => "addnew_vendor_confirm_password"])
                    </div>

                </div>
            </div>
        </div>

        <!-- 🔹 Card Footer -->
        <div class="card-footer">
            <div class="row">
                <div class="col-lg-12 text-right">
                    <button type="submit" class="btn btn-primary m-1">Save</button>
                    <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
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
                        <th width="10px">Vendor Name</th>
                        <th width="10px">Type</th>
                        <th width="10px">NPI</th>
                        <th width="10px">Address</th>
                        <th width="10px">Phone</th>
                        <th width="10px">Services</th>
                        <th width="10px">Last Modified By</th>
                        <th width="10px">Last Modified On</th>
                        <th width="10px">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

