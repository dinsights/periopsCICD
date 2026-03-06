@extends('Theme::layouts_2.to-do-master')
@section('main-content')
<div class="row mb-4" id="call-sub-steps">
    <div class="col-md-12">
        <div class="card12"> 
            <div class="row ">
                <div class="col-md-12 ">
                    <div class="card text-left">
                        <div class="card-body" >
                            <!-- <h4 class="card-title mb-3">Physician</h4> -->
                            <ul class="nav nav-tabs" id="myIconTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="provider-icon-tab" data-toggle="tab" href="#provider" role="tab" aria-controls="provider" aria-selected="true">
                                        <i class="nav-icon color-icon i-Doctor mr-1"></i>Physicians</a> 
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="provider-speciality-icon-tab" data-toggle="tab" href="#provider-speciality" role="tab" aria-controls="provider-speciality" aria-selected="false">
                                        <i class="nav-icon color-icon i-Blinklist mr-1"></i>Specialities</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myIconTabContent">
                                <div class="tab-pane show active" id="provider" role="tabpanel" aria-labelledby="provider-icon-tab">
                                    @include('Providers::provider-list')
                                </div>
                                
                                <div class="tab-pane " id="provider-speciality" role="tabpanel" aria-labelledby="provider-speciality-icon-tab">
                                    @include('Providers::provider-speciality-list')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="app"></div>


 <!-- Vendors Modal start -->
<div class="modal fade" id="vendor_physician_modal" aria-hidden="true" style="display:none">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading1">Vendors</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                    <!-- <form action="{{ route('getvendorsphysiciandata') }}" method="GET" name="vendorPhysicianForm" id="vendorPhysicianForm">
                    {{ csrf_field() }} -->
                     <form name="vendorPhysicianForm" id="vendorPhysicianForm">

                    <div id="vendor-error-msg"></div>

                    <input type="hidden" name="hidden_edit_vendor_id" id="hidden_edit_vendor_id"> 
                    <input type="hidden" name="physician_id" id="physician_id">

                    <div class="row">
                        <div class="form-group" style="margin-left: 15px;">
                            <div class="col-md-12 form-group mb-3">
                                <b>Physician Name:</b> <span id="vendor_physician_name"></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-5 form-group mb-3 pl-3" style="margin-left: 9px;">            
                                <label for="vendor_name">Vendor Name <span class='error'>*</span></label>
                                @selectsurgery("vendor_id[]", ["id" => "vendor_name", "placeholder" => "Select Vendor"])
                            </div>
                        </div>

                        <div class="col-md-12 form-group mb-3" id="append_vendors"></div>

                        <i class="plus-icons i-Add" id="plus_icon_vendor_btn" onclick="additionalVendor(this)" title="Add Vendor"  style="cursor:pointer;"></i>
                    </div>

                    <!-- Hidden container holding the selectsurgery dropdown rendered by Blade -->
                    <div id="vendor-select-template" style="display: none;">
                        @selectsurgery("vendor_id[]", ["class" => "vendor-select", "placeholder" => "Select Vendor"])
                    </div>


                    <div class="card-footer"> 
                        <div class="mc-footer">
                            <div class="row">
                                <div class="col-lg-12 text-right">
                                    <button type="submit" class="btn btn-primary m-1">Save</button>
                                    <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive" style="margin:10px;">
                                <table id="vendors-list" class="display table table-striped table-bordered" style="width:95%">
                                    <thead>
                                        <tr>
                                            <th>Sr No.</th>
                                            <th>Vendor Name</th>
                                            <th>Vendor Type</th>
                                            <th>Default Vendor</th>
                                            <th>Status</th>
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

  <!-- Vendors Modal end -->

@endsection
@section('page-js')
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script type="text/javascript"> 




let vendorCount = 0;

