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
<div class="col-md-10">
<h4 class="card-title mb-2">Vendor Patients</h4>

</div>
<div class="col-md-2">
<!-- <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addPatient">Add New Patient</a>   -->
</div>
</div>
<!-- ss -->
 <div id="msg"></div>
 <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card text-left">   
                <div class="card-body">
                    <form id="" name="" method="post" action ="">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-3 form-group mb-6">
                                <label for="patientname">Patient</label>
                                @selectpatient("patient_id", ["id" => "patient"]) 
                            </div> 
                            <div class="col-md-3 form-group mb-3"> 
                                <label for="surgerydate">Surgery Date</label> 
                                @date("surgery_date", ["id" => "filtersurgery_date","placeholder" => "Enter Date"])              
                            </div>
                            <div class="col-md-3 form-group mb-3">
                                <label for="status">Status</label> 
                                <select id="status" name="Status" class="custom-select show-tick" >
                                    <option value="" selected>All</option> 
                                    <option value="1">Conpleted</option>
                                    <option value="0">Pending</option>  
                                    <option value="2">Not Sent</option>      
                                </select>                           
                            </div>
                            <div class="col-md-3 form-group mb-3"> 
                                <button type="button" class="btn btn-primary mt-4" id="filters">Search</button>
                                <button type="button" class="btn btn-primary mt-4" id="reset">Reset</button>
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
            <th>Email</th> 
            <th>Phone No. </th>
            <th>Surgery</th>
            <th>Surgery Date</th>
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
                        <div class="col-md-12  form-group mb-3"><b>Patient Name : </b> <span id ="select_vendor_patient_name"></span>
                        <a href="/org/vendors" class="btn btn-info">Add vendor</a>
                        </div>
                    </div>
                </div>
                <div class="form-group"> 
                    <div class="row">
                        <div class="col-md-12  form-group mb-3 pl-3">   
                            @include('Patients::components.SubVendors.vendor-refferal')               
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

    
<!-- prview modal -->

<!-- <div id="preview_vendor_modal" class="modal fade" role="dialog" style="display:none">
    <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span> 
        </button>
      </div>
      <div class="modal-body">
        <label>Patient Name:</label>
        <span id="preview_patientname"></span>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">back</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div> 
  </div>
</div>    -->
    
