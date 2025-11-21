@extends('Theme::layouts.master')
@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
<style>
    #clinic_physician_surgeries {
        width: 100%;
        max-height: 120px; /* Adjust height as needed */
        overflow-y: auto; /* Enable vertical scrolling */
        border: 1px solid #ccc;
        padding: 8px;
        background: #f9f9f9;
        font-size: 14px;
        white-space: normal; /* Allow text wrapping */
        word-wrap: break-word; /* Ensure long words wrap */
        display: none; /* Hide initially */
    }
</style>
@endsection 

@section('main-content')
<div class="breadcrusmb">
    <div class="row">
        <div class="col-md-11">
            <h4 class="card-title mb-3">Scheduler</h4> 
        </div>
        <div class="col-md-1"> 
            <a class="" href="javascript:void(0)" id="addScheduler"><i class="add-icons i-Administrator" data-toggle="tooltip" data-placement="top" title="add scheduler"></i><i class="plus-icons i-Add" data-toggle="tooltip" data-placement="top" title=""></i></a>  
        </div>
    </div>
   <!-- ss -->             
</div>  
<div class="separator-breadcrumb border-top"></div>
<div id="success"></div>
<div class="row mb-4">
  <div class="col-md-12 mb-4">
    <div class="card text-left">      
      <div class="card-body"> 
                @include('Theme::layouts.flash-message')      
        <div class="table-responsive">
          <table id="scheduler-list" class="display table table-striped table-bordered capital" style="width:100%">
                        <thead>
                            <tr>
                                <th width="50px">Sr No.</th>
                                <th>Content Template</th>
                                <th>Questionnaire Template</th>
                                <th>Days before/after Surgery date</th>               
                                <th>Time of Execution (CST)</th> 
                                <th>Type of Scheduler</th> 
                                <th>Created At</th>
                                <th>Created by</th>
                                <th style="max-width: 15%;">Comments</th> 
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

