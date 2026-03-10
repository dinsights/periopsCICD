@extends('Theme::layouts_2.to-do-master')
@section('main-content')

<!-- Bootstrap Select CSS -->
<style>
  .wrapper {
    position: relative;
    width: 250px;
  }
  .toggle-next {
    width: 100%;
    cursor: pointer;
  }
  .checkboxes {
    display: none; /* hide by default */
    position: absolute;
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    max-height: 200px;
    overflow-y: auto;
    padding: 10px;
    box-sizing: border-box;
    z-index: 10;
    border-radius: 4px;
  }
  .checkboxes.show {
    display: block;
  }
  .checkboxes label {
    display: block;
    cursor: pointer;
    user-select: none;
    margin-bottom: 5px;
  }
</style>

<div class="row mb-4" id="call-sub-steps">
    <div class="col-md-12">
        <div class="card12">
            <div class="row ">
                <div class="col-md-12 ">
                    <div class="card text-left">
                        <div class="card-body">
                            <!-- <h4 class="card-title mb-3">Physician</h4> -->
                            <ul class="nav nav-tabs" id="myIconTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="vendor-icon-tab" data-toggle="tab" href="#vendor" role="tab" aria-controls="vendor" aria-selected="true">
                                        <i class="nav-icon color-icon i-Shop mr-1"></i>Vendors</a>
                                </li>
                                <li class="nav-item"> 
                                    <a class="nav-link" id="vendor-icon-tab" data-toggle="tab" href="#vendor-location" role="tab" aria-controls="vendor-location" aria-selected="true">
                                        <i class="nav-icon color-icon i-Administrator mr-1"></i>Vendor Users</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="vendor-icon-tab" data-toggle="tab" href="#vendor-type" role="tab" aria-controls="vendor-type" aria-selected="true">
                                        <i class="nav-icon color-icon i-ID-Card mr-1"></i>Vendor Types</a>
                                </li>
                                <li class="nav-item"> 
                                    <a class="nav-link" id="vendor-services-icon-tab" data-toggle="tab" href="#vendor-services" role="tab" aria-controls="vendor-services" aria-selected="false">
                                        <i class="nav-icon color-icon i-Tag-4 mr-1"></i>Vendor DME Devices</a>
                                </li>
                                <li class="nav-item"> 
                                    <a class="nav-link" id="vendor-pending-icon-tab" data-toggle="tab" href="#vendor-pending" role="tab" aria-controls="vendor-pending" aria-selected="false">
                                        <i class="nav-icon color-icon i-Professor mr-1"></i>Vendor Requests</a>
                                </li>
                                <li class="nav-item"> 
                                    <a class="nav-link" id="vendor-default-icon-tab" data-toggle="tab" href="#vendor-default" role="tab" aria-controls="vendor-default" aria-selected="false">
                                        <i class="nav-icon color-icon i-Administrator mr-1"></i>Default Vendor</a>
                                </li> 
                            </ul>
                            <div class="tab-content" id="myIconTabContent">
                                <div class="tab-pane show active" id="vendor" role="tabpanel" aria-labelledby="vendor-icon-tab">
                                    @include('Vendors::vendor-list') 
                                </div>
                                
                                <div class="tab-pane" id="vendor-location" role="tabpanel" aria-labelledby="vendor-location-icon-tab">
                                    @include('Vendors::vendor-location-list')
                                </div>
                                
                                <div class="tab-pane" id="vendor-type" role="tabpanel" aria-labelledby="vendor-type-icon-tab">
                                    @include('Vendors::vendor-type-list')
                                </div>

                                <div class="tab-pane" id="vendor-services" role="tabpanel" aria-labelledby="vendor-services-icon-tab">
                                    @include('Vendors::vendor-services-list') 
                                </div>

                                <div class="tab-pane" id="vendor-pending" role="tabpanel" aria-labelledby="vendor-pending-icon-tab">
                                    @include('Vendors::pending-vendor-list') 
                                </div>
                                <div class="tab-pane" id="vendor-default" role="tabpanel" aria-labelledby="vendor-default-icon-tab">
                                    @include('Vendors::default-vendor-list')  
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CONFIRMATION MODAL -->
<div class="modal fade" id="defaultVendorConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
          <div class="modal-header">
              <!-- <h5 class="modal-title">Default Vendor Conflict</h5> -->
               <h5 class="modal-title text-danger">Default Vendor Conflict</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>

          <div class="modal-body">
              <p id="defaultVendorMessage"></p>
          </div>

          <div class="modal-footer">
              <button type="button" id="confirmDefaultVendor" class="btn btn-primary">Continue</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          </div>
      </div>
  </div>
</div>