@section('page-js')
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script src="{{asset('assets/js/tooltip.script.js')}}"></script>
<script type="text/javascript">
    $(document).ready(function() { 
        var patient_id = $('#patient').val();
        var surgery_date = $('#surgery_date').val();
        var status =  $('#status').val(); 
        // alert(surgery_date);
        getPatientList(patient_id,surgery_date,status);
    });

    $("#type").change(function() {
        var vendorType = $("#type").val() || null;
        $('#vendor_id').html('<option value="">Loading...</option>');
        $('#edit_patient_modal').hide(); 
        // $("#patient_vendor_reffer_form")[0].reset();
        $.ajax({
            url: '/patients/get-vendor-name/' + vendorType + '/vendorsearch',
            type: 'GET',
            success: function(response) { 
                // $('#vendor_id').html(response); // response is HTML
                if ($.trim(response) == '') { 
                    $('#vendor_id').html('<option value="">No vendor found</option>');
                } else {
                    $('#vendor_id').html(response); // response is HTML options
                }
            },
            error: function(xhr) {
                console.error("An error occurred while fetching vendor names.");
                $('#vendor_id').html('<option value="">Error loading vendors</option>');
            }
        });
    });

    $("#vendor_id").change(function(){
        var vendor_id = $("#vendor_id").val();
        if(vendor_id == 0){
            var vendorType = $("#type").val() || null;
            $('#vendor_id').html('<option value="">Loading...</option>');
            $.ajax({
            url: '/patients/get-all-vendor-name/' + vendorType + '/allvendorsearch ',
            type: 'GET',
            success: function(response) { 
                $('#vendor_id').html(response); // response is HTML
            },
            error: function(xhr) {
                console.error("An error occurred while fetching vendor names.");
                $('#vendor_id').html('<option value="">Error loading vendors</option>');
            }
        });
        }else{
            $("#edit_patient_modal").show();
            // $("#patient_vendor_reffer_form")[0].reset();
            // var id = $(this).data('id');
            var id = $('#selectVendorPatient_id').val(); 
            var vendor_type = $("#type").val();
            var vendor_id = $("#vendor_id").val();
            var surgery_id = $("#surgery_id").val();
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html(''); 
            $.get("/patients/patient-populate/"+ id + '/' + vendor_type + '/' + vendor_id +'/' + surgery_id +'/vendorpatientpopulate', function (data) {
                // alert(data.static.pid);
                $("#edit-surgery-name").val(data.surgery.static.surgery_id).trigger('change');
                if (data.surgery.static.surgery_date && data.surgery.static.surgery_date !== 'null') {
                    const surgeryDate = data.surgery.static.surgery_date.split(' ')[0];
                    $("#edit-surgery-date").val(surgeryDate); // Set the date without time
                } else {
                    console.warn("Surgery date is either null or invalid.");
                }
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
                $("#edit-city").val(data.  patient.static.city);
                $("#edit-state").val(data.patient.static.state).trigger('change');
                $("#edit-zipcode").val(data.patient.static.zipcode);
                $("#edit-email").val(data.patient.static.email); 
                $("#edit-practices").val(data.patient.static.practice_id).trigger('change');
                $("#edit-provider").val(data.patient.static.provider_id).trigger('change');
                if(data.patient.static.practice_id!=null){
                    var practiceVal = data.patient.static.practice_id
                    $.ajax({
                        url: '/org/get-provider/' + practiceVal,  // The backend route to get provider based on provider[this route in physician package]
                        type: 'GET',
                        success: function(response) {
                                $('#edit-provider').html(response); 
                                $("#edit-provider").val(data.patient.static.provider_id).trigger('change');
                            },
                        error: function(xhr) {
                            console.error("An error occurred while fetching practices.");
                        }
                    });
                }
                var devices = data.devices || [];
                var deviceList = $('#device_list');
                deviceList.empty();
                if (devices.length > 0) {
                let rowDiv = $('<div class="row md-3"></div>');
                var preselectedDeviceIds = [];
                $.each(devices, function (i, device) {
                    // console.log(device.device_name.device,"DEVICE NAME & ID");
                    var isChecked = preselectedDeviceIds.includes(device.device_id.toString()) ? 'checked' : '';

                    // Use Bootstrap column layout
                    var colDiv = $(`
                        <div class="col-md-4 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="device_id[]" value="${device.device_id}" id="device_${i}" ${isChecked}>
                                <label class="form-check-label" for="device_${i}">
                                    ${device.device_name.device}
                                </label>
                            </div>
                        </div>
                    `);
                    rowDiv.append(colDiv);
                });
                // Append the entire row of checkboxes to the parent container (assuming it's #device_list)
                deviceList.append(rowDiv);
                // Optionally, show the container if devices exist
                $("#device-container").show();
            } else {
                // If no devices are found, hide the container
                $("#device-container").hide();
            }

            });
        }
    });

    
    $("#preview_vendor").click(function(){
        $('#preview_vendor_modal').modal('show');
    });

    $('body').on('click', '.selectVendor', function () {
        var id = $(this).data('id');
        $('#select_vendor_modal').modal('show');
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

    var getPatientList = function(patient_id = null,surgery_date = null, status = null) {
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
        if(patient_id==''){ patient_id=null; }
        if(surgery_date==''){surgery_date=null;}
        if(status==''){status=null;}  
    
        util.renderDataTable('patient-vendor-list',"/patients/patients-vendor-list/" + patient_id + "/" + surgery_date + "/" + status + "/patientvendorsearch", columns, "{{ asset('') }}");  
    };

    var onPatientVendorRefferSaveData = function(formObj, fields, response) {
    console.log(response); // Check the response data
    if (response.status == 200) {
        var id = $('#edit_hidden_patient_id').val();
        $("#error-msg").html(response.data.html);
        $("#error-msg").show();
        setTimeout(function () {
            $("#error-msg").fadeOut('slow', function () { $(this).html(''); });
        }, 5000);
    } else {
        alert('Error: ' + response.message); // Check for server-side errors
    }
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

    </script>
    @endsection     