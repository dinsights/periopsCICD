@extends('Theme::layouts_2.to-do-master')

@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">

    <style>
        /* ✅ Custom modal width for file upload modal */
        .custom-modal-width {
            max-width: 95% !important;
            width: 95% !important;
        }

          /* Prevent last_access_time column content from wrapping */
    #uploaded-files-table td:nth-child(3) {
        white-space: nowrap;
    }
    </style>
@endsection


@section('main-content')
<div class="breadcrusmb">
<div class="row">
<div class="col-md-10"><h4 class="card-title mb-2">Vendor Patients</h4></div><div class="col-md-2"></div>
</div>
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card text-left">   
                <div class="card-body">
                    <form id="" name="" method="post" action ="">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-3 form-group mb-6">
                                <label for="patientname">Patient</label>
                                @selectassignpatient("patient_id", ["id" => "patient"]) 
                                <!-- selectpatient --> 
                            </div> 
                            
                            <div class="col-md-3 form-group mb-3"> 
                                <label for="surgerydate">Enrollment Date</label> 
                                @date("enrollment_date", ["id" => "filterenrollment_date","placeholder" => "Enter Date"])              
                            </div>

                            <div class="col-md-3 form-group mb-3"> 
                                <label for="surgerydate">Surgery Date</label> 
                                @date("surgery_date", ["id" => "filtersurgery_date","placeholder" => "Enter Date"])              
                            </div>
                            <div class="col-md-3 form-group mb-3">
                                <label for="status">Status</label> 
                                <select id="status" name="status" class="custom-select show-tick" >
                                    <option value="" selected>All</option> 
                                    <option value="completed">Completed</option> 
                                    <option value="pending">Pending</option>  
                                    <option value="not sent">Not Sent</option>      
                                </select>                           
                            </div>
                            <div class="col-md-3 form-group mb-3"> 
                                <button type="button" class="btn btn-primary mt-4" id="filters">Search</button>
                                <button type="button" class="btn btn-primary mt-4" id="reset">Reset</button>
                                <button type="button" class="btn btn-info mt-4" id="addNewVendor">Add vendor</button>
                            </div>
                        </div>
                    </form> 
                </div>
            </div>
        </div>
    </div>
</div>
<div class="separator-breadcrumb border-top"></div>
<!-- include('Rpm::patient.filter-practice-patient') -->
<div class="row mb-4">
    <div class="col-md-12 mb-4">
        <div class="card text-left">
            <div class="card-body">
            <!-- ✅ Place messages here so they're visible -->
            <div id="success-msg" class="alert alert-success" style="display:none;"></div>
            <div id="error-msg" class="alert alert-danger" style="display:none;"></div>
            <div id="newVendor_success" class="alert alert-success" style="display:none;"></div>
            <div id="newVendor_error" class="alert alert-danger" style="display:none;"></div>
            <!--  <a class="btn btn-success btn-sm " href="javascript:void(0)" id="addUser"> Add Role</a>    -->            
            @include('Theme::layouts.flash-message')
            <div id ="response-msg"></div>
            <div class="table-responsive">
            <table id="patient-vendor-list" class="display table table-striped table-bordered nowrap" style="width: 100%;font-size: small;">
            <thead>
            <tr>
            <th>Sr No.</th>
            <th>Patient</th>
            <th>DOB</th>
            <th>Enrollment Date</th> 
            <th>Email</th>
            <th>Phone No. </th>
            <th>Surgery</th>
            <th>Surgery Date</th>
            <th>Status</th>
            <th>Last Modified By</th>
            <th>Vendor Refferal</th>
            <th>Action</th> 
            </tr>
            </thead>
            <tbody>
            </tbody>
            </table>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection 
<!-- addvendor -->
<div class="modal fade" id="add_new_vendor_modal" role="dialog" style="display:none">
    <div class="modal-dialog modal-lg">   <!-- Large modal for XL modal-xl → Extra large (≈ 1140px wide)  --> 
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading1">Add New Vendor</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                @include('Patients::vendor-refferal.add-new-vendor-model')
            </div>   
        </div>
   </div>
</div>
 