<div id="app"></div>
@endsection
@section('page-js')
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script type="text/javascript">
    
    $('#country_code option:contains(United States (US) +1)').attr('selected', 'selected');

    var renderVendorsTypeTable = function () {
        var columns = [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },

            {
                data: 'name',
                name: 'name'
            },

             {data: 'created_at',type: 'date-dd-mm-yyyy h:i:s', name: 'created_at',"render":function (value) {
                   if (value === null) return "";
                        return util.viewsDateFormatWithTime(value);
                    }
                },
            
            {data: 'users', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['l_name'] == null && data['f_name'] == null){
                            return '';
                        }else{
                            return data['f_name'] + ' ' + data['l_name'];
                        }
                    }else { return '';}    
                },orderable: false},
            {
                data: 'updated_at',
                name: 'updated_at',
                render: function (value) {
                    if (!value) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ];

        util.renderDataTable('vendorTypeList',"{{ route('vendor_type_list') }}",columns,"{{ asset('') }}");
    };

    var renderVendorsLocationTable = function () {
        var columns = [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },  

            {data: 'vendor_location_name', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['l_name'] == null && data['f_name'] == null){
                            return '';
                        }else{
                            return data['f_name'] + ' ' + data['l_name'];
                        }
                    }else { return '';}    
                },orderable: false
            },
            
            {data: 'vendors', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['vendor_name'] == null){
                            return '';
                        }else{
                            return data['vendor_name'];
                        }
                    }else { return '';}    
                },orderable: false
            },
            
            {data : 'email', name: 'email'},
            
            {
                data: 'mob',
                name: 'mob'
            },

            {data: 'created_at',type: 'date-dd-mm-yyyy h:i:s', name: 'created_at',"render":function (value) {
                   if (value === null) return "";
                        return util.viewsDateFormatWithTime(value);
                    }
                },
            
            {data: 'users', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['l_name'] == null && data['f_name'] == null){
                            return '';
                        }else{
                            return data['f_name'] + ' ' + data['l_name'];
                        }
                    }else { return '';}    
                },orderable: false},
            {
                data: 'updated_at',
                name: 'updated_at',
                render: function (value) {
                    if (!value) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ];

        util.renderDataTable('vendorLocationList',"{{ route('org_vendor_location_list') }}",columns,"{{ asset('') }}");
    };

    
    var renderServiceTable = function() {
        //alert("test");
        var columns = [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
        
            {data: 'cpd_code', name: 'cpd_code'},
            {
                data: 'device',
                name: 'device',
                mRender: function(data, type, full, meta) {
                    if (typeof data === 'string') {
                        try {
                            // Decode HTML entities (e.g., &quot; to ")
                            const decoded = data.replace(/&quot;/g, '"');

                            const parsed = JSON.parse(decoded);

                            if (Array.isArray(parsed)) {
                                return parsed.join(', ');
                            }

                            return data;
                        } catch (e) {
                            // Fallback if JSON.parse fails
                            return data;
                        }
                    }
                    return '';
                }
            },
             {data: 'created_at',type: 'date-dd-mm-yyyy h:i:s', name: 'created_at',"render":function (value) {
                   if (value === null) return "";
                        return util.viewsDateFormatWithTime(value);
                    }
                },

            // {
            //     data: 'status', name: 'status',
            //     mRender: function(data, type, full, meta) {
            //         return data == 1 ? 'Active' : 'Deactive';
            //     }
            // },
            // {data: 'created_at', name: 'created_at'},  
            {data: 'users', mRender: function(data, type, full, meta){
                if(data!='' && data!='NULL' && data!=undefined){
                    if(data['l_name'] == null && data['f_name'] == null){
                        return '';
                    }else{
                        return data['f_name'] + ' ' + data['l_name'];
                    } 
                }else { return '';}    
            },orderable: false}, 
            {data: 'updated_at', name: 'updated_at'}, 
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];
       // console.log(columns);
        var table = util.renderDataTable('ServicesList', "{{ route('org_services_list') }}", columns, "{{ asset('') }}");
    }

    var renderVendorsTable = function() {
        var columns = [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },

            {
                data: 'vendor_name',
                name: 'vendor_name'
            },

            {data: 'vendor_type_name', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        return data['name'] ;
                    }else { return '';}    
                },orderable: false},
            {
                data: 'hippa_compliment',
                name: 'hippa_compliment'
            },
            {
                data: 'tax_id',
                name: 'tax_id'
            },
            
            {
                data: 'npi_number',
                name: 'npi_number'
            },
            {
                data: 'address_1',
                name: 'address_1'
            },
            {
                data: 'fax_number',
                name: 'fax_number'
            },
             {data: 'created_at',type: 'date-dd-mm-yyyy h:i:s', name: 'created_at',"render":function (value) {
                   if (value === null) return "";
                        return util.viewsDateFormatWithTime(value);
                    }
                },

            {data: 'users', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['l_name'] == null && data['f_name'] == null){
                            return '';
                        }else{
                            return data['f_name'] + ' ' + data['l_name'];
                        }
                    }else { return '';}    
                },orderable: false},
            {
                data: 'updated_at',
                name: 'updated_at',
                render: function (value) {
                    if (!value) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ];

        util.renderDataTable('vendorList',"{{ route('org_vendor_list') }}",columns,"{{ asset('') }}");
    };

    
    var renderDefaultVendorsTable = function() {
        var columns = [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },
            
            {
                data: 'vendor_types.name',
                name: 'vendor_types.name'
            },

            {
                data: 'vendor.vendor_name',
                name: 'vendor.vendor_name'
            },

            {
                data: 'practice.name',
                name: 'practice.name'
            },

            {data: 'default', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['default'] == null && data['default'] == false){
                            return 'No';
                        }else{
                            return 'Yes'; 
                        }
                    }else { return '';}    
                },orderable: false
            },
            
            {data: 'users', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['l_name'] == null && data['f_name'] == null){
                            return '';
                        }else{
                            return data['f_name'] + ' ' + data['l_name'];
                        }
                    }else { return '';}    
                },orderable: false
            },
            {
                data: 'updated_at',
                name: 'updated_at',
                render: function (value) {
                    if (!value) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'created_at',
                name: 'created_at',
                render: function (value) {
                    if (!value) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false, 
                searchable: false
            }
        ];

        util.renderDataTable('defaultvendors-list',"{{ route('default_vendor') }}",columns,"{{ asset('') }}");
    };

 
    renderVendorsTable();
    renderVendorsLocationTable();
    renderVendorsTypeTable();
    renderServiceTable();
    renderDefaultVendorsTable();