function additionalVendor(triggerElement) {
    vendorCount++;

    // Clone the select from the original field
    let $selectOriginal = $('#vendor_name');
    let $selectClone = $selectOriginal.clone();

    $selectClone
        .attr('id', 'vendor_name_' + vendorCount)  // unique ID
       // .attr('name', 'vendor_id[]') // ✅ This line ensures form submission
        .val('')                                   // clear selected value
        .removeClass('select2-hidden-accessible')  // remove previous select2
        .next('.select2-container').remove();      // remove previous select2 container

         $selectClone.val(''); // clear selected value new added in code 

    let $wrapper = $(`
        <div class="row btn_remove mb-2 align-items-center" id="vendor_wrapper_${vendorCount}">
            <div class="col-md-5 form-group mb-3 pl-3">
                <label>Vendor Name <span class='error'>*</span></label>
            </div>
            <div class="col-md-1 d-flex align-items-center">
                <i class="remove-icons i-Remove" title="Remove Vendor" style="cursor:pointer;"></i>
            </div>
        </div>
    `);

    // Add the cloned select inside the label div
    $wrapper.find('.col-md-5').append($selectClone);

    // Add remove event only for this wrapper
    $wrapper.find('i.remove-icons').on('click', function () {
        $(this).closest('.btn_remove').remove();  // only this one gets removed
    });

    // Append the wrapper to the target container
    $(triggerElement).closest('form').find('#append_vendors').append($wrapper);

     // ✅ Re-initialize select2
   // $selectClone.select2();

}

// Then below your function, add the event listener for dropdown change
$(document).on('change', 'select[name="vendor_id[]"]', function() {
    let selectedVendorIds = [];
    $('select[name="vendor_id[]"]').each(function() {
        let val = $(this).val();
        if (val) {
            selectedVendorIds.push(val);
        }
    });
    console.log('Selected vendor IDs:', selectedVendorIds);
});


// $('#vendorPhysicianForm').on('submit', function (e) {
//     e.preventDefault();

//     let physicianId = $('#physician_id').val();
//     let vendorRowId = $('#vendor_name').val();
//     console.log('vendorRowId:', vendorRowId);
//     let vendorIds = [];
//     let hasError = false;

//     $('#vendor-error-msg').html('');

//     const visibleVendorSelects = $('select[name="vendor_id[]"]:visible');

//     visibleVendorSelects.each(function () {
//         let val = $(this).val();
//         if (!val || val.trim() === "") {
//             $(this).addClass('is-invalid');
//             hasError = true;
//         } else {
//             $(this).removeClass('is-invalid');
//             vendorIds.push(val);
//         }
//     });

//     if (hasError || vendorIds.length === 0) {
//         $('#vendor-error-msg').html('<div class="alert alert-danger">Please select all vendor dropdowns.</div>');
//         return;
//     }

//     let url = vendorRowId
//         ? "{{ route('update.physician.vendor') }}"
//         : "{{ route('save.physician.vendors') }}";

//     let dataToSend = {
//         _token: "{{ csrf_token() }}",
//         physician_id: physicianId,
//         vendor_ids: vendorIds
//     };

//     if (vendorRowId) {
//         dataToSend.id = vendorRowId;
//     }

//     $.ajax({
//         url: url,
//         method: "POST",
//         data: dataToSend,
//         success: function (response) {
//             if (response.success) {
//                 $('#vendor-error-msg').html('<div class="alert alert-success">' + response.message + '</div>');

//                 // Clear and reset form
//                 $('select[name="vendor_id[]"]:visible').val('').trigger('change');
//                 $('#vendor_name').val('');
//                 $('.btn-primary[type="submit"]').text('Save'); // Reset button to Save

//                 // Optionally reload the DataTable
//                 $('#vendors-list').DataTable().ajax.reload();

//                 // Close modal
//                 setTimeout(function () {
//                     $('#vendor_physician_modal').modal('hide');
//                 }, 1000);
//             } else {
//                 $('#vendor-error-msg').html('<div class="alert alert-danger">' + response.message + '</div>');
//             }
//         },
//         error: function (xhr) {
//             let msg = 'An error occurred.';
//             if (xhr.responseJSON && xhr.responseJSON.message) {
//                 msg = xhr.responseJSON.message;
//             }
//             $('#vendor-error-msg').html('<div class="alert alert-danger">' + msg + '</div>');
//         }
//     });
// });

$(document).on('click', '.editVendor', function() {
    // Get the vendor ID from data-id
    let rowId = $(this).data('id');

    console.log('Editing row:', rowId);

    let vendorId = $(this).data('vendor_id');

    console.log('Vendor ID:', vendorId);


    // Clear error messages and reset the form
    $('#vendor-error-msg').html('');
    $('#vendorPhysicianForm')?.trigger('reset');

     // Set the hidden input to the original record id
    $('#hidden_edit_vendor_id').val(rowId);
    console.log('hidden_edit_vendor_id set to:', $('#hidden_edit_vendor_id').val());

    // Set the vendor dropdown to the clicked vendor
    $('#vendor_name').val(vendorId).trigger('change');

    // Change submit button text to "Update"
    $('.btn-primary[type="submit"]').text('Update');

    $('#plus_icon_vendor_btn').hide();
});