<!-- select Vendor -->
    <div id="select_vendor_modal" class="modal fade" role="dialog" style="display:none">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading1">Vendor</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="selectVendorPatient_id" id="selectVendorPatient_id">
                <input type="hidden" name="surgery_id" id="surgery_id">
                <div class="row">
                    <div class="form-group">
                        <div class="col-md-12  form-group mb-3" id="row_patient_name"><b>Patient Name : </b> <span id ="select_vendor_patient_name"></span></div>
                    </div>
                </div>
                <div class="form-group"> 
                    <div class="row">
                        <div class="col-md-12  form-group mb-3 pl-3">   
                            @include('Patients::vendor-refferal.vendor-refferal')               
                        </div> 
                    </div>
                </div>
                </form>
            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn  btn-primary m-1 selectVendorServices">Next</button> -->
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
            </div>
        </div>
    </div>

@section('page-js')
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script src="{{asset('assets/js/tooltip.script.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {  
        var patient_id = $('#patient').val();
        var surgery_date = $('#surgery_date').val();
        var status =  $('#status').val(); 
        var enrollment_date = $("#filterenrollment_date").val();
        // alert(surgery_date);
        getPatientList(patient_id,surgery_date,status, enrollment_date);
    });
     
    $("#filters").click(function () {
        var patient_id = $('#patient').val();
        var surgery_date = $('#filtersurgery_date').val();
        var status = $('#status').val();
        var enrollment_date = $('#filterenrollment_date').val();
        getPatientList(patient_id, surgery_date, status, enrollment_date);
    });

    $("#reset").click(function () {
        $('#patient').val('').trigger('change');
        $('#filtersurgery_date').val('');
        $('#status').val('').trigger('change');
        $('#filterenrollment_date').val('');
        getPatientList(null, null, null, null);
    });