$(document).ready(function() {
    // On page load, load without filters initially
    getVendorList(null, null);

    // When “Search” is clicked
    $("#filters").click(function(){
        var provider_id = $('#provider').val();
        var status = $('#statusfilter').val();
        getVendorList(provider_id, status);
    });


    $("#reset").click(function(){
        $('#provider').val('').trigger('change');
        $('#statusfilter').val('').trigger('change');
       
        getVendorList(null, null);
    });
});

 function getVendorList(provider_id = null, status = null) {
    // Prepare columns definition if needed (you already have them)
    var columns = [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'vendor_name', name: 'vendor_name' },
        { data: 'vendor_type', name: 'vendor_type', orderable: false, searchable: false },
        { data: 'physician', name: 'physician', orderable: false, searchable: false },
        { data: 'city', name: 'city' },
        { data: 'fax_number', name: 'fax_number' },
        { data: 'admin_notes', name: 'admin_notes' },
        { data: 'email', name: 'email' },
        {
        data: 'created_at',
        type: 'date-dd-mm-yyyy h:i:s',
        name: 'created_at',
        render: function(value) {
            if (!value) return "";
            return util.viewsDateFormatWithTime(value); // Use your custom function here
        }
    },
        { data: 'action', name: 'action', orderable: false, searchable: false }
    ];

    // Normalize empty strings to null
    provider_id = provider_id === '' ? null : provider_id;
    status = status === '' ? null : status;

    // Use DataTable render helper (or plain .DataTable) with ajax URL containing filters
    $('#pendingvendorlist').DataTable({
        processing: true,
        serverSide: true,
        destroy: true,  // Important: destroy previous instance when reinitializing
        ajax: {
            url: "{{ route('pending_vendor') }}",
            data: {
                provider_id: provider_id,
                status: status
            }
        },
        columns: columns
    });
}

$(document).on('click', '.togglePassword', function () {
    let target = $($(this).data('target'));
    let inputType = target.attr('type') === 'password' ? 'text' : 'password';
    target.attr('type', inputType);
    // Toggle icon
    $(this).find('i').toggleClass('i-Close');
});