// Bind once on page load
$(document).ready(function() {
  $('#vendor_name').on('change', function() {
    let newVendorId = $(this).val();
    console.log('User changed vendor to:', newVendorId);
  });
});


$('#vendorPhysicianForm').on('submit', function (e) {
    e.preventDefault();

    let physicianId = $('#physician_id').val();

    // Get original record id from hidden input
    let vendorRowId = $('#hidden_edit_vendor_id').val();
    console.log('SeDVDDV:', vendorRowId);

      let isEdit = vendorRowId !== "";

    let vendorIds = [];
    let hasError = false;

    $('#vendor-error-msg').html('');

    const visibleVendorSelects = $('select[name="vendor_id[]"]:visible');

    visibleVendorSelects.each(function () {
        let val = $(this).val();
        if (!val || val.trim() === "") {
            $(this).addClass('is-invalid');
            hasError = true;
        } else {
            $(this).removeClass('is-invalid');
            vendorIds.push(val);
        }
    });

    if (hasError || vendorIds.length === 0) {
        $('#vendor-error-msg').html('<div class="alert alert-danger">Please select all vendor dropdowns.</div>');
        return;
    }

     // Check for duplicates
    let duplicates = vendorIds.filter((item, index) => vendorIds.indexOf(item) !== index);
    if (duplicates.length > 0) {
        $('#vendor-error-msg').html('<div class="alert alert-danger">Duplicate vendors selected. Please choose different vendors.</div>');
        return;
    }

    // ✅ 3. Check against existing saved vendors in the table
    let existingVendorIds = [];

    $('#vendors-list tbody tr').each(function () {
        let rowVendorId = $(this).find('.editVendor').data('vendor_id');
        let rowId = $(this).find('.editVendor').data('id');

        // In edit mode, skip the row being edited
        if (isEdit && rowId == vendorRowId) {
            return;
        }

        if (rowVendorId) {
            existingVendorIds.push(rowVendorId.toString());
        }
    });

    // Check if any selected vendor is already in the table
    let alreadyAssigned = vendorIds.filter(id => existingVendorIds.includes(id));
    if (alreadyAssigned.length > 0) {
        $('#vendor-error-msg').html('<div class="alert alert-danger">One or more vendors are already assigned. Please select different vendors.</div>');
        return;
    }


    // let url = vendorRowId
    //     ? "{{ route('update.physician.vendor') }}"
    //     : "{{ route('save.physician.vendors') }}";


  

let url = isEdit && vendorIds.length === 1
    ? "{{ route('update.physician.vendor') }}"
    : "{{ route('save.physician.vendors') }}";


    let dataToSend = {
        _token: "{{ csrf_token() }}",
        physician_id: physicianId,
        vendor_ids: vendorIds
    };

    // if (vendorRowId) {
    //     dataToSend.id = vendorRowId;  // send original record id for update
    // }

    if (isEdit && vendorIds.length === 1) {
    dataToSend.id = vendorRowId;
}



    $.ajax({
        url: url,
        method: "POST",
        data: dataToSend,
        success: function (response) {
            if (response.success) {
                $('#vendor-error-msg').html('<div class="alert alert-success">' + response.message + '</div>');

                $('select[name="vendor_id[]"]:visible').val('').trigger('change');
                $('#vendor_name').val('');
                $('#hidden_edit_vendor_id').val('');  // clear hidden input after update
                $('.btn-primary[type="submit"]').text('Save');

                $('#vendors-list').DataTable().ajax.reload();

                setTimeout(function () {
                    $('#vendor_physician_modal').modal('hide');
                }, 1000);
            } else {
                $('#vendor-error-msg').html('<div class="alert alert-danger">' + response.message + '</div>');
            }
        },
        error: function (xhr) {
            let msg = 'An error occurred.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            $('#vendor-error-msg').html('<div class="alert alert-danger">' + msg + '</div>');
        }
    });
});









