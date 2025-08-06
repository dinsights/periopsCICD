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
               <strong>Vendor Data saved successfully! </strong><span id="text"></span>
             </div>
             <div id="vendor_success"></div>
           </div>
           <div class="col-md-2">
             <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addVendor">Add Vendor</a>
           </div>
           <div class="separator-breadcrumb border-top"></div>
           <!--  <a class="btn btn-success btn-sm " href="javascript:void(0)" id="addUser"> Add Role</a>    -->
           @include('Theme::layouts.flash-message')
           <div class="table-responsive">
             <table id="vendorList" class="display table table-striped table-bordered" style="width:100%">
               <thead> 
                 <tr>
                   <th>Sr No.</th>
                   <th>Vendor Name </th>
                   <th>Type</th>
                   <th>Hippa Compliant</th>
                   <th>Tax Id</th>
                   <th>NPI</th>
                   <th>Address</th>
                   <th>Fax Number</th>
                   <th>Last Modifed By</th>
                   <th>Last Modifed On</th>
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

 <!-- Modal -->
<div class="modal fade" id="edit_vendor_modal" aria-hidden="true"> 
  <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
         <h4 class="modal-title" id="user_modal_heading">Edit Vendor</h4>
         <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
          <form action="{{ route('update_org_vendor') }}" method="POST" id="EditVendorForm" name="EditVendorForm" class="form-horizontal">
            {{ csrf_field() }}
            <!--begin::form-->
            <div class="modal-body">
              <input type="hidden" name="id" id="id">
              <div class="card-body"> 
                <div class="form-group">
                  <div class="row">
                    <div class="col-md-12 form-group mb-3">
                      <label for="vendor_name"> vendor Name</label> 
                      @text("vendor_name", ["id" => "vendor_name"])
                    </div>
                    <div class="col-md-6  form-group mb-3">
                      <label for="Vendor_type">Select Vendor Type <span class='error'>*</span></label>
                      <select name="vendor_type" id="type" class="form-select custom-select show-tick">
                          <option value ="1">DME</option>
                          <option value ="2">Home Health</option> 
                          <option value ="3">Physical Lab</option>
                      </select>
                    </div>
                    <div class="col-md-6  form-group mb-3 ">
                      <label for="fax_number">Fax Number<span class='error'>*</span></label>
                      @text('fax_number',["id"=>"fax_number"])
                    </div>
                    <div class="col-md-6 form-group mb-3">
                      <label for="NPI_number"> NPI Number</label>
                      @text("npi_number", ["id" => "npi_number"])
                    </div>
                    <div class="col-md-6 form-group mb-3">
                      <label for="tax_id"><span class="error">*</span> Tax ID</label>
                      @text("tax_id", ["id" => "tax_id"])
                    </div>
                    <div class="col-md-6  form-group mb-3 ">
                      <label for="address1">Address1 <span class='error'>*</span></label>
                      @text("address_1",["id" => "address_1"])
                    </div>
                    <div class="col-md-6  form-group mb-3 ">
                      <label for="address2">Address2 <span class='error'>*</span></label>
                      @text("address_2",["id" => "address_2"])
                    </div>
                      <div class="col-md-6  form-group mb-3 ">
                      <label for="city">City <span class='error'>*</span></label>
                        @text("city", ["id" => "city", "class" => "capitalize"])
                    </div>
                    <div class="col-md-6  form-group mb-3 ">
                      <label for="state">state <span class='error'>*</span></label>
                          @selectstate("state", request()->input("state"))
                    </div>
                      <div class="col-md-6 form-group mb-3">
                          <label for="zip">Zip Code</label>
                          @text("zip", ["id" => "zipcode"])
                      </div>
                      <div class="col-md-6 form-group mb-3">
                      <label for="hipaa_compliant"><span class="error">*</span> HIPAA Compliant</label>
                      <select name="hippa_compliment" id="hippa_compliment" class="form-select custom-select show-tick">
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                      </select>
                    </div>
                  </div>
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
              <!-- end::form -->
          </form>
    </div>
  </div>
</div>
 
 <div class="modal fade" id="add_vendor_modal" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content">
       <div class="modal-header">
         <h4 class="modal-title" id="modelHeading1">Add Vendor</h4>
         <button type="button" class="close" data-dismiss="modal">&times;</button>
       </div>
       <form action="{{ route('create_org_vendor') }}" name="AddVendorForm" id="AddVendorForm" method="post">
         {{ csrf_field() }} 
         <div class="modal-body"> 
           <div class="form-group">
            <div class="row">
               <div class="col-md-12 form-group mb-3">
                 <label for="vendor_name"> Vendor Name</label>
                 @text("vendor_name", ["id" => "vendor_name"]) 
               </div>
               <div class="col-md-6  form-group mb-3">
                 <label for="Vendor_type">Select Vendor Type <span class='error'>*</span></label>
                 <select name="vendor_type" id="type" class="form-select custom-select show-tick">
                    <option value ="1">DME</option>
                    <option value ="2">Home Health</option> 
                    <option value ="3">Physical Lab</option>
                 </select>
               </div>
              <div class="col-md-6  form-group mb-3 "> 
                 <label for="fax_number">Fax Number<span class='error'>*</span></label>
                 @text('fax_number',["id"=>"fax_number"])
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
                   <!-- <option value="2">Suspended</option> -->
                 </select>
               </div>
               <div class="col-md-6 form-group mb-3">
                 <label for="hipaa_compliant"><span class="error">*</span> HIPAA Compliant</label>
                 <select name="hippa_compliment" id="hippa_compliment" class="form-select custom-select show-tick">
                   <option value="1">Yes</option>
                   <option value="0">No</option>
                 </select>
               </div>
               <div class="col-md-6  form-group mb-3 ">
                 <label for="address1">Address1 <span class='error'>*</span></label>
                 @text("address_1",["id" => "address_1"])
               </div>
               <div class="col-md-6  form-group mb-3 ">
                 <label for="address_2">Address2 <span class='error'>*</span></label>
                 @text("address_2",["id" => "address_2"])
               </div>
                <div class="col-md-4  form-group mb-3 ">
                 <label for="city">City <span class='error'>*</span></label>
                 	@text("city", ["id" => "city", "class" => "capitalize"])
               </div>
               <div class="col-md-4  form-group mb-3 ">
                 <label for="state">state <span class='error'>*</span></label>
										@selectstate("state", request()->input("state"))
               </div>
                <div class="col-md-4 form-group mb-3">
                    <label for="zip">Zip Code</label>
                    @text("zip", ["id" => "zip"])
                </div>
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
       </form>
     </div>
   </div>
 </div>