// ========================================================================vendor crud====================================================================
        $("#addVendor").click(function() {
            $("#AddVendorForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#add_vendor_modal").modal("show");
        });

        $('body').on('click', '.editVendor', function() {
            var id = $(this).data('id');
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
            $('#edit_vendor_modal').modal('show');
            $.get("/org/ajax/vendor_populate" + '/' + id + '/vendorpopulate', function(data) {
                // console.log(data.EditVendorForm[0] +"VENDOR DATA");
                $('#id').val(id); 
                $('#vendor_name').val(data.EditVendorForm[0].vendor_name);
                $('#type').val(data.EditVendorForm[0].type).change();
                $('#fax_number').val(data.EditVendorForm[0].fax_number);
                $('#npi_number').val(data.EditVendorForm[0].npi_number);
                $('#tax_id').val(data.EditVendorForm[0].tax_id);
                if(data.EditVendorForm[0].hippa_compliment == true){
                    $('#hippa_compliment').val(1).change();
                }else{
                    $('#hippa_compliment').val(0).change();
                }
                $('#address_1').val(data.EditVendorForm[0].address_1);
                $('#address_2').val(data.EditVendorForm[0].address_2);
                $('#city').val(data.EditVendorForm[0].city);
                $('#state').val(data.EditVendorForm[0].state).change();
                $('#zipcode').val(data.EditVendorForm[0].zipcode);
            });
        });
        var onVendorSaveData = function(formObj, fields, response) {
            var form_name = 'AddVendorForm'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsTable();
                $("#vendor_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor data saved Successfully!</strong></div>';
                $("#vendor_success").html(txt);
                $('#AddVendorForm').trigger("reset");
                $('#add_vendor_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_success").hide();
                }, 5000);

            }
        };
        form.ajaxForm("AddVendorForm", onVendorSaveData, function() {
            return true;
        });
        var onVendorUpdateData = function(formObj, fields, response) {
            var form_name = 'EditVendorForm'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsTable();
                $("#vendor_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor data Updated Successfully!</strong></div>';
                $("#vendor_success").html(txt);
                $('#edit_vendor_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_success").hide();
                }, 5000);

            }
        };
        form.ajaxForm("EditVendorForm", onVendorUpdateData, function() {
            return true;
        });

        
        $('body').on('click', '.changeVendorsStatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');
            if (confirm("Are you sure you want to " + title + " this vendor.")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeVendorStatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        renderVendorsTable();
                        $("#vendor_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor ' + response + ' Successfully!</strong></div>';
                        $("#vendor_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function () {
                            $("#vendor_success").fadeOut('slow', function () {
                                $(this).empty(); // Clean up the alert
                            });
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
        });
//================================================================devices/services=================================================================================

        $("#addServices").click(function() {
            $("#AddServicesForm")[0].reset();
            $(".invalid-feedback").text("");
            $(".form-control").removeClass("is-invalid");

            // ✅ Keep only the first input field in #device-list
            let $deviceList = $("#device-list");
            $deviceList.find(".device-input").not(":first").remove(); // Remove all but first

            // ✅ Clear the first input field value (optional)
            $deviceList.find(".device-input:first input").val("");

            $("#add_services_modal").modal("show");
        });

        $(document).on("click", ".editServices", function() { 
            var id = $(this).data("id");
            $.ajax({
                url: '/org/populate-services/' + id,
                type: 'GET',
                success: function(response) { console.log(response); 
                    $("#EditServicesForm")[0].reset();
                    $(".invalid-feedback").text("");
                    $(".form-control").removeClass("is-invalid");
                    $("#hidden_Services_id").val(response.static[0].id);
                    $("#devices").val(response.static[0].device);
                    $("#cpt_code").val(response.static[0].cpd_code);

                    // Populate devices array
                    let devices = JSON.parse(response.static.device || '[]'); // fallback for null/empty
                    $("#device-list-edit").empty();
                    devices.forEach(function(device) {
                        $("#device-list-edit").append(`
                            <div class="input-group mb-2 device-input-edit">
                                <input type="text" name="devices[]" class="form-control" value="${device}" placeholder="Enter device name" required>
                                 <i class="i-Remove btn btn-danger btn-remove-device-edit" title="Remove Devices"></i>
                            </div>
                        `);
                    });

                    $("#edit_services_modal").modal("show");
                }
            });
        });


        $('body').on('click', '.changeServicesstatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');

            if (confirm("Are you sure you want to " + title + " this Service.")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeServicesstatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        renderServiceTable();
                        $("#provider_Services_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Speciality ' + response + ' Successfully!</strong></div>';
                        $("#provider_Services_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function () {
                            $("#provider_Services_success").fadeOut('slow', function () {
                                $(this).empty(); // Clean up the alert
                            });
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
        });

        var onServiceSaveData = function (formObj, fields, response) {
            if (response.status === 200) {
                renderServiceTable(); // Refresh your service table data (if needed)

                var successHtml = `
                    <div class="alert alert-success alert-block" style="margin-left: 1.1em; margin-right: 1.1em;">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>Devices saved successfully!</strong>
                    </div>
                `;

                $("#provider_Services_success").html(successHtml).show();

                $('#AddServicesForm').trigger("reset");
                $('#add_services_modal').modal('hide');

                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);

                // Auto-hide after 5 seconds
                setTimeout(function () {
                    $("#provider_Services_success").fadeOut('slow', function () {
                        $(this).empty(); // Clean up the alert
                    });
                }, 5000);
            }
        };

        form.ajaxForm("AddServicesForm", onServiceSaveData, function () {
            return true; // continue submitting
        });

        var onServiceUpdateData = function (formObj, fields, response) {
            if (response.status === 200) {
                renderServiceTable(); // Refresh your service table data (if needed)

                var successHtml = `
                    <div class="alert alert-success alert-block" style="margin-left: 1.1em; margin-right: 1.1em;">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>Device Update Successfully!</strong>
                    </div>
                `;

                $("#provider_Services_success").html(successHtml).show();

                $('#EditServicesForm').trigger("reset");
                $('#edit_services_modal').modal('hide');

                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);

                // Auto-hide after 5 seconds
                setTimeout(function () {
                    $("#provider_Services_success").fadeOut('slow', function () {
                        $(this).empty(); // Clean up the alert
                    });
                }, 5000);
            }
        };

        form.ajaxForm("EditServicesForm", onServiceUpdateData, function () {
            return true; // continue submitting
        });

    