<div class="modal fade" id="add_scheduler_modal" aria-hidden="true">  
    <div class="modal-dialog">  
        <div class="modal-content">
            <div class="modal-header">
            <h4 class="modal-title"></h4>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
       
            <div class="modal-body">
               <form action="{{route('save.scheduler')}}" name="add_scheduler_form" id="add_scheduler_form"  method="POST" class="form-horizontal">
                {{ csrf_field() }} 
                <div class="form-group">  
                    <input type="hidden" id="hidden_id" name="hidden_id">
                    <div class="row">
                        <div class="col-md-12 form-group mb-3">
                            <label for="template_type">Template Type <span style="color:red">*</span></label><br/>
                            <label class="radio radio-primary col-md-4 float-left">
                                <input
                                type="radio"
                                id="template_type_CT"
                                name="template_type"
                                value="CT"
                                formControlName="radio"
                                />
                                <span>Content Template</span>
                                <span class="checkmark"></span>
                            </label>
                            <label class="radio radio-primary col-md-5 float-left">
                                <input
                                type="radio"
                                id="template_type_DT"
                                name="template_type"
                                value="DT"
                                formControlName="radio"
                                />
                                <span>Questionnaire Template</span>
                                <span class="checkmark"></span>
                            </label><br/>
                            <div class="invalid-feedback template_type_error"></div>
                        </div>
                    </div>
                   <div class="row">
                        <div class="col-md-12 form-group mb-3" style="display:none;">
                            <label for="content_temp_id">Content Template <span style="color:red">*</span> </label>   
                              @selectcontenttitle("content_temp_id", ["id" => "content_temp_id"])
                            <span id="lblError" style="color: red"></span>  
                        </div>
                         <div class="col-md-12 form-group mb-3" style="display:none;">
                            <label for="que_temp_id">Question Template <span style="color:red">*</span></label>   
                              @selectQuestionnaireTempWithSurgery("que_temp_id", ["id" => "que_temp_id"])
                              <!-- selectdesiciontitle --> 
                            <span id="queError" style="color: red"></span>  
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group mb-3">
                            <div id="clinic_physician_surgeries"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label>Days before/after Surgery date <span style="color:red">*</span> </label>
                                @text("day_before_surgery", ["id" => "day_before_surgery"])          
                        </div>
                        <div class="col-md-6 form-group mb-3"> 
                            <label for="time">Execution Time (CST) <span style="color:red">*</span></label>     
                                @timetext("time_of_execution",["id" => "time_of_execution"])  
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group mb-3">
                            <label for="scheduler_type">Type of Scheduler <span style="color:red">*</span></label><br/>
                            <label class="radio radio-primary col-md-4 float-left">
                                <input
                                type="radio"
                                id="scheduler_type_pre_surgery"
                                name="scheduler_type"
                                value="0"
                                formControlName="radio"
                                />
                                <span>Pre-Surgery</span>
                                <span class="checkmark"></span>
                            </label>
                            <label class="radio radio-primary col-md-4 float-left">
                                <input
                                type="radio"
                                id="scheduler_type_post_surgery"
                                name="scheduler_type"
                                value="1"
                                formControlName="radio"
                                />
                                <span>Post-Surgery</span>
                                <span class="checkmark"></span>
                            </label><br/>
                            <div class="invalid-feedback scheduler_type_error"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group mb-3">
                            <label for="comments">Comments</label><br>
                            <textarea name="comments" class="form-control" id="comments"></textarea>  
                            <div class="invalid-feedback comments_error"></div>  
                        </div>   
                   </div>  
                </div> 
                <div class="card-footer">
                    <div class="mc-footer">
                        <div class="row">
                            <div class="col-lg-12 text-right">
                                <button type="submit"  class="btn btn-primary m-1">Save</button>
                                <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal" >Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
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
var getSchedulerlisting =  function() { 
        var columns = [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {
                data: 'content.content_title',
                name: 'content.content_title',
                render: function (data, type, row) {
                    return row.template_type === "DT" ? "" : data;  // Blank if DT, else show content_title
                }
            },
            {
                data: 'questionnaire_with_surgery',
                name: 'questionnaire_with_surgery',
                render: function (data, type, row) {
                    return row.template_type === "CT" ? null : data; // Null if CT, else show questionnaire_with_surgery
                }
            },
            // {data: 'content.content_title',name:'content.content_title'},
            // {data: 'questionnaire_with_surgery',name:'questionnaire_with_surgery'},
            // {data:'questionnaire_title',
            //  mRender: function(data, type, full, meta){
            //         if(data!='' && data!='NULL' && data!=undefined){
            //             surgery_name = data['surgery_name'];
            //             if(data['surgery_name'] == null && data['questionnaire_title'] == null){
            //                 surgery_name = '';
            //                 return '';
            //             } else {
            //                 return data['questionnaire_title'] + ' ' + surgery_name;
            //             }
            //         } else { 
            //             return ''; 
            //         }    
            //     },orderable: false 
            // },
            {data: 'day_before_surgery', name:'day_before_surgery'},
            {data: 'time_of_execution', name:'time_of_execution'},
            {data: 'scheduler_type', 
                mRender: function(data, type, full, meta){
                    if (data !== null && data !== '' && data !== 'NULL' && data !== undefined) {
                        return (parseInt(data) === 0) ? 'Pre-Surgery' : 'Post-Surgery';
                    } else { 
                        return 'N/A';  // Show 'N/A' instead of empty
                    }  
                }
            },
             {data: 'created_at',type: 'date-dd-mm-yyyy h:i:s', name: 'created_at',"render":function (value) {
                   if (value === null) return "";
                        return util.viewsDateFormatWithTime(value);
                    }
                },
            // {data: 'time_of_execution_converted',name:'time_of_execution_converted'},
            {data:'users',
             mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        l_name = data['l_name'];
                        if(data['l_name'] == null && data['f_name'] == null){
                            l_name = '';
                            return '';
                        } else {
                            return data['f_name'] + ' ' + l_name;
                        }
                    } else { 
                        return ''; 
                    }    
                },orderable: false 
            }, 
            {data:'comments', name:'comments'}, 
             
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];
        var table = util.renderDataTable('scheduler-list', "{{ route('scheduler.list') }}", columns, "{{ asset('') }}");  
    };

    $('#addScheduler').click(function () {
        $("#hidden_id").val('');
        $('#add_scheduler_modal').modal('show');
        $('.modal-title').text('Add Scheduler')
        $('.btn-primary').text('Save');
        $("#content_temp_id").val('').change();
        $("#que_temp_id").val('').change();
        $("#day_before_surgery").val('');
        $("#time_of_execution").val(''); 
        $("#comments").val('');
        $("#comments").css("height", "50px");
        $("input").removeClass("is-invalid");
        $("select").removeClass("is-invalid");
        $('.invalid-feedback').html('');
        $("input[name='scheduler_type']").prop("checked", false);
        $("input[name='template_type']").prop("checked", false);
        toggleTemplateFields();
    });


