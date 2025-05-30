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
             <div id="vendor_location_success"></div>
           </div>
           <div class="col-md-2">
             <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addVendorLocation">Add Vendor</a>
           </div>
           <div class="separator-breadcrumb border-top"></div>
           <!--  <a class="btn btn-success btn-sm " href="javascript:void(0)" id="addUser"> Add Role</a>    -->
           @include('Theme::layouts.flash-message')
           <div class="table-responsive">
             <table id="vendorLocationList" class="display table table-striped table-bordered" style="width:100%">
               <thead>
                 <tr>
                   <th width='10px'>Sr No.</th>
                   <th width='10px'>Vendor Name </th>
                   <th width='10px'>Type </th>
                   <th width='10px'>NPI</th>
                   <th width='10px'>Address</th>
                   <th width='10px'>Phone</th>
                   <th width='10px'>Services</th>
                   <th width='10px'>Last Modifed By</th>
                   <th width='10px'>Last Modifed On</th>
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
 <div class="modal fade" id="edit_vendor_location_modal" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content">
       <div class="modal-header">
         <h4 class="modal-title" id="user_modal_heading">Edit Vendor Location</h4>
         <button type="button" class="close" data-dismiss="modal">&times;</button>
       </div>
       <div class="modal-body">
          <form action="{{ route('update_org_vendor_location') }}" method="POST" id="EditVendorLocationForm" name="EditVendorLocationForm" class="form-horizontal">
            {{ csrf_field() }}
            <!--begin::form-->

            <div class="card mb-4">
              <div class="card-header">Edit Vendor Details</div>
              <!-- <div id="edit-vendor-msg"></div> -->
              <input type="hidden" name="id" id="id">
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

                    <div class="col-md-6  form-group mb-3 ">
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
     </div>
   </div>

 </div>
 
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
               <div class="col-md-4  form-group mb-3 pl-3">
                 <label for="name">Service Name</label><span class='error'>*</span>
                 <!-- @selectservice("service_id[]",["id" =>"service_name","placeholder" => "Enter Service Name"]) -->
                 <select id="service_name" name="service_name[]" class="form-select custom-select show-tick">
                   <option value="">Select Service</option>
                    <option value ="1">Home health</option>
                    <option value ="2">Physical therapy</option> 
                    <option value ="3">DME</option>
                   <!-- {{--@foreach($services as $service)
                   <option value="{{ $service->id }}">{{ $service->name }}</option>
                   @endforeach--}} -->
                 </select>
               </div>
               <div class="col-md-4  form-group mb-3">
                 <label for="cpt_code">CPT Code<span class='error'>*</span></label>
                 @text("cpt_code", ["id" => "cpt_code"])
               </div>
                
              <div class="col-md-4 form-group mb-3">
                <label for="name">Select Devices</label><span class='error'>*</span>
                <div class="wrapper">
                <button class="form-control toggle-next ellipsis" type="button">Select Devices</button>
                <div class="checkboxes" id="Lorems">
                  <div class="inner-wrap">
                   
                    <label>
                      <input type="checkbox" value="dolor" class="ckkBox val" />
                      <span>Test device 1 </span>
                    </label>

                    <label>
                      <input type="checkbox" value="lorem" class="ckkBox val" />
                      <span>Test device 2 </span>
                    </label>

                    <label>
                      <input type="checkbox" value="ipsum" class="ckkBox val" />
                      <span>Test device</span>
                    </label>
                  </div>
                </div>
                </div>
              </div>

              </div>
             <div class="col-md-12 form-group mb-3" id="append_services"></div>
             <i class="plus-icons i-Add" id="plus_icon_service_btn" class="btn btn-sprimary float-left" onclick="additionalService(this)" title="Add Surgeries"></i>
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
                    <!--<th>Category</th> -->
                 </tr>
               </thead>
               <tbody id="vendorServicesTable">
               </tbody>
             </table>
           </div>
         </div>
       </div>
      </form>
    </div>
   </div>
 </div>
 
 