//==================================================================vendorLocation==========================================================================
        
        $("#addVendorLocation").click(function() {
            $("#AddVendorLocationForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#add_vendor_location_modal").modal("show"); 
                $('#country_code option').each(function() {
                if ($(this).text().includes('United States') && $(this).val() === '+1') {
                    $(this).prop('selected', true);
                    $('#country_code').selectpicker('refresh'); // or trigger('change') for select2
                }
                });
                // $('#country_code option:contains(United States (US) +1)').attr('selected', 'selected');		
        });

        $('body').on('click', '.editVendorLocation', function() {
            var id = $(this).data('id');
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
        
            $('#edit_vendor_location_modal').modal('show');
            $.get("/org/ajax/vendor_populatelocation" + '/' + id + '/vendorpopulatelocation', function(data) {
                // alert(data.EditVendorLocationForm[0].vendor_id); 
                $('#rowid').val(data.EditVendorLocationForm[0].id);
                $("#vendor_location_id_change_pwd").val(data.EditVendorLocationForm[0].vendor_location_id);
                $('#vendor_location_id').val(data.EditVendorLocationForm[0].vendor_location_id);
                $('#vendor_id').val(data.EditVendorLocationForm[0].vendor_id).trigger('change');
                // $('#type').val(data.EditVendorLocationForm[0].type).trigger('change');
                $('#country_code').val(data.EditVendorLocationForm[0].country_code);
                $('#mob').val(data.EditVendorLocationForm[0].mob);
                $('#email').val(data.EditVendorLocationForm[0].email);
                $('#f_name').val(data.EditVendorLocationForm[0].vendor_location_name['f_name']);
                $('#l_name').val(data.EditVendorLocationForm[0].vendor_location_name['l_name']);
                $('#m_name').val(data.EditVendorLocationForm[0].vendor_location_name['m_name']);
            });
        });

        var onVendorLocationSaveData = function(formObj, fields, response) {
            var form_name = 'AddVendorLocationForm'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsLocationTable();
                $("#vendor_location_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor User data saved Successfully!</strong></div>';
                $("#vendor_location_success").html(txt);
                $('#AddVendorLocationForm').trigger("reset");
                $('#add_vendor_location_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_location_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("AddVendorLocationForm", onVendorLocationSaveData, function() {
            return true;
        });

        var onVendorLocationUpdateData = function(formObj, fields, response) {
            var form_name = 'edit_vendor_location_form'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsLocationTable();
                $("#vendor_location_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor User Data Updated Successfully!</strong></div>';
                $("#vendor_location_success").html(txt);
                $('#edit_vendor_location_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_location_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("edit_vendor_location_form", onVendorLocationUpdateData, function() {
            return true;
        });

        var onVendorLocationUpdatePasswordData = function(formObj, fields, response) {
            var form_name = 'change_password'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsLocationTable();
                $("#vendor_location_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor User Password Updated Successfully!</strong></div>';
                $("#vendor_location_success").html(txt);
                $('#edit_vendor_location_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_location_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("change_password", onVendorLocationUpdatePasswordData, function() {
            return true;
        });

        $('body').on('click', '.updateVendorLocationStatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');

            if (confirm("Are you sure you want to " + title + " this Vendor user details.")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeVendorLocationstatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        renderVendorsLocationTable();
                        $("#vendor_location_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>vendor user ' + response + ' Successfully!</strong></div>';
                        $("#vendor_location_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function() {
                            $("#vendor_location_success").hide();
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
        });

//==============================================================VendorType JS========================================================
        

        $("#addvendortype").click(function() {
            $("#AddVendorTypeForm")[0].reset(),
            $(".invalid-feedback").text(""),
            $(".form-control").removeClass("is-invalid"), 
            $("#add_vendor_type_modal").modal("show");
        });

        $('body').on('click', '.editVendorType', function() {
            var id = $(this).data('id');
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
            $("#EditVendorTypeForm")[0].reset(),
            $('#edit_vendor_type_modal').modal('show');
            $.get("/org/populate-type" + '/' + id , function(data) {
                $('#hidden_vendortype_id').val(data.EditVendorTypeForm[0].id);
                $('#name').val(data.EditVendorTypeForm[0].name); 
            });
        });

    
        $('body').on('click', '.VendorsTypeStatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');

            if (confirm("Are you sure you want to " + title + " this vendor type.")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changetypestatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        renderVendorsTypeTable();
                        $("#vendor_type_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor Type ' + response + ' Successfully!</strong></div>';
                        $("#vendor_type_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function () {
                            $("#vendor_type_success").fadeOut('slow', function () {
                                $(this).empty(); // Clean up the alert
                            });
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
        });


        var onVendorTypeSaveData = function(formObj, fields, response) {
            var form_name = 'AddVendorTypeForm'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsTypeTable();
                $("#vendor_type_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor Type Added Successfully!</strong></div>';
                $("#vendor_type_success").html(txt);
                // $("#success").html('<strong>User Saved Successfully!</strong>');
                $('#AddVendorTypeForm').trigger("reset");
                $('#add_vendor_type_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_type_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("AddVendorTypeForm", onVendorTypeSaveData, function() {
            return true;
        });


        var onVendorTypeUpdate = function(formObj, fields, response) {
            var form_name = 'EditVendorTypeForm'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsTypeTable();
                $("#vendor_type_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor type data Updated Successfully!</strong></div>';
                $("#vendor_type_success").html(txt);
                //$('#user_details').trigger("reset");
                $('#edit_vendor_type_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_type_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("EditVendorTypeForm", onVendorTypeUpdate, function() {
            return true;
        });

        $(document).on('click', '.approveVendor', function () {
            let vendorId = $(this).data('id');
            $.ajax({
                url: "/org/pending_vendor/" + vendorId,
                type: "GET",
                success: function (response) {
                    // Load the form into modal
                    $("#approveVendorFormContainer").html(response.html);
                    $("#vendormaster_id").val(vendorId);
                    // Auto populate form fields
                    $("#addnew_vendor_name").val(response.data.vendor_name);
                    $("#addnew_vendor_type").val(response.data.vendor_type_id).trigger("change");
                    $("#addnew_vendor_fax_number").val(response.data.fax_number);
                    $("#addnew_vendor_npi_number").val(response.data.npi_number);
                    $("#addnew_vendor_tax_id").val(response.data.tax_id);
                    if(response.data.hipaa_compliant == true || response.data.hipaa_compliant == "true"){
                        $("#addnew_vendor_hippa_compliment").val(1).trigger("change");
                    }else{
                        $("#addnew_vendor_hippa_compliment").val(0).trigger("change");
                    }
                    $("#addnew_vendor_address_1").val(response.data.address1);
                    $("#addnew_vendor_city").val(response.data.city);
                    $("#addnew_vendor_state").val(response.data.state).trigger("change");
                    $("#addnew_vendor_zipcode").val(response.data.zip_code);
                    $("#addnew_vendor_f_name").val(response.data.first_name);
                    $("#addnew_vendor_m_name").val(response.data.middle_name);
                    $("#addnew_vendor_l_name").val(response.data.last_name);
                    $("#addnew_vendor_country_code").val(response.data.country_code).trigger("change");
                    $("#addnew_vendor_mob").val(response.data.phone_number);
                    $("#addnew_vendor_email").val(response.data.email);
                    $("#default_clinic").prop("checked", response.data.default);
                    
                    // Open modal
                    $("#approveVendorModal").modal("show");
                }
            });
        });

    // $("#NewVendorForm").on("submit", function (e) {
    //     e.preventDefault();
    //     let formData = $(this).serialize();

    //     $.ajax({
    //         url: "{{ route('new.vendors.save') }}",
    //         type: "POST",
    //         data: formData,
    //         success: function (res) {
    //             if (res.status === "success") {

    //             // Reset the form
    //                 $("#NewVendorForm").trigger("reset");
    //                 $(".text-danger").remove();

    //                 //toastr.success(res.message);
    //                 $("#approveVendorModal").modal("hide");

    //                 // Show the success message in the approve-reject-message div
    //             $('#approve-reject-message').html(`
    //                 <div class="alert alert-success alert-dismissible fade show" role="alert">
    //                     ${res.message}
    //                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    //                         <span aria-hidden="true">&times;</span>
    //                     </button>
    //                 </div>
    //             `);

    //             // Optionally clear the message after a few seconds
    //             setTimeout(function () {
    //                 $('#approve-reject-message').fadeOut('slow', function() {
    //                     $(this).html('').show(); // Clear and reset visibility
    //                 });
    //             }, 5000); // 5 seconds


    //                 $('#pendingvendorlist').DataTable().ajax.reload();
    //                 renderVendorsTable();
    //             }
    //         },
    //         error: function (xhr) {
    //             if (xhr.status === 422) {
    //                 let errors = xhr.responseJSON.errors;
    //                 $(".text-danger").remove(); // clear old errors

    //                 $.each(errors, function (key, messages) {
    //                     let input = $("#" + key);
    //                     if (input.length) {
    //                         input.after('<span class="text-danger">' + messages[0] + '</span>');
    //                     }
    //                 });
    //             } else {
    //                 toastr.error("Something went wrong!");
    //             }
    //         }
    //     });
    // });

        $("#NewVendorForm").on("submit", function (e) {
            e.preventDefault();
            let formData = $(this).serialize();

            $.ajax({
                url: "{{ route('new.vendors.save') }}",
                type: "POST",
                data: formData,

                beforeSend: function () {
                    $("#loader").show(); // show loader
                },

                success: function (res) {
                    if (res.status === "success") {

                        $("#NewVendorForm").trigger("reset");
                        $(".text-danger").remove();

                        $("#approveVendorModal").modal("hide");

                        $('#approve-reject-message').html(`
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                ${res.message}
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        `);

                        setTimeout(function () {
                            $('#approve-reject-message').fadeOut('slow', function() {
                                $(this).html('').show();
                            });
                        }, 5000);

                        $('#pendingvendorlist').DataTable().ajax.reload();
                        renderVendorsTable();
                    }
                },

                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $(".text-danger").remove();

                        $.each(errors, function (key, messages) {
                            let input = $("#" + key);
                            if (input.length) {
                                input.after('<span class="text-danger">' + messages[0] + '</span>');
                            }
                        });
                    } else {
                        toastr.error("Something went wrong!");
                    }
                },

                complete: function () {
                    $("#loader").hide(); // hide loader
                }
            });
        });

// $("#NewVendorForm").on("submit", function (e) {
//     e.preventDefault();
//     let formData = $(this).serialize();

//     $.ajax({
//         url: "{{ route('new.vendors.save') }}",
//         type: "POST",
//         data: formData,

//         success: function (res) {
//             if (res.status === "success") {

//                 $("#NewVendorForm").trigger("reset");
//                 $(".text-danger").remove();
//                 $("#approveVendorModal").modal("hide");

//                 $('#approve-reject-message').html(`
//                     <div class="alert alert-success alert-dismissible fade show" role="alert">
//                         ${res.message}
//                         <button type="button" class="close" data-dismiss="alert" aria-label="Close">
//                             <span aria-hidden="true">&times;</span>
//                         </button>
//                     </div>
//                 `);

//                 setTimeout(function () {
//                     $('#approve-reject-message').fadeOut('slow', function() {
//                         $(this).html('').show();
//                     });
//                 }, 5000);

//                 $('#pendingvendorlist').DataTable().ajax.reload();
//             }
//         },

//         error: function (xhr) {

//             // ---------------------------------------------
//             // 1️⃣  THIS IS YOUR SPECIAL DEFAULT VENDOR ERROR
//             // ---------------------------------------------
//             if (xhr.status === 422 && xhr.responseJSON.status === "error") {
//                 $("#defaultVendorMessage").html(xhr.responseJSON.message);
//                 $("#defaultVendorConfirmModal").modal("show");
//                 return;
//             }

//             // ---------------------------------------------
//             // 2️⃣  NORMAL LARAVEL VALIDATION ERRORS
//             // ---------------------------------------------
//             if (xhr.status === 422 && xhr.responseJSON.errors) {
//                 let errors = xhr.responseJSON.errors;
//                 $(".text-danger").remove();

//                 $.each(errors, function (key, messages) {
//                     let input = $("#" + key);
//                     if (input.length) {
//                         input.after('<span class="text-danger">' + messages[0] + '</span>');
//                     }
//                 });

//                 return;
//             }

//             // ---------------------------------------------
//             // 3️⃣  OTHER ERRORS
//             // ---------------------------------------------
//             Swal.fire("Error", "Something went wrong", "error");
//         }
//     });
// });

let forceDefault = 0;

$("#NewVendorForm").on("submit", function (e) {
    e.preventDefault();

    let formData = $(this).serialize();
    formData += "&force_default=" + forceDefault;

    $.ajax({
        url: "{{ route('new.vendors.save') }}",
        type: "POST",
        data: formData,

        success: function (res) {
            if (res.status === "success") {

                forceDefault = 0; // reset override state
                $("#NewVendorForm").trigger("reset");
                $(".text-danger").remove();
                $("#approveVendorModal").modal("hide");

                $('#approve-reject-message').html(`
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        ${res.message}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                `);

                setTimeout(function () {
                    $('#approve-reject-message').fadeOut('slow', function() {
                        $(this).html('').show();
                    });
                }, 5000);

                $('#pendingvendorlist').DataTable().ajax.reload();
            }
        },

        error: function (xhr) {

            // --- 1️⃣ Default conflict (show modal) ---
            if (xhr.status === 422 && xhr.responseJSON.code === "default_conflict") {

                $("#defaultVendorMessage").html(xhr.responseJSON.message);
                $("#defaultVendorConfirmModal").modal("show");
                return;
            }

            // --- 2️⃣ Laravel validation errors ---
            if (xhr.status === 422 && xhr.responseJSON.errors) {
                let errors = xhr.responseJSON.errors;
                $(".text-danger").remove();

                $.each(errors, function (key, messages) {
                    let input = $("#" + key);
                    if (input.length) {
                        input.after('<span class="text-danger">' + messages[0] + '</span>');
                    }
                });
                return;
            }

            // --- 3️⃣ Other errors ---
            Swal.fire("Error", "Something went wrong", "error");
        }
    });
});


// ✔ Continue → override old default
$("#confirmDefaultVendor").on("click", function () {
    forceDefault = 1;
    $("#defaultVendorConfirmModal").modal("hide");
    $("#NewVendorForm").submit();
});

// ✔ Cancel → save WITHOUT default
$("#cancelDefaultVendor").on("click", function () {
    forceDefault = 0;
    $("#default_clinic").prop("checked", false); // disable requesting default
    $("#defaultVendorConfirmModal").modal("hide");
    $("#NewVendorForm").submit();
});



// Clean up modal when it is closed
$('#approveVendorModal').on('hidden.bs.modal', function () {
    // Reset the form
    $('#NewVendorForm').trigger("reset");

    // Remove old validation error messages
    $('.text-danger').remove();

    // Optionally clear all hidden fields
    $('#NewVendorForm input[type="hidden"]').val('');

    // If you are using any special input plugins (e.g., select2), reset them too here if needed
});


$(document).on('click', '.rejectVendor', function() {
    $('#rejectVendorId').val($(this).data('id'));
    $('#rejectModal').modal('show');
});
$(document).ready(function () {

    // Open Reject Modal
    $(document).on('click', '.rejectVendor', function () {
        $('#rejectVendorId').val($(this).data('id'));
        $('#admin_notes').val('');
        $('#rejectModal').modal('show');
    });

    // Reject Form Submit
    $('#rejectForm').on('submit', function (e) {
        e.preventDefault();

        const input = $('#admin_notes');
        const reason = input.val().trim();

        // Clear previous errors
        input.removeClass('is-invalid');
        $('.admin_notes_error').text('');

        if (reason === '') {
            input.addClass('is-invalid');
            $('.admin_notes_error').text('Please enter a reason before denial.');
            return;
        }

        let vendorId = $('#rejectVendorId').val();

        $.post("{{ route('vendors.reject', '') }}/" + vendorId,
            $(this).serialize(),
            function (res) {
                $('#rejectModal').modal('hide');
                $('#pendingvendorlist').DataTable().ajax.reload();
                alert(res.message);
            }
        );
    });

    // Reset form when modal closes
    $('#rejectModal').on('hidden.bs.modal', function () {
        $('#rejectForm').trigger("reset");
        $('#admin_notes').removeClass('is-invalid');
        $('.admin_notes_error').text('');
    });

});

// Continue button clicked
$("#confirmDefaultVendor").on("click", function () {

    // Example action:
    // maybe allow overriding default vendor?

    console.log("Continue clicked");

    $("#defaultVendorConfirmModal").modal("hide");

    // 👉 You can add your logic here later
});

// Cancel button is automatic (Bootstrap dismiss)


// =============================================================DeafaultVEndor==========================================
// 🔹 When "Vendor Type" changes → update Vendor Name dropdown
$("#default_type").change(function () {
    var vendorType = $("#default_type").val();

    if (!vendorType) {
        $('#default_vendor_id').html('<option value="">Select Vendor</option>');
        return;
    }

    $.ajax({
        url: '/org/vendor-name/' + vendorType + '/vendorsearch',
        type: 'GET',
        success: function (response) {
            // response should be <option> list (from Laravel)
            $('#default_vendor_id').html(response);
        },
        error: function (xhr) {
            console.error("Error fetching vendor names:", xhr);
            $('#default_vendor_id').html('<option value="">Error loading vendors</option>');
        }
    });
});

$("#save_default_vendor").click(function (e) {
    e.preventDefault(); // prevent form submit refresh

    var $alertBox = $("#defaultvendor_success");
    $alertBox.hide().html('');

    $.ajax({
        url: "/org/save-update-vendor-default", // 🔹 adjust to your actual route
        method: "POST",
        data: $("#vendorDefaultForm").serialize(),
        success: function (response) {
            // ✅ SUCCESS / DUPLICATE HANDLING BASED ON BACKEND
            if (response.success) {
                // Success alert
                renderDefaultVendorsTable();
                var txt = `
                    <div class="alert alert-success alert-block" style="margin-left:1.1em;margin-right:1.1em;">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>${response.message}</strong>
                    </div>`;
                $alertBox.show().html(txt);
                $('#vendorDefaultForm').trigger("reset");
            } else {
                // Validation or duplicate error (success=false)
                var txt = `
                    <div class="alert alert-danger alert-block" style="margin-left:1.1em;margin-right:1.1em;">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>${response.message}</strong>
                    </div>`;
                $alertBox.show().html(txt);
            }

            // Scroll to alert
            $('html, body').animate({ scrollTop: $(".main-content").offset().top }, 500);
            setTimeout(() => $alertBox.fadeOut(), 5000);
        },

        // ❌ AJAX ERROR (like 409 Conflict or 500 Server Error)
        error: function (xhr) {
            const msg = xhr.responseJSON?.message || "Unexpected server error.";
            var txt = `
                <div class="alert alert-danger alert-block" style="margin-left:1.1em;margin-right:1.1em;">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>${msg}</strong>
                </div>`;
            $alertBox.show().html(txt);
            $('html, body').animate({ scrollTop: $(".main-content").offset().top }, 500);
            setTimeout(() => $alertBox.fadeOut(), 5000);
        }
    });
});


$('body').on('click', '.editVendorDefault', function() {
    var id = $(this).data('id');
    $("input, select").removeClass("is-invalid");
    $('.invalid-feedback').html('');

    $.get("/org/edit-vendor-default/" + id + "/defaultVendorpopulate", function(response) {
        $('#hidden_edit_vendor_id').val(id);
        $('#default_type').val(response.data.vendor_type).trigger('change');

        // ⏳ Wait for vendors to load before selecting vendor_id
        setTimeout(() => {
            $('#default_vendor_id').val(response.data.vendor_id).trigger('change');
        }, 500);

        $('#default_practice_id').val(response.data.practice_id).trigger('change');
        $('#default_clinic').prop('checked', response.data.default == true);
    });
});

$('body').on('click', '.changeVendorDefaultStatus', function() {
    var id = $(this).data('id');
    var title = $(this).attr('data-original-title');
    if (confirm("Are you sure you want to " + title + " this default vendor.")) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: 'post',
            url: '/org/changeDefaultVendorstatus/' + id,
            // data: {"_token": "{{ csrf_token() }}","id": id},
            data: {
                "id": id
            },
            success: function(response) {
                renderDefaultVendorsTable();
                $("#defaultvendor_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Default Vendor ' + response + ' Successfully!</strong></div>';
                $("#defaultvendor_success").html(txt);
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function () {
                    $("#defaultvendor_success").fadeOut('slow', function () {
                        $(this).empty(); // Clean up the alert
                    });
                }, 5000);
            }
        });
    } else {
        return false;
    }
});

// Cancel button handler
$(document).on('click', '#cancel_default_vendor', function () {
    // Reset the form
    $('#vendorDefaultForm').trigger("reset");
    // Clear any hidden field (edit ID)
    $('#hidden_edit_vendor_id').val('');
    // Optionally reset selects (if they use Select2 or similar)
    $('#default_type').val(null).trigger('change');
    $('#default_vendor_id').val(null).trigger('change');
    $('#default_practice_id').val(null).trigger('change');
    // Clear alert messages
    $('#defaultvendor_success').hide().html('');
    // Optionally reload the table (if desired)
    // renderDefaultVendorsTable();
});



</script>

@endsection