$('body').on('click', '.edit_scheduler', function () {
    var id = $(this).data('id');
    $("#hidden_id").val(id);
    $('#add_scheduler_modal').modal('show');
    $('.modal-title').text('Edit Scheduler');
    $('.btn-primary').text('Update');
    $("input").removeClass("is-invalid");
    $("select").removeClass("is-invalid");
    $('.invalid-feedback').html('');
    $("#comments").css("height", "50px");
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        type   : 'get',
        url    : '/org/ajax/populateSchedulerForm/'+id,
        // data: {"_token": "{{ csrf_token() }}","id": id},
        data   :  {"id": id},
        success: function(response) {
            var valueToSelect = response['edit_scheduler_form'].content_temp_id;
            $("#content_temp_id").val(valueToSelect).change();
            var valueToSelect1 = response['edit_scheduler_form'].que_temp_id;
            $("#que_temp_id").val(valueToSelect1).change();
            $("#day_before_surgery").val(response['edit_scheduler_form'].day_before_surgery);
            $("#time_of_execution").val(response['edit_scheduler_form'].time_of_execution); 
            $("input[name='scheduler_type'][value='" + response['edit_scheduler_form'].scheduler_type + "']").prop("checked", true);
            $("input[name='template_type'][value='" + response['edit_scheduler_form'].template_type + "']").prop("checked", true);
            toggleTemplateFields();
            //$("#time_of_execution").val(response['edit_scheduler_form'].time_of_execution_converted);
            $("#comments").val(response['edit_scheduler_form'].comments);
        }
    });
});

$('body').on('click', '.change_scheduler_status_active', function () {
        var id = $(this).data('id');
        if(confirm("Are you sure you want to Deactive scheduler")){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type   : 'get',
                url    : '/org/schedulerActiveDeactive',
               // data: {"_token": "{{ csrf_token() }}","id": id},
                data   :  {"id": id},
                success: function(response) {
                    getSchedulerlisting();
                    var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>  Deactivated Successfully!</strong></div>';
                    // $("#success").html(txt);
                    $("#success").html(txt);
                    $("#success").show();
                    setTimeout(function () {
                        $("#success").hide();
                    }, 5000);
                }
            });
        }else{ return false;}
    });

    $('body').on('click', '.change_scheduler_status_deactive', function () {
        var id = $(this).data('id');
        if(confirm("Are you sure you want to Active scheduler")){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type   : 'get',
                url    : '/org/schedulerActiveDeactive',
               // data: {"_token": "{{ csrf_token() }}","id": id},
                data   :  {"id": id},
                success: function(response) {
                    getSchedulerlisting();
                    var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>  Activated Successfully!</strong></div>';
                    // $("#success").html(txt);
                    $("#success").html(txt);
                    $("#success").show();
                    setTimeout(function () {
                        $("#success").hide();
                    }, 5000);
                }
            });
        }else{ return false;}
    });