$(document).on("change", "#vendor_type_patient", function () {
    var vendorType = $(this).val();
    vendorType = $.isNumeric(vendorType) ? parseInt(vendorType, 10) : null;
    var patient_id = $("#selectVendorPatient_id").val() || null;
    var surgery_id = $("#surgery_id").val() || null;
    // $('#vendor_id').html('<option value="">Loading...</option>');
    if (vendorType !== null && vendorType !== '') {
        $('#edit_patient_modal').show();
        $("#show_all_vendor").hide();
        $("#show_needed_vendor").show();
        $.ajax({
            url: '/patients/get-vendor-name/' + vendorType + '/' + patient_id + '/' + surgery_id + '/vendorsearch',
            type: 'GET',
            success: function (response) {
                if ($.trim(response) === '') {
                    $('#vendor_id').html('<option value="">No vendor found</option>');
                } else {
                    $('#vendor_id').html(response);
                    populatePatientForm(patient_id, vendorType);
                }
            },
            error: function (xhr) {
                console.error("Error fetching vendor names:", xhr);
                $('#vendor_id').html('<option value="">Error loading vendors</option>');
            }
        });
    } else {
        $('#edit_patient_modal').hide();
        $("#show_needed_vendor").hide();
        $('#show_all_vendor').show();
    }

}); 

    $("#vendor_id").change(function () {
        var patient_id = $("#selectVendorPatient_id").val();
        var vendor_id = $("#vendor_id").val();
        var vendorType = $("#vendor_type_patient").val() || null;
        if (vendor_id == 0) {
            $("#show_all_vendor").show();
            $("#show_needed_vendor").hide();
            $('#vendor_id').html('<option value="">Loading...</option>');
            $.ajax({
                url: '/patients/get-all-vendor-name/' + vendorType + '/allvendorsearch',
                type: 'GET',
                success: function (response) {
                    $('#vendor_id').html(response); // response is expected to be HTML options
                },
                error: function (xhr) {
                    console.error("An error occurred while fetching vendor names.");
                    $('#vendor_id').html('<option value="">Error loading vendors</option>');
                }
            });

        } else {
            $("#show_needed_vendor").show();
            $("#show_all_vendor").hide(); 
            // 👇 Call your existing function, assuming it's defined somewhere 
            populatePatientForm(patient_id,vendorType);
        }
    });

    $("#all_vendor_id").change(function () {
        var vendorType = $("#vendor_type_patient").val() || null; 
        var patient_id = $("#selectVendorPatient_id").val();
        var vendor_id = $("#all_vendor_id").val(); 
        if (vendor_id == 0) {
            $("#show_all_vendor").hide();
            $("#show_needed_vendor").show();
        } else { 
            $("#show_needed_vendor").hide();
            $("#show_all_vendor").show();
            // ✅ Call the existing function here (assuming it's defined globally)
            populatePatientForm(patient_id,vendorType);
        }
    }); 


    function populatePatientForm(id, vendor_type) {
        $("#edit_patient_modal").show();
        $("input, select").removeClass("is-invalid");
        $(".invalid-feedback").html("");
        // Vendor selection
        var vendor_id = $("#vendor_id").val() || $("#all_vendor_id").val() || null;
        var surgery_id = $("#surgery_id").val();
        $.get(`/patients/patient-populate/${id}/${vendor_type}/${vendor_id}/${surgery_id}/vendorpatientpopulate`, function (data) {
            // 🔹 Surgery Info
            $("#edit-surgery-name").val(data.surgery.surgery_id).trigger("change");
            if (data.surgery.surgery_date && data.surgery.surgery_date !== "null") {
                const surgeryDate = data.surgery.surgery_date.split(" ")[0];
                $("#edit-surgery-date").val(surgeryDate);
            } else {
                console.warn("Surgery date is either null or invalid.");
            }

            // 🔹 Patient Info 
            $("#edit_hidden_patient_id").val(data.patient.static.pid);
            $("#edit-fname").val(data.patient.static.fname);
            $("#edit-lname").val(data.patient.static.lname);
            $("#edit-mname").val(data.patient.static.mname);
            $("#edit-suffix").val(data.patient.static.suffix);
            $("#edit-dob").val(data.patient.static.dob);
            $("#edit-gender").val(data.patient.static.gender);
            $("#edit-country_code").val(data.patient.static.country_code);
            $("#edit-number").val(data.patient.static.mob);
            $("#edit-address").val(data.patient.static.address);
            $("#edit-city").val(data.patient.static.city);
            $("#edit-state").val(data.patient.static.state).trigger("change");
            $("#edit-zipcode").val(data.patient.static.zipcode);
            $("#edit-email").val(data.patient.static.email);
            // $("#relevant_clinical_notes").val(data.patientVendorRefferal.relevant_clinical_notes);
            if (data.patientVendorRefferal) {
                $("#relevant_clinical_notes").val(data.patientVendorRefferal.relevant_clinical_notes || "");
            } else {
                $("#relevant_clinical_notes").val(""); // clear if no data
            }

            $("#edit-practices").val(data.patient.static.practice_id).trigger("change");
            $("#edit-input-practices").val(data.patient.static.practice_id);
            $("#edit-provider").val(data.patient.static.provider_id).trigger("change");
            $("#edit-input-provider").val(data.patient.static.provider_id)
            // 🔹 Provider Dropdown Re-population
            if (data.patient.static.practice_id != null) {
                $.ajax({
                    url: "/org/get-provider/" + data.patient.static.practice_id,
                    type: "GET",
                    success: function (response) {
                        $("#edit-provider").html(response);
                        $("#edit-provider").val(data.patient.static.provider_id).trigger("change");
                    },
                    error: function () {
                        console.error("An error occurred while fetching providers.");
                    }
                });
            }

            // 🔹 Devices
            var devices = data.devices || [];
            var deviceList = $("#device_list");
            deviceList.empty();

            if (devices.length > 0) {
                var rowDiv = $('<div class="row md-3"></div>');
                var preselectedDeviceIds = []; // add IDs if needed
                $.each(devices, function (i, device) {
                    var isChecked = preselectedDeviceIds.includes(device.device_id.toString()) ? "checked" : "";
                    var colDiv = $(`
                        <div class="col-md-4 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                    name="device_id[${device.device_name.device}]" 
                                    value="${device.device_id}" 
                                    id="device_${i}" ${isChecked}>
                                <label class="form-check-label" for="device_${i}">
                                    ${device.device_name.device}
                                </label>
                            </div>
                        </div>
                    `);
                    rowDiv.append(colDiv);
                });

                deviceList.append(rowDiv);
                $("#device-container").show();
            } else {
                $("#device-container").hide();
            }
        });
    }

    $('body').on('click', '.selectVendor', function () {
        var id = $(this).data('id');
        $('#select_vendor_modal').modal('show');
        // //hide preview container
        // $("#pdfPreviewContainer").hide();
        // $("#save_vendor").hide();
        // $("#edit_patient_modal").hide();
        // // $("#patient_vendor_reffer_form_page").show();
        // // reset the form
        $("#patient_vendor_reffer_form")[0].reset();
        $("#patient_vendor_reffer_form").find("select").val(null).trigger("change");
        $("#patient_vendor_reffer_form").find("input[type=hidden]").val("");
         // Clear global error and success messages from previous submissions
      $("#error-msg").hide().empty();
      $("#success-msg").hide().empty();
        var change_date_format = id.split('/');
        // var set_date = change_date_format[2] + '-' + change_date_format[1] + '-' + change_date_format[0];
        var pid = change_date_format[0];
        $("#selectVendorPatient_id").val(pid);
        $("#select_vendor_patient_name").html(change_date_format[1] + ' ' + change_date_format[2]);
        $("#surgery_id").val(change_date_format[3]);
        $("input").removeClass("is-invalid");
        $("select").removeClass("is-invalid");
        $('.invalid-feedback').html('');
        
    });

    var getPatientList = function(patient_id = null,surgery_date = null, status = null, enrollment_date = null) {
        var columns = [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'fname',name: 'fname',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(full['mname'] == null && full['suffix']== null){
                            return full['fname']+' '+full['lname'];
                        }
                        else if(full['mname'] == null || full['suffix']!= null){
                            return full['fname']+' '+full['lname']+' '+full['suffix'];
                        }else if(full['mname'] != null || full['suffix']== null){
                            return full['fname']+' '+full['mname']+' '+full['lname'];
                        }else{
                            return full['fname']+' '+full['mname']+' '+full['lname'] +' '+full['suffix'];
                        }
                        
                    }
                },
                orderable: false
            },
            {data: 'dob', type: 'date-dd-mmm-yyyy', name: 'dob',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            {data: 'created_at', type: 'date-dd-mmm-yyyy', name: 'created_at',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            
            {data: 'email', name: 'email'},
            {data: 'mob', name: 'mob'},
            {data: 'surgery_name', name: 'surgery_name'},
            {data: 'surgery_date', type: 'date-dd-mmm-yyyy', name: 'surgery_date',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            {data: 'order_status', name: 'order_status'},
            {data: 'f_name',name: 'f_name',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(full['l_name'] == null && full['l_name']== null){
                            return full['f_name'];
                        }
                        return full['f_name']+' '+full['l_name'];
                        
                    }
                },
                orderable: false
            },
            
            {data: 'vendor', name: 'vendor', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]                    
        if(patient_id==''){ patient_id=null; }
        if(surgery_date==''){surgery_date=null;}
        if(status==''){status=null;}  
        if(enrollment_date ==''){enrollment_date=null;}
        console.log( patient_id + "/" + surgery_date + "/" + status + "/"+ enrollment_date+"/patientvendorsearch");
        util.renderDataTable('patient-vendor-list',"/patients/patients-vendor-list/" + patient_id + "/" + surgery_date + "/" + status + "/"+ enrollment_date+"/patientvendorsearch", columns, "{{ asset('') }}");  
    };
    var onPatientVendorRefferSaveData = function (formObj, fields, response) {
        // 🔹 Show loader at start
        $("#preloader").show();  
        console.log("Full Response:", response); // full object
        console.log("Message:", response.data.message); // only the success message

        if (response.status === 200 && response.data.success === true) {
            // ✅ Close the modal
            $("#select_vendor_modal").modal('hide');
            // reset the form
            $("#patient_vendor_reffer_form")[0].reset();
            $("#patient_vendor_reffer_form").find("select").val(null).trigger("change");
            $("#patient_vendor_reffer_form").find("input[type=hidden]").val("");

            var patient_id = $("#edit_hidden_patient_id").val();
            // ✅ Show success message
            $("#success-msg")
                .html(response.data.message || "Fax sent successfully.")
                .show();

            // scroll to top of content
            var scrollPos = $(".main-content").offset().top;
            $(window).scrollTop(scrollPos);

            // hide message after 5 seconds
            setTimeout(function () {
                $("#success-msg").fadeOut('slow', function () {
                    $(this).html('');
                });
            }, 5000);
        } else {
            
            // ❌ Handle errors
            var scrollPos = $(".main-content").offset().top;
            $(window).scrollTop(scrollPos);
            $("#error-msg")
                .html(response.data?.message || "Something went wrong.")
                .show();

            setTimeout(function () {
                $("#error-msg").fadeOut('slow', function () {
                    $(this).html('');
                });
            }, 15000);
        }
        // 🔹 Always hide loader at the end
        $("#preloader").fadeOut();
    };




