@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/datatables.min.css') }}">
<style>

#suggestion-box {
  background: #fff;
  border: 1px solid #ccc;
  max-height: 200px;
  overflow-y: auto;
  z-index: 999; 
  position: absolute;
  width: 100%;
}

.suggestion-item {
  padding: 8px;
  border-bottom: 1px solid #eee;
  cursor: pointer;
}

.suggestion-item:hover {
  background-color: #f0f0f0;
}


</style>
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
          </div>
          <div class="col-md-2">
            <button type="button" id="toggleVendorLocationForm" class="btn btn-primary toggleVendorLocationForm mb-3" style="display:none">Add Vendor Location</button>
          </div>
          <div class="separator-breadcrumb border-top"></div> 
          @include('Theme::layouts.flash-message')
          <!-- selected_vendor_id -->
            <div class="col-md-12 form-group mb-6">
              <input type="text" class="form-control vendor_search" placeholder="Search vendor..." />
              <input type="hidden" class="vendor_service_type" value="{{ $vendor_service_id }}">
              <input type="hidden" class="vendor_service_type_vednor_id">
            <div class="suggestion-box" style="display: none;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


