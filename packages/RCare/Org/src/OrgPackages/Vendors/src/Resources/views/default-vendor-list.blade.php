@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
<div class="row">
    <div class="col-lg-12 mb-3">
        <div class="card">
            <div id="defaultvendor_success"></div>
            <div class=" card-body">
                <form name="vendorDefaultForm" id="vendorDefaultForm">
                    <!-- method="post" action="{{ route('save_update_default_vendor') }} -->
                    @csrf

                    <div id="vendor-error-msg"></div>
                    <input type="hidden" name="hidden_edit_vendor_id" id="hidden_edit_vendor_id">
                    <div class="form-group">
                        <div class="col-md-6  form-group mb-3">
                            <label for="Vendor_type">Select Vendor Type <span class='error'>*</span></label>
                            @selectvendortype("vendor_type",["id" => "default_type"])
                        </div>
                        <div class="col-md-6 form-group mb-3">            
                            <label for="vendor_name">Vendor Name <span class='error'>*</span></label>
                                @selectvendor("vendor_id",["id"=>"default_vendor_id"])
                        </div>
                        <div class="col-md-6  form-group mb-3">
                            <label for="physicianame">Select Clinic <span class='error'>*</span></label>
                            @selectpractices("practice_id", ["id" => "default_practice_id", "placeholder" => "Select Clinic Name" ])
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="default_clinic" name="default" value="1">
                            <label class="form-check-label" for="default_clinic">
                                Set as default clinic 
                            </label>
                        </div>
                    </div>

                    <div class="card-footer"> 
                        <div class="mc-footer"> 
                            <div class="row">
                                <div class="col-lg-12 text-right">
                                    <button type="button" class="btn btn-primary m-1" id="save_default_vendor">Save</button>
                                    <button type="button" class="btn btn-outline-secondary m-1" id="cancel_default_vendor">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive" style="margin:10px;">
                                <table id="defaultvendors-list" class="display table table-striped table-bordered" style="width:95%">
                                    <thead>
                                        <tr>
                                            <th>Sr No.</th>
                                            <th>Vendor Type</th>
                                            <th>Vendor Name</th>
                                            <th>Practice Name</th>
                                            <th>Default vendor</th>
                                            <th>Last Modified By</th>   
                                            <th>Last Modified at</th>
                                            <th>Created at</th>
                                            <th>Action</th> 
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Data loads dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
      </div>
    </div> 
</div>