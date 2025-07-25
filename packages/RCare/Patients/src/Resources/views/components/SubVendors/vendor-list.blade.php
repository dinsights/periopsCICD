@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/datatables.min.css') }}">
<style>
  .suggestion-box {
    border: 1px solid #ccc;
    position: absolute;
    background: white;
    z-index: 999;
    width: 100%;
  }
  .suggestion-item {
      padding: 5px;
      cursor: pointer;
  }
  .suggestion-item:hover {
      background: #eee;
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
            <div id="vendor_location_success"></div>
          </div>
          <div class="col-md-2">
            <button type="button" id="toggleVendorLocationForm" class="btn btn-primary toggleVendorLocationForm">Add Vendor Location</button>
          </div>
          <div class="separator-breadcrumb border-top"></div>
          @include('Theme::layouts.flash-message')
          <!-- selected_vendor_id -->
          <div class="col-md-12 form-group mb-6">
            <?php //echo ($vendor_type_id);?>
            <input type="text" id="vendor_search" name="vendor_search" class="form-control" placeholder="Search vendor..." autocomplete="off">
            <div id="suggestion-box" class="suggestion-box"></div>
              <label for="vendor_name">Select Vendor Name</label>
                @selectVendorTypeList("vendor_temp_id", ["id" => "vendor_temp_id", "class" => "select2"], $vendor_type_id)
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


