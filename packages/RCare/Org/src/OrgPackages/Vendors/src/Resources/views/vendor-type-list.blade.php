@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
<div class="tsf-step-content">
  <div class="row">
    <div class="col-lg-12 mb-3">
      <div class="card">
        <div id="vendor_type_success"></div>
        <div class=" card-body">
          <div class="row">
           <div class="col-md-10">
          </div>
          <div class="col-md-2">
            <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addvendortype"> Add Vendor Type</a>  
          </div>
          <div class="separator-breadcrumb border-top"></div>
          @include('Theme::layouts.flash-message')
          <div class="table-responsive">
            <table id="vendorTypeList" class="display table table-striped table-bordered" style="width:100%">
              <thead>
                <tr>
                  <th width="20px">Sr No.</th>
                  <th width="20px">Type</th> 
                  <th width="20px">Created At</th>
                  <th width="20px">Last Modifed By</th>
                  <th width="20px">Last Modifed On</th>   
                  <th width="20px">Action</th>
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


<div class="modal fade" id="edit_vendor_type_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
     <div class="modal-header">
      <h4 class="modal-title" id="modelHeading1">Edit Vendor Type</h4>
      <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('update_vendor_type') }}" method="POST" id="EditVendorTypeForm" name="EditVendorTypeForm" class="form-horizontal">
        {{ csrf_field() }}
        <div class="modal-body">  
          <input type="hidden" name="id" id="hidden_vendortype_id">
          <div class="form-group">
            <div class="row">
              <div class="col-md-12  form-group mb-3 ">
               <label for="physicianname">Vendor Type<span style="color:red">*</span></label>
                  @text("name",["id" => "name"])
              </div>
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
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="add_vendor_type_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Add Vendor Type</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('create_vendor_type') }}" name="AddVendorTypeForm" id="AddVendorTypeForm" method="post">
        {{ csrf_field() }}
        <div class="modal-body">
          <div class="form-group">
            <div class="row">
              <div class="col-md-12  form-group mb-3 ">
               <label for="physicianame">Vendor type<span style="color:red">*</span></label>
               @text("name",["id" => "name"])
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