function loadVendorListTable(physicianId) {
    if ($.fn.DataTable.isDataTable('#vendors-list')) {
        $('#vendors-list').DataTable().destroy();
    }

    $('#vendors-list').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('get.physician.vendors.table') }}", // Define this route in web.php
            data: { physician_id: physicianId }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'vendor_name', name: 'vendor_name' },
            { data: 'vendor_type', name: 'vendor_type' },
            { data: 'default_text', name: 'default_text' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });
}







    var renderProvidersTable =  function() {
        var columns=[
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'name', name: 'name'},
            {data: 'practices', name: 'practices'},
            {data: 'speciality', name: 'speciality'},
            {data: 'number', name: 'number'},
            {data: 'email', name: 'email'},
            {data: 'created_at',type: 'date-dd-mm-yyyy h:i:s', name: 'created_at',"render":function (value) {
                if (value === null) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {data: 'created_by_name', name: 'created_by_name'},
            {data: 'updated_at',type: 'date-dd-mm-yyyy h:i:s', name: 'updated_at',"render":function (value) {
                   if (value === null) return "";
                        return util.viewsDateFormatWithTime(value);
                    }
                },
                {
    data: 'name',
    name: 'vendor_response',
    orderable: false,
    searchable: false,
    render: function(data, type, row) {
        return `
            <button 
                class="btn btn-primary btn-sm open-physician-vendor-response-modal"
                data-physician-id="${row.physician_id}"
            >
                Vendor Order
            </button>
        `;
    }
},

            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];
        var table = util.renderDataTable('providerList', "{{ route('org_providers_list') }}", columns, "{{ asset('') }}");   
    };

  var renderVendorOrderHistoryTable = function(physicianId) {
    var url = "{{ route('org_order_details', ['physicianId' => '__ID__']) }}".replace('__ID__', physicianId);

    var columns = [
        {
            data: null,
            name: 'DT_RowIndex',
            render: function(data, type, row, meta) {
                return meta.row + 1; // Serial number
            },
            orderable: false,
            searchable: false
        },
        {data: 'patient_name', name: 'patient_name'},
        {data: 'vendor_name', name: 'vendor_name'},
        {data: 'vendor_services', name: 'vendor_services'},
        {data: 'order_id', name: 'order_id'},
        {data: 'order_status', name: 'order_status'}
    ];

    // Reuse your util method, just like renderSpecialityTable
    var table = util.renderDataTable('vendor-order-table', url, columns, "{{ asset('') }}");
};



$(document).on('click', '.open-physician-vendor-response-modal', function() {
    var physicianId = $(this).data('physician-id');


    // var baseUrl = "{{ route('org_order_details', ['physicianId' => 'PHYSICIANID_PLACEHOLDER']) }}";
    // var url = baseUrl.replace('PHYSICIANID_PLACEHOLDER', physicianId);

     renderVendorOrderHistoryTable(physicianId);


    $('#VendorOrderHistoryListModal').modal('show');
});

    



    var renderSpecialityTable =  function() {
        var columns=[
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'speciality', name: 'speciality'}, 
            {data: 'created_at', name: 'created_at'}, 
            {data: 'users.f_name', name: 'users.f_name',render: function(data, type, full, meta){
                        if(data!='' && data!='NULL' && data!=undefined){
                            return data + ' ' + full.users.l_name;
                        }else{ return '';} 
                        }
                    },
            {data: 'updated_at', name: 'updated_at'},      
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];
        var table = util.renderDataTable('SpecialityList', "{{ route('org_providers_speciality_list') }}", columns, "{{ asset('') }}");   
    };

    function refreshProviderDropdown(dropdownIds) {  console.log(dropdownIds); 
        $.ajax({
            url: '/org/get-specialities', // Replace with your actual route
            type: 'GET',
            success: function (data) { 
              var $dropdown = $('#' + dropdownIds);
                $dropdown.empty(); // Clear existing options
                $dropdown.append('<option value="">Select  Speciality</option>'); // Default option

                $.each(data, function (index, soeciality) {
                    console.log(soeciality); // Debugging each object
                    $dropdown.append('<option value="' + soeciality.id + '">' + soeciality.speciality + '</option>');
                });
            },
            error: function () {
                console.error("Error fetching updated Speciality.");
            }
        });
    }

    $(document).ready(function() {
        $('#country_code option:contains(United States (US) +1)').attr('selected', 'selected');
        renderProvidersTable();
        $("#addProvider").click(function() { 
            $("#AddProviderForm")[0].reset(),
            $(".invalid-feedback").text(""),
            $(".form-control").removeClass("is-invalid"),
            refreshProviderDropdown('speciality_add');
            $("#add_provider_modal").modal("show");
            
        });
        
            $('body').on('click', '.editProvider', function (){
            var id = $(this).data('id');
                $("input").removeClass("is-invalid");
                $("select").removeClass("is-invalid");
                $('.invalid-feedback').html('');
                refreshProviderDropdown('speciality_id');
                $('#edit_provider_modal').modal('show');
            $.get("/org/ajax/provider_populate" +'/' + id +'/providerpopulate', function (data) {
                    // alert(data.EditProviderForm[0].speciality_id);
                    $('#id').val(id);
                    $("#phy_id").val(data.EditProviderForm[0].uid);
                    $('#uid').val(data.EditProviderForm[0].uid);
                    $('#practice_id').val(data.EditProviderForm[0].practice_id).trigger('change');
                    $('#speciality_id').val(data.EditProviderForm[0].speciality_id).trigger('change');
                    $('#f_name').val(data.EditProviderForm[0].f_name);
                    $('#l_name').val(data.EditProviderForm[0].l_name);
                    $('#m_name').val(data.EditProviderForm[0].m_name);
                    $('#dob').val(data.EditProviderForm[0].dob);
                    $('#gender').val(data.EditProviderForm[0].gender); 
                    $('#licenese_number').val(data.EditProviderForm[0].licenese_number);
                    $('#qualification').val(data.EditProviderForm[0].qualification);
                    $('#email').val(data.EditProviderForm[0].email);
                    $('#city').val(data.EditProviderForm[0].city);
                    $('#country_code').val(data.EditProviderForm[0].country_code);
                    $('#phone').val(data.EditProviderForm[0].number);
                    $('#address').val(data.EditProviderForm[0].address);

                    var selectedsurgery = data.existingSurgeryIds;
                    $("#surgery_id").select2();
                    $("#surgery_id").val(selectedsurgery).trigger('change');
                });
            });


        $('body').on('click', '.vendorProvider', function () {
    var id = $(this).data('id');

     console.log('Vendor button clicked');

    $("input").removeClass("is-invalid");
    $("select").removeClass("is-invalid");
    $('.invalid-feedback').html('');

     // Reset the form to clear all inputs and selects
    $('#vendorPhysicianForm')[0].reset();

    // Clear the error/success message container
    $('#vendor-error-msg').html('');

     // Remove dynamically added vendor selects
    $('#append_vendors').html('');

    // Clear and reset the original vendor select
    $('#vendor_name').empty().append('<option value="">Select Vendor</option>');

     // Reset submit button text to Save
    $('.btn-primary[type="submit"]').text('Save');
    $('#plus_icon_vendor_btn').show();

    $('#hidden_edit_vendor_id').val('');
    $('#vendor_physician_modal').modal('show');

    // Clear previous options in dropdown
    $('#vendor_name').empty().append('<option value="">Select Vendor</option>');


    // Fetch Physician Data (like editProvider)
    $.get("/org/ajax/provider_populate/" + id + "/providerpopulate", function (data) {
        if (data.EditProviderForm && data.EditProviderForm[0]) {
            $('#physician_id').val(data.EditProviderForm[0].uid); // hidden input
            $('#vendor_physician_name').text(data.EditProviderForm[0].f_name + ' ' + data.EditProviderForm[0].l_name);

             // ✅ After setting physician ID, load their assigned vendors
             loadVendorListTable(data.EditProviderForm[0].uid);
        }
    });

    let vendorOptionsHTML = '<option value="">Select Vendor</option>';  

    // Fetch Vendors
    $.ajax({
        url: "{{ route('getvendorsphysiciandata') }}",
        method: "GET",
        success: function (response) {
            if (response.vendors) {
                 response.vendors.sort((a, b) => a.vendor_name.localeCompare(b.vendor_name));

                $.each(response.vendors, function (index, vendor) {
                    //$('#vendor_name').append('<option value="' + vendor.id + '">' + vendor.vendor_name + '</option>');
                     vendorOptionsHTML += '<option value="' + vendor.id + '">' + vendor.vendor_name + '</option>';
                });

                // Populate the initial select dropdown
            $('#vendor_name').html(vendorOptionsHTML);

            }
        },
        error: function () {
            console.error("Error fetching vendors.");
        }
    });


});
//   Vendors Script end 

$('body').on('click', '.updateVendorStatus', function () {
    var rowId = $(this).data('id');  // This is your pivot table row id
    console.log('Pivot row id:', rowId);
    var title = $(this).attr('title');
    console.log('Clicked title:', title);

    if (confirm("Are you sure you want to " + title + " this vendor?")) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'POST',
            url: '/org/changeVendorStatus/' + rowId,
            success: function (response) {
                $('#vendors-list').DataTable().ajax.reload(null, false); // reload without resetting pagination

               // $("#provider_success").show();
                var txt = '<div class="alert alert-success alert-block" style="margin: 1em;"><button type="button" class="close" data-dismiss="alert">×</button><strong>Vendor ' + response.message + ' Successfully!</strong></div>';
                $('#vendor-error-msg').html(txt).show();
                //$("#provider_success").html(txt);

                setTimeout(function () {
                    //$("#provider_success").hide();
                      $('#vendor-error-msg').fadeOut('500', function () {
            $(this).html('');  // Clear message after fade out
            $(this).show();    // Reset display to allow future messages
        });
                }, 1000);
            },
            error: function(xhr) {
                alert("An error occurred: " + (xhr.responseJSON?.message || xhr.statusText));
            }
        });
    }
});


