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
<h4 class="card-title mb-2">Surgery Line-Up For Tomorrow</h4>
</div>
<div class="col-md-2">
<!-- <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addPatient"></a>   -->
</div>
</div>
<!-- ss -->
<div id="msg"></div>
<div id="modal-loader" class="tex-t-center" style="display:none;position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); z-index:1051;">
    <img src="/images/loading.gif" width="120" height="120">
</div>
 <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card text-left">   
                <div class="card">
                    <form id="" name="" method="post" action ="">
                        @csrf
                        <div class="form-row" style="display:none;">
                            <div class="col-md-3 form-group mb-6">  
                                <label for="patientname">Patient</label>
                                @selectassignpatient("patient_id", ["id" => "patient"]) 
                            </div>
                            <div class="col-md-3 form-group mb-3">
                                <label for="surgeryname">Surgery Name</label>
                                @selectsurgery("surgery_name",["id" =>"surgery_name","placeholder" => "Surgery Name"])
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
            <table id="tomorrow-surgery-patient-list" class="display table table-striped table-bordered nowrap" style="width: 100%;font-size: small;">
            <thead>
            <tr>
            <th>Sr No.</th>
            <th>Patient</th>
            <th>Email</th> 
            <th>Phone No. </th>
            <th>Surgeries</th>
            <th>Npo(Hours)</th>
            <th>Arrival Time</th>
            <th>Arrival Location</th>
            <th>Send Reminder</th>
            <!-- <th>Action</th>  -->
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
    
    
    @section('page-js')
    <script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
    <script src="{{asset('assets/js/datatables.script.js')}}"></script>
    <script src="{{asset('assets/js/tooltip.script.js')}}"></script>
    <script type="text/javascript">

    var getSurgeryPatientList = function(patient_id = null,practice_id = null, provider_id = null,surgery_date = null, que_status = null) {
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
            {data: 'email', name: 'email'},
            {data: 'mob', name: 'mob'},
            
            // {data: 'providername',name: 'providername'}, 
            
            // {data: 'pracname',name: 'pracname'}, 

            {data: 'surgery_name',name: 'surgery_name'},
            {data: 'npo_hours', name: 'npo_hours', orderable: false, searchable: false},
            {data: 'arrival_time', name: 'arrival_time', orderable: false, searchable: false},
            {data: 'arrival_location', name: 'arrival_location', orderable: false, searchable: false},
            {data: 'send_reminder', name: 'send_reminder', orderable: false, searchable: false},
            // {data: 'action', name: 'action', orderable: false, searchable: false},
        ]                        
        if(patient_id==''){ patient_id=null; }
        if(surgery_name==''){surgery_name=null;}
    
        util.renderDataTable('tomorrow-surgery-patient-list',"/patients/surgery-patients/" + patient_id + "/" + surgery_name + "/search", columns, "{{ asset('') }}");  
    }

    function refreshPatientDropdown() {   
        var url = '<?php echo (session()->get('role') != 2) ? '/patients/get-all-patient' : '/patients/get-assignpatients'; ?>';
        
        $.ajax({
            url: url, // The URL dynamically set based on the role
            type: 'GET',
            success: function (data) { 
                var $dropdown = $('#patient'); // Get the dropdown by ID
                $dropdown.empty(); // Clear existing options
                $dropdown.append('<option value="">Select Patient</option>'); // Default option

                $.each(data, function (index, Patient) {
                    console.log(Patient); // Debugging each object
                    // Concatenation corrected here
                    $dropdown.append('<option value="' + Patient.pid + '">' + Patient.fname + ' ' + Patient.lname + '</option>');
                });
            },
            error: function () {
                console.error("Error fetching updated patient.");
            }
        });
    }
        
    $(document).ready(function() { 
        var patient_id = $('#patient').val();
        var surgery_name = $('#surgery_name').val();
        getSurgeryPatientList(patient_id,surgery_name);
        
        $("#filters").click(function(){
            var patient_id = $('#patient').val();
            var surgery_name = $('#surgery_name').val();
            getSurgeryPatientList(patient_id,surgery_name);
        });

        $("#reset").click(function(){
            $('#patient').val('').trigger('change');
            $('#surgery_name').val('');
            getSurgeryPatientList(null,null);
        }); 

            var id = $(this).data('id');
            $("#surgeriesPatientForm")[0].reset(),
            $('#append_surgeries').html('');
            $('#surgery_patient_modal').modal('show');
            var change_date_format = id.split('/');
            // var set_date = change_date_format[2] + '-' + change_date_format[1] + '-' + change_date_format[0];
            var pid = change_date_format[0];
            $("#patient_id").val(change_date_format[0]);
            $("#surgery_patient_name").html(change_date_format[1] + ' ' + change_date_format[2]+ ' ' + change_date_format[3]);
             (pid);
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');             
    });
    $(document).on('click', '.sendArrivalNpo', function () {
    let $btn = $(this);
    let data_pid = $btn.data('pid');
    let parts = data_pid.split('/');
    let pid = parts[0];
    let surgery_id = parts[1];
    let row = $btn.closest('tr');

    let arrival_time = row.find('.arrival_time').val();
    let npo_hours = row.find('.npo_hours').val();
    let arrival_location = row.find('.arrival_location').val();

    if (!arrival_time || !npo_hours|| !arrival_location) {
        alert('Please enter arrival time and NPO hours and arrival location');
        return;
    }

    $.ajax({
        url: '/patients/save-arrival-npo',
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            pid: pid,
            surgery_id: surgery_id,
            arrival_time: arrival_time,
            arrival_location: arrival_location,
            npo_hours: npo_hours
        },

        beforeSend: function () {
            // Show modal loader
            $("#modal-loader").fadeIn(200);
            $btn.prop('disabled', true);
        },

        success: function (res) {
            alert(res.message);
            $("#modal-loader").data("ajaxResponse", res.message);
        },

        error: function () {
            alert('Something went wrong');
        },

        complete: function () {
            // Always hide loader
            $("#modal-loader").fadeOut(200);
            $btn.prop('disabled', false);
        }
    });
});



    </script>
    @endsection     