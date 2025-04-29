@extends('Theme::layouts_2.to-do-master')

@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection


@section('main-content')
<div class="breadcrusmb">

<div class="row">
<div class="col-md-10">
<h4 class="card-title mb-2">unanswered Questionnaire Patients</h4>
</div>
<div class="col-md-2"> 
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
                            <?php if(session()->get('role')!=2){?>
                            <!-- <div class="col-md-3 form-group mb-6">
                                <label for="providerename">Physician</label>
                                @selectpcpprovider("provider_id", ["id" => "provider"]) 
                            </div>
                            <div class="col-md-3 form-group mb-6">
                                <label for="practicename">Clinic</label>
                                @selectpracticespcp("practice_id", ["id" => "practices"]) 
                            </div> -->
                            <div class="col-md-3 form-group mb-6">
                                <label for="patientname">Patient</label>
                                @selectpatient("patient_id", ["id" => "patient"]) 
                            </div> 
                            <?php }else{ ?> 
                            <div class="col-md-3 form-group mb-6">  
                                <label for="patientname">Patient</label>
                                @selectassignpatient("patient_id", ["id" => "patient"]) 
                            </div> 
                            <?php }?>
                            <!-- <div class="col-md-3 form-group mb-3"> 
                                <label for="surgerydate">Surgery Date</label> 
                                @date("surgery_date", ["id" => "filtersurgery_date","placeholder" => "Enter Date"])              
                            </div> -->
                            <!--div class="col-md-3 form-group mb-3">
                                <label for="questionstatus">Questionnaire Status</label> 
                                <select id="questionstatus" name="questionstatus" class="custom-select show-tick" >
                                    <option value="" selected>All</option> 
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>      
                                </select>                           
                            </div-->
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
            <table id="patient-list-quesstionnaire" class="display table table-striped table-bordered nowrap" style="width: 100%;font-size: small;">
            <thead>
            <tr>
            <th>Sr No.</th>
            <th>Patient</th>
            <th>Email</th> 
            <th>Phone No. </th>
            <th>Questionnaire</th>
            <!-- <th>Submit Status</th> -->
             <th>Last Reminder</th>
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
    
    var getPatientList = function(patient_id = null,practice_id = null, provider_id = null, que_status = null) {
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
            // {data: 'dob', type: 'date-dd-mmm-yyyy', name: 'dob',
            //     "render":function (value) {
            //         if (value === null) return "";
            //         return moment(value).format('MM-DD-YYYY');
            //     } 
            // },
            {data: 'email', name: 'email'},
            {data: 'mob', name: 'mob'},
            
            // {data: 'providername',name: 'providername'}, 
            // {data: 'f_name',name: 'f_name',
            //     mRender: function(data, type, full, meta){
            //         if(data!='' && data!='NULL' && data!=undefined){
            //             if(full['l_name'] == null && full['l_name']== null){
            //                 return full['f_name'];
            //             }
            //             return full['f_name']+' '+full['l_name'];
                        
            //         }
            //     },
            //     orderable: false
            // },
            
            // {data: 'pracname',name: 'pracname'}, 

            // {data: 'name',name: 'name'},

            // {data: 'surgery_date', type: 'date-dd-mmm-yyyy', name: 'surgery_date',
            //     "render":function (value) {
            //         if (value === null) return "";
            //         return moment(value).format('MM-DD-YYYY');
            //     } 
            // },
            // {data: 'surgery_date', type: 'date-dd-mmm-yyyy', name: 'surgery_date',
            //     "render":function (value) {
            //         if (value === null) { return "" }
            //         else{
            //             const date = new Date(value);
            //             var today = new Date();
                
            //             var timeDiff = date.getTime() - today.getTime();
            //             var dayDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));
            //             return (dayDiff >= 0) 
            //     ? dayDiff + " days to surgery" // Future date
            //     : Math.abs(dayDiff) + " days post surgery";
                        
                    
            //         }
            //     } 
            // },
            // {data: 'add', name: 'add', orderable: false, searchable: false},

            {data: 'content_title', name:'content_title', 
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        return full['content_title'];
                    }
                    return '';
                },
                orderable: false
            },


            // {data: 'pending_ques_resp', name:'pending_ques_resp',
            //     mRender: function(data, type, full, meta){
            //         if(data!='' && data!='NULL' && data!=undefined){
            //             return full['pending_ques_resp'];
            //         }
            //         return '';
            //     } ,
            //     orderable: false
            // },
            // {
            //     data: 'submit_status',
            //     name: 'submit_status',
            //     orderable: false,
            //     mRender: function(data) {
            //         return data == 1 ? 'Submitted' : 'Not Submitted';
            //     }
            // },
            {data: 'last_reminder', name:'last_reminder', 
                mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        return full['last_reminder'];
                    }
                    return '';
                },
                orderable: false
            },




            // {data:'enrollment_consent',name:'enrollment_consent',
            //     mRender: function(data, type, full, meta){
            //         if(data!='' && data!='NULL' && data!=undefined){
            //             if(full['enrollment_consent'] == 1){
            //                 return 'Yes';
            //             }
            //         }
            //         return '';
            //     }
            // },
            // {data:'text_consent',name:'text_consent',
            //     mRender: function(data, type, full, meta){
            //         if(data!='' && data!='NULL' && data!=undefined){
            //             if(full['text_consent'] == 1){
            //                 return 'Yes';
            //             }
            //         }
            //         return ''; 
            //     }
            // },
            // {data: 'template_id', name:'template_id',
            //     mRender: function(data, type, full, meta){
            //         if(data!='' && data!='NULL' && data!=undefined){
            //             return 'YES';
            //         }
            //         return ''; 
            //     }
            // },
            // {data: 'name', name:'questions',
            //     mRender: function(data, type, full, meta){
            //         if (full['surgery_date'] !== undefined && full['surgery_date'] !== undefined && full['surgery_date'] !== '' && full['surgery_date'] !== null) {
            //             return full['questions'];
            //         }
            //         return ''; 
            //     } 
            // }, 
            // {data: 'questions', name: 'questions', orderable: false, searchable: false},
            // {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
        if(practice_id==''){practice_id=null;}                        
        if(patient_id==''){ patient_id=null; }
        if(provider_id=='')  { provider_id=null; }
        surgery_date=null;
        if(que_status==''){que_status=null;}  
    
        util.renderDataTable('patient-list-quesstionnaire',"/patients/patients-list-quesstionnaire/" + patient_id  + "/search", columns, "{{ asset('') }}");  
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
                // var practice_id = $('#practices').val();
                // var provider_id = $('#provider').val();
                // var que_status =  $('#questionstatus').val(); 
            // alert(surgery_date);
            getPatientList(patient_id);
            
            
            $("#filters").click(function(){
                var patient_id = $('#patient').val();
                // var practice_id = $('#practices').val();
                // var provider_id = $('#provider').val();
                // var que_status = $('#questionstatus').val(); 
                getPatientList(patient_id);
            });

            $("#reset").click(function(){
                $('#provider').val('').trigger('change');
                // $('#patient').val('').trigger('change');
                // $('#practices').val('').trigger('change');
                // $('#questionstatus').val('').trigger('change'); 
                getPatientList(null);
            }); 

            // function providerChange(providerVal,filter){
            //         if(providerVal ==''){
            //             providerVal = null;
            //         }
            //         // $('#practices').html(''); 
            //         // $('#practices_inside_drp').html('');
            //       $.ajax({
            //         url: '/org/get-practices/' + providerVal,  // The backend route to get practices based on provider [this route in physician package]
            //         type: 'GET',
            //         success: function(response) {
            //             if(filter==1){
            //                 // Assuming response contains the practice options (HTML <option> tags)
            //                  $('#practices').html(response); // Update the practices dropdown
            //             }else{
            //                 //  $('#practices_inside_drp').html(response); 
            //             }
            //         },  
            //         error: function(xhr) {
            //             console.error("An error occurred while fetching practices.");
            //         }
            //     });
            // }

            
            // function practiceChange(practiceVal,filter){
            //         if(practiceVal ==''){
            //             practiceVal = null;
            //         }
            //         // $('#provider').html(''); 
            //         // $('#provider_inside_drp').html('');
            //       $.ajax({
            //         url: '/org/get-provider/' + practiceVal,  // The backend route to get provider based on provider[this route in physician package]
            //         type: 'GET',
            //         success: function(response) { 
            //             if(filter==1){
            //                 // Assuming response contains the practice options (HTML <option> tags)
            //                  $('#provider').html(response); // Update the provider dropdown
            //             }else{
            //                  $('#provider_inside_drp').html(response);
            //                  $('#edit-provider').html(response); 
            //             }
            //         }, 
            //         error: function(xhr) {
            //             console.error("An error occurred while fetching practices.");
            //         }
            //     });
            // }
            // function patientChange(providerVal,practiceVal){
            //     // alert(providerVal +'providerVal'+practiceVal);
            //         if(providerVal ==''){
            //             providerVal = null;
            //         }
            //         if(practiceVal ==''){
            //             practiceVal = null;
            //         }
            //         $('#patient').html();
            //        $.ajax({ 
            //         url: '/org/get-patients/' + providerVal+'/'+practiceVal,  // The backend route to get practices based on provider [this route in physician package]
            //         type: 'GET',
            //         success: function(response) {
            //             // Assuming response contains the practice options (HTML <option> tags)
            //             $('#patient').html(response); // Update the practices dropdown
            //         },
            //         error: function(xhr) {
            //             console.error("An error occurred while fetching practices.");
            //         }
            //     });
            // }
            
            // $("#provider").change(function(){
            //     var providerVal = $("#provider").val();
            //     var practiceVal = null;
            //     var filter = 1;
            //     $('#practices').html('');
            //     providerChange(providerVal,filter);
            //     patientChange(providerVal,practiceVal);
            // });
 
            // $("#practices").change(function(){
            //     var providerVal = $("#provider").val();
            //     var practiceVal = $("#practices").val();
            //     patientChange(providerVal,practiceVal);
            //      // Call an AJAX function or update the practices dropdown dynamically based on providerVal
            // }); 

            
    });
    </script>
    @endsection     