$(document).ready(function(){

    window.toggleTemplateFields = function () {
        if ($('#template_type_CT').is(':checked')) {
            $("#content_temp_id").closest('.form-group').show();
            $("#que_temp_id").closest('.form-group').hide();
        } else if ($('#template_type_DT').is(':checked')) {
            $("#que_temp_id").closest('.form-group').show();
            $("#content_temp_id").closest('.form-group').hide();
        } else {
            $("#content_temp_id").closest('.form-group').hide();
            $("#que_temp_id").closest('.form-group').hide();
        }
    }

    // Bind change event to radio buttons
    $("input[name='template_type']").change(toggleTemplateFields);

    // Initialize toggle on page load
    toggleTemplateFields();

    getSchedulerlisting();
    // scheduler.init();  
    $('#add_scheduler_form').on('submit', function(e) {
        e.preventDefault(); // Prevent the form from submitting via the browser
        $.ajax({
            type: 'POST',
            url: "{{ route('save.scheduler') }}",
            data: new FormData(this),
            contentType: false, 
            processData: false,
            success: function(response) { 
                    $('#add_scheduler_modal').modal('hide');
                    getSchedulerlisting();// Reload the DataTable to reflect new data
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">×  </button><strong> Data saved successfully!</strong></div>';
                        $("#success").html(txt);
                        $("#success").show();
                        setTimeout(function () {
                            $("#success").hide();
                        }, 5000);
            },
            error: function (request, status, error) {
                     if(request.responseJSON.errors.day_before_surgery){
                      $('[name="day_before_surgery"]').addClass("is-invalid");
                      $('[name="day_before_surgery"]').next(".invalid-feedback").html(request.responseJSON.errors.day_before_surgery);
                    }else{
                      $('[name="day_before_surgery"]').removeClass("is-invalid");
                      $('[name="day_before_surgery"]').next(".invalid-feedback").html('');
                    }
                    
                    if(request.responseJSON.errors.time_of_execution){
                      $('[name="time_of_execution"]').addClass("is-invalid");
                      $('[name="time_of_execution"]').next(".invalid-feedback").html(request.responseJSON.errors.time_of_execution);
                    }else{
                      $('[name="time_of_execution"]').removeClass("is-invalid");
                      $('[name="time_of_execution"]').next(".invalid-feedback").html('');
                    }
                    
                    if(request.responseJSON.errors.scheduler_type){
                      $('.scheduler_type_error').addClass("is-invalid");
                      $('.scheduler_type_error').html(request.responseJSON.errors.scheduler_type);
                      $('.scheduler_type_error').show();
                    }else{
                      $('.scheduler_type_error').removeClass("is-invalid");
                      $('.scheduler_type_error').html('');
                      $('.scheduler_type_error').hide();
                    }
                    
                    if(request.responseJSON.errors.comments){
                      $('.comments_error').addClass("is-invalid");
                      $('.comments_error').html(request.responseJSON.errors.comments);
                      $('.comments_error').show();
                    }else{
                      $('.comments_error').removeClass("is-invalid");
                      $('.comments_error').html('');
                      $('.comments_error').hide();
                    }
                    
                    if(request.responseJSON.errors.template_type){
                      $('.template_type_error').addClass("is-invalid");
                      $('.template_type_error').html(request.responseJSON.errors.template_type);
                      $('.template_type_error').show();
                    }else{
                      $('.template_type_error').removeClass("is-invalid");
                      $('.template_type_error').html('');
                      $('.template_type_error').hide();
                    }
                    
                    if(request.responseJSON.errors.content_temp_id){
                      $('[name="content_temp_id"]').addClass("is-invalid");
                      $('[name="content_temp_id"]').next(".invalid-feedback").html(request.responseJSON.errors.content_temp_id);
                    }else{
                      $('[name="content_temp_id"]').removeClass("is-invalid");
                      $('[name="content_temp_id"]').next(".invalid-feedback").html('');
                    }
                    
                    if(request.responseJSON.errors.que_temp_id){
                      $('[name="que_temp_id"]').addClass("is-invalid");
                      $('[name="que_temp_id"]').next(".invalid-feedback").html(request.responseJSON.errors.que_temp_id);
                    }else{
                      $('[name="que_temp_id"]').removeClass("is-invalid");
                      $('[name="que_temp_id"]').next(".invalid-feedback").html('');
                    }
                    
            }
        });
    });

    $('#content_temp_id, #que_temp_id').on('change', function(e){
        var template_id = $(this).val();
        var template_type =  $('input[name="template_type"]:checked').val(); //$(this).attr("name");
        if(template_type && template_id){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type   : 'post',
                url    : '/org/get-clinic-physician-surgery-by-template-id',
                // data: {"_token": "{{ csrf_token() }}","id": id},
                data   :  {"template_id": template_id, "template_type":template_type},
                success: function(response) {
                    let clinicNames = response.clinic.map(item => item.name).join(", ");
                    let physicianNames = response.physician.map(item => item.name).join(", ");
                    let surgeryNames = response.surgeries.map(item => item.name).join(", ");

                    let output = "";

                    if (clinicNames) {
                        output += `<span><strong>Clinics:</strong> ${clinicNames}</span><br/>`;
                    }
                    if (physicianNames) {
                        output += `<span><strong>Physicians:</strong> ${physicianNames}</span><br/>`;
                    }
                    if (surgeryNames) {
                        output += `<span><strong>Surgeries:</strong> ${surgeryNames}</span><br/>`;
                    }
                    if (output) {
                        $("#clinic_physician_surgeries").html(output).show(); // Show when data exists
                    } else {
                        $("#clinic_physician_surgeries").hide(); // Hide if empty
                    }

                    // $("#clinic_physician_surgeries").html(output || "<span>No data available</span>").show();
                },
                error: function(xhr, status, error) {
                    $("#clinic_physician_surgeries").html("<p>Error fetching data</p>");
                    console.error("AJAX Error:", error);
                }
            });
        }
    });
});   
 
</script>


@endsection

 