form.ajaxForm("patient_vendor_reffer_form", onPatientVendorRefferSaveData, function () {
    // ✅ Remove old hidden inputs to avoid duplicates
    // $('#patient_vendor_reffer_form input[name="device_id[]"]').remove();
    // ✅ Add hidden inputs for checked checkboxes only
    $('.device-check:checked').each(function () {
        $('<input>').attr({
            type: 'hidden',
            name: 'device_id[]',
            value: this.value
        }).appendTo('#patient_vendor_reffer_form');
    });

    return true; // proceed with form submission
});

// add vendor model

    $("#addNewVendor").click(function(){
        $("#add_new_vendor_modal").modal("show");
        $("#NewVendorForm")[0].reset();
        $(".invalid-feedback").text("");
        $(".form-control").removeClass("is-invalid");
        getAddnewVendorList();
    });

    var getAddnewVendorList = function() {
        var columns = [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'fname',name: 'fname',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(full['mname'] == null && full['suffix']== null){
                            return full['fname']+' '+full['lname'];
                        }
                        else if(full['mname'] == null || full['suffix']!= null){
                            return full['fname']+' '+full['lname']+' '+full['suffix'];
                        }else if(full['mname'] != null || full['suffix']== null){
                            return full['fname']+' '+full['mname']+' '+full['lname'];
                        }else{
                            return full['fname']+' '+full['mname']+' '+full['lname'] +' '+full['suffix'];
                        }
                        
                    }
                },
                orderable: false
            },
            {data: 'dob', type: 'date-dd-mmm-yyyy', name: 'dob',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            {data: 'email', name: 'email'},
            {data: 'mob', name: 'mob'},
            {data: 'surgery_name', name: 'surgery_name'},
            {data: 'surgery_date', type: 'date-dd-mmm-yyyy', name: 'surgery_date',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            {data: 'f_name',name: 'f_name',
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(full['l_name'] == null && full['l_name']== null){
                            return full['f_name'];
                        }
                        return full['f_name']+' '+full['l_name'];
                        
                    }
                },
                orderable: false
            },
            
            {data: 'vendor', name: 'vendor', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]                   
        util.renderDataTable('addnewvendors-list',"/patients/addnewvendor-listing/addnewvendorsearch", columns, "{{ asset('') }}");  
    };