$(document).on('click', '.togglePassword', function () {
    let target = $($(this).data('target'));
    let inputType = target.attr('type') === 'password' ? 'text' : 'password';
    target.attr('type', inputType);

    // Toggle the icon (Eye ↔ Close)
    $(this).find('i').toggleClass('i-Eye i-Close');
});


$(document).on('click', '.toggleEditPassword', function () {
    let target = $($(this).data('target'));
    let inputType = target.attr('type') === 'password' ? 'text' : 'password';
    target.attr('type', inputType);

    // Toggle icon
    $(this).find('i').toggleClass('i-Eye i-Close');
});





            var onPhysicianSaveData = function (formObj, fields, response) {
                var form_name = 'AddProviderForm';//fields.values.form_name;
                if (response.status == 200) {
                    // $('#add_provider_modal').modal('hide');
                    // renderProvidersTable();
                    //  $("#AddProviderForm")[0].reset();
                    // var scrollPos = $(".main-content").offset().top;
                    // $(window).scrollTop(scrollPos);
                    // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                    //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                    //                 '<strong> Physician saved successfully!</strong></div>';     
                    // $("#provider_success").html(txt);
                    // $("#provider_success").show();
                    // // Hide the alert after 5 seconds
                    // setTimeout(function () {
                    //     $("#provider_success").fadeOut('slow', function() {
                    //         $(this).remove(); // Remove the alert element from the DOM
                    //     });
                    // }, 5000);

                    renderProvidersTable();
                    $("#provider_success").show();
                    var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Physician data saved Successfully!</strong></div>';
                    $("#provider_success").html(txt);
                    $('#AddProviderForm').trigger("reset");
                    $('#add_provider_modal').modal('hide');
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);
                    setTimeout(function () { $("#provider_success").hide(); }, 5000);

                }
            };

            
            form.ajaxForm("AddProviderForm", onPhysicianSaveData, function () {
                return true;
            });


            var onPhysicianUpdateData = function (formObj, fields, response) {
                var form_name = 'EditProviderForm';//fields.values.form_name;
                if (response.status == 200) {
                    // $('#edit_provider_modal').modal('hide');
                    // renderProvidersTable();
                    // var scrollPos = $(".main-content").offset().top;
                    // $(window).scrollTop(scrollPos);
                    // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                    //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                    //                 '<strong> Physician data updated successfully!</strong></div>';     
                    // $("#provider_success").html(txt);
                    // $("#provider_success").show();
                    // // Hide the alert after 5 seconds
                    // setTimeout(function () {
                    //     $("#provider_success").fadeOut('slow', function() {
                    //         $(this).remove(); // Remove the alert element from the DOM
                    //     });
                    // }, 5000);

                    renderProvidersTable();
                    $("#provider_success").show();
                    var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Physician data Updated Successfully!</strong></div>';
                    $("#provider_success").html(txt);
                    //$('#user_details').trigger("reset");
                    $('#edit_provider_modal').modal('hide');
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);
                    setTimeout(function () { $("#provider_success").hide(); }, 5000);

                }
            };

            form.ajaxForm("EditProviderForm", onPhysicianUpdateData, function () {
                return true;
            });

            var onPhysicianUpdatePassword = function (formObj, fields, response) {
                var form_name = 'change_password';//fields.values.form_name;
                if (response.status == 200) {
                    // $('#edit_provider_modal').modal('hide');
                    // renderProvidersTable();
                    // var scrollPos = $(".main-content").offset().top;
                    // $(window).scrollTop(scrollPos);
                    // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                    //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                    //                 '<strong> Physician Password updated successfully!</strong></div>';     
                    // $("#provider_success").html(txt);
                    // $("#provider_success").show();
                    // // Hide the alert after 5 seconds
                    // setTimeout(function () {
                    //     $("#provider_success").fadeOut('slow', function() {
                    //         $(this).remove(); // Remove the alert element from the DOM
                    //     });
                    // }, 5000);

                    renderProvidersTable();
                    $("#provider_success").show();
                    var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Physician Password Updated Successfully!</strong></div>';
                    $("#provider_success").html(txt);
                    //$('#user_details').trigger("reset");
                    $('#edit_provider_modal').modal('hide');
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);
                    setTimeout(function () { $("#provider_success").hide(); }, 5000);
                }
            };
            
            form.ajaxForm("change_password", onPhysicianUpdatePassword, function () {
                return true;
            });

        
        //  $('body').on('click', '.updateProviderStatus', function () {
        //     var id = $(this).data("id");
        //     var checkstr = confirm("Are you sure you want to update physician details?");
        //     if(checkstr == true){
        //         $.ajax({
        //             type: "get",
        //             url: "/org/changeProviderstatus"+'/'+ id,
        //             success: function (data){
        //             renderProvidersTable();
        //             var scrollPos = $(".main-content").offset().top;
        //             $(window).scrollTop(scrollPos);
        //             var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
        //                             '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        //                             '<strong> Physician status updated successfully!</strong></div>';     
        //             $("#provider_success").html(txt);
        //             $("#provider_success").show();
        //             // Hide the alert after 5 seconds
        //             setTimeout(function () {
        //                 $("#provider_success").fadeOut('slow', function() {
        //                     $(this).remove(); // Remove the alert element from the DOM
        //                 });
        //             }, 5000);

        //             },
        //             error: function (data) {
        //                 console.log('Error:', data);
        //             }
        //         });
        //     }else{
        //         return false;
        //     }
        // });

        $('body').on('click', '.updateProviderStatus', function () {
            var id = $(this).data('id');
            var title =$(this).attr('data-original-title');
            
            if (confirm("Are you sure you want to "+ title +" this physician details")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeProviderstatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: { "id": id },
                    success: function (response) {
                        renderProvidersTable();
                        $("#provider_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Physician '+ response +' Successfully!</strong></div>';
                        $("#provider_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function () {
                            $("#provider_success").hide();
                        }, 5000);
                    }
                });
            } else { return false; }
        });

        //==============================================================Speciality JS========================================================
        renderSpecialityTable();
         $("#addspeciality").click(function() {
            $("#AddProviderSpecialityForm")[0].reset(),
            $(".invalid-feedback").text(""),
            $(".form-control").removeClass("is-invalid"),
            $("#add_provider_speciality_modal").modal("show")
        });

        
        var onSpecialitySaveData = function (formObj, fields, response) {
            var form_name = 'AddProviderSpecialityForm';//fields.values.form_name;
            if (response.status == 200) {
                // $('#add_provider_speciality_modal').modal('hide');
                // renderSpecialityTable();
                // $("#AddProviderSpecialityForm")[0].reset();
                // var scrollPos = $(".main-content").offset().top;
                // $(window).scrollTop(scrollPos);
                // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                //                 '<strong> Speciality saved successfully!</strong></div>';     
                // $("#provider_speciality_success").html(txt);
                // $("#provider_speciality_success").show();
                // // Hide the alert after 5 seconds
                // setTimeout(function () {
                //     $("#provider_speciality_success").fadeOut('slow', function() {
                //         $(this).remove(); // Remove the alert element from the DOM
                //     });
                // }, 5000);

                renderSpecialityTable();
                $("#provider_speciality_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Speciality Added Successfully!</strong></div>';
                $("#provider_speciality_success").html(txt);
                // $("#success").html('<strong>User Saved Successfully!</strong>');        
                $('#AddProviderSpecialityForm').trigger("reset");
                $('#add_provider_speciality_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function () { $("#provider_speciality_success").hide(); }, 5000);

            }
        };
        
        form.ajaxForm("AddProviderSpecialityForm", onSpecialitySaveData, function () {
            return true;
        });
       
        $('body').on('click', '.editSpeciality', function (){
            var id = $(this).data('id');
                $("input").removeClass("is-invalid");
                $("select").removeClass("is-invalid");
                $('.invalid-feedback').html('');
                $('#edit_provider_speciality_modal').modal('show');
                $.get("/org/ajax/provider_speciality_populate" +'/' + id +'/specialitypopulate', function (data) {
                    // alert(data.static.speciality);
                    $('#hidden_providerspeciality_id').val(id);
                    $('#speciality').val(data.static.speciality);
                });
        });

        
            var onSpecialityUpdate = function (formObj, fields, response) {
                var form_name = 'EditProviderSpecialityForm';//fields.values.form_name;
                if (response.status == 200) {
                    // $('#edit_provider_speciality_modal').modal('hide');
                    // renderSpecialityTable();
                    // var scrollPos = $(".main-content").offset().top;
                    // $(window).scrollTop(scrollPos);
                    // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                    //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                    //                 '<strong> Speciality updated successfully!</strong></div>';     
                    // $("#provider_speciality_success").html(txt);
                    // $("#provider_speciality_success").show();
                    // // Hide the alert after 5 seconds
                    // setTimeout(function () {
                    //     $("#provider_speciality_success").fadeOut('slow', function() {
                    //         $(this).remove(); // Remove the alert element from the DOM
                    //     });
                    // }, 5000);

                    renderSpecialityTable();
                    $("#provider_speciality_success").show();
                    var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Speciality data Updated Successfully!</strong></div>';
                    $("#provider_speciality_success").html(txt);
                    //$('#user_details').trigger("reset");
                    $('#edit_provider_speciality_modal').modal('hide');
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);
                    setTimeout(function () { $("#provider_speciality_success").hide(); }, 5000);

                }
            };
            
            form.ajaxForm("EditProviderSpecialityForm", onSpecialityUpdate, function () {
                return true;
            });


            
        //  $('body').on('click', '.changeSpecialitystatus', function () {
        //     var id = $(this).data("id");
        //     var checkstr = confirm("Are you sure you want to update Specialities?");
        //     if(checkstr == true){
        //         $.ajax({
        //             type: "get",
        //             url: "/org/changeSpecialitystatus"+'/'+ id,
        //             success: function (data){
        //             renderSpecialityTable();
        //             var scrollPos = $(".main-content").offset().top;
        //             $(window).scrollTop(scrollPos);
        //             var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
        //                             '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        //                             '<strong> Speciality status updated successfully!</strong></div>';     
        //             $("#provider_speciality_success").html(txt);
        //             $("#provider_speciality_success").show();
        //             // Hide the alert after 5 seconds
        //             setTimeout(function () {
        //                 $("#provider_speciality_success").fadeOut('slow', function() {
        //                     $(this).remove(); // Remove the alert element from the DOM
        //                 });
        //             }, 5000);

        //             },
        //             error: function (data) {
        //                 console.log('Error:', data);
        //             }
        //         });
        //     }else{
        //         return false;
        //     }
        // });

        $('body').on('click', '.changeSpecialitystatus', function () {
            var id = $(this).data('id');
            var title =$(this).attr('data-original-title');
            
            if (confirm("Are you sure you want to "+ title +" this Specialities")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeSpecialitystatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: { "id": id },
                    success: function (response) {
                        renderSpecialityTable();
                        $("#provider_speciality_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Speciality '+ response +' Successfully!</strong></div>';
                        $("#provider_speciality_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function () {
                            $("#provider_speciality_success").hide();
                        }, 5000);
                    }
                });
            } else { return false; }
        });

       
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            } 
        }); 
// for UI 
        // $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
        //    $($.fn.dataTable.tables(true)).DataTable()
        //       .columns.adjust();
        // });
    });
</script>
@endsection