var onNewVendorSaveData = function (formObj, fields, response) {
    var form_name = "NewVendorForm";
    // ✅ SUCCESS
    if (response.status === 200 && response.data?.success) {
        getAddnewVendorList();
        $("#newVendor_success").show().html(
            '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;">' +
            '<button type="button" class="close" data-dismiss="alert">×</button>' +
            "<strong>Vendor data saved Successfully!</strong></div>"
        );
        // reset + close modal
        $("#" + form_name)[0].reset();
        $("#" + form_name + " .is-invalid").removeClass("is-invalid");
        $("#" + form_name + " .invalid-feedback").remove();

        $("#add_new_vendor_modal").modal("hide");

        setTimeout(function () {
            $("#newVendor_success").fadeOut();
        }, 5000);
    } 
    // ❌ VALIDATION ERRORS
    else if (response.status === 422 || response.data?.errors) {
        var errors = response.data.errors || {};

        // Clear old errors
        $("#" + form_name + " .is-invalid").removeClass("is-invalid");
        $("#" + form_name + " .invalid-feedback").remove();

        // Loop Laravel errors
        $.each(errors, function (field, messages) {
            var input = $("#" + form_name + " [name='" + field + "']");
            if (input.length) {
                input.addClass("is-invalid");

                if (input.next(".invalid-feedback").length === 0) {
                    input.after(
                        '<div class="invalid-feedback d-block">' +
                            messages[0] +
                            "</div>"
                    );
                }
            }
        });

        // keep modal open
        $("#add_new_vendor_modal").modal("show");
    } 
    // ❌ OTHER ERRORS
    else {
        $("#newVendor_success").show().html(
            '<div class="alert alert-danger alert-block " style="margin-left: 1.1em;margin-right: 1.1em;">' +
            '<button type="button" class="close" data-dismiss="alert">×</button>' +
            "<strong>Vendor data not saved!</strong></div>"
        );

        // $("#add_new_vendor_modal .modal-body").prepend(
        //     '<div class="alert alert-danger">Something went wrong. Please try again.</div>'
        // );
    }
};

// prevent redirect + enable ajax
form.ajaxForm("NewVendorForm", onNewVendorSaveData, function () {
    return true; // 🔑 prevents default form submission (no page reload)
});
</script>
@endsection   