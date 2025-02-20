@extends('Theme::layouts.master')
@section('page-css')
    <!--script src="https://cdn.ckeditor.com/4.8.0/full-all/ckeditor.js"></script-->
    <style>
        .content { height :150px!important};
    </style>
@endsection

@section('main-content')
    <div class="breadcrusmb">
        <div class="row">
            <div class="col-md-10">
                <h4 class="card-title mb-3">Add Content Template</h4>
            </div>
            <div class="col-md-1">
                <?php 
                    $module_name = \Request::segment(1);
                    if($module_name == 'rpm') {
                ?>
                        <a class="btn btn-success btn-sm" href="{{ route("rpm-content-template") }}" >Content Template</a>
                <?php
                    } else if($module_name == 'ccm') {
                ?>
                        <a class="btn btn-success btn-sm " href="{{ route("ccm-content-template") }}" >Content Template</a>
                <?php  
                    } else if($module_name == 'patients') {
                ?>
                        <a class="btn btn-success btn-sm " href="{{ route("patients-content-template") }}" >Content Template</a>
                <?php  
                    }
                ?>
            </div> 
        </div>
        <!-- ss -->             
    </div>
    <div class="separator-breadcrumb border-top" id="app"></div>
    <div class="row mb-4">
        <div class="col-md-12 mb-4">
            <div class="card text-left">
                <div class="card-body">
                    <div class="alert" style="display: none;">
                        <button type="button" class="close" data-dismiss="alert">x</button>
                        <strong class="user-msg"></strong><span id="text"></span>
                    </div>
                    <!-- <form class="" method="post" action="{{-- route('save-template') --}}">  -->
                    <form class="" method="post" action="{{-- route('save-template') --}}" name="saveccmtemplate-form" id="saveccmtemplate-form" enctype="multipart/form-data"> 
                    <!-- <form action="{{ route("save-template") }}" method="post" name="add_ccm_content_template_form"> -->
                        {{ csrf_field() }}
                        @hidden("add",["id"=>"add", "value"=>"add"])
                        <div class="form-group">
                         
                            <div class="row">                                
                                <div class="col-md-3 mb-3">
                                    <label for="clinic_select" class=""> Clinic </label>
                                    @selectpracticesmulti("practice_id",["id"=>"practices", "class"=>"select2","multiple"=>"multiple"]) 
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="physician_select" class=""> Physician </label>
                                    @selectpcpprovidermulti("provider_id",["id"=>"provider", "class"=>"select2","multiple"=>"multiple"])
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="surgery_select" class=""> Surgery</label>
                                    @selectsurgerymulti("surgery_id",["id"=>"surgery_name", "class"=>"select2","multiple"=>"multiple"])
                                </div>   
                            </div>

                            <div class="row">                                
                                <div class="col-md-6 mb-3">
                                    <label for="content_title" class=""> Content Title <span class="error">*</span></label>
                                         @text("content_title", ["id"=>"content_title"])
                                </div> 

                                <div class="col-md-6 mb-3" style="display:none">
                                    <label class=""> Content Type <span class="error">*</span></label>
                                        @selectContentType("template_type",["id"=>"template_type"])
                                     </div>  
                                </div>
                                
                               <div class="row" style="display:none">  
                                <div class="col-md-6 mb-3">
                                    <label for="questionnaire_link" class=""> Questionnaire Link <span class="error">*</span></label>
                                         @text("questionnaire_link", ["id"=>"questionnaire_link"])
                                </div> 

                                <div class="col-md-6 mb-3">
                                    <label for="loginuser" class="">Module <span class="error">*</span></label>
                                    @selectMasterModule("module",["id"=>"module", "disabled"=>"disabled"])  
                                     </div> 
                                
                                <div class="col-md-6 mb-3">
                                    <label for="loginuser" class=""> Sub Module <span class="error">*</span></label>
                                    @select("Sub Module", "sub_module", [], ["id" => "sub_module",])
                                     </div> 
                                    </div>
                               <div class="row" style="display:none"> 
                                <div class="col-md-6 mb-3">
                                    <label>Stage</label>                                 
                                    @select("Stage", "stages", [], ["id" => "stages","value" =>"0"])
                                </div>  
                                
                                <div class="col-md-6 mb-3">
                                    <label>Step</label>                                    
                                    @select("Step", "stage_code", [], ["id" => "stage_code","value" =>"0"])
                                 </div>
                                </div>
                               <div class="row"> 
                                <div class="col-md-6 mb-3" id="from">
                                    <label> From <span class="error">*</span></label>
                                    @text("from", ["id" => "from", "placeholder" => "Enter Email Id"])
                                </div> 
                                <div class="col-md-6 mb-3" id="sub">
                                    <label> Subject <span class="error">*</span></label>
                                    @text("subject", ["id" => "subject", "placeholder" => "Enter Subject"])
                                </div>  
                            </div>
                        </div>  
                        
                        <label><b>Content</b><span class="error">*</span></label>
                        <textarea name="content" id="editor" class="form-control content" cols="120" rows="15"></textarea>
                        <div id="editorError" class="invalid-feedback"></div>
                        <br>
                         
                        <div class="col-md-6 form-group mb-3 pro_image"> 
                            <label for="upload_docs">Upload PDF File (Max size: 10 MB)</label>
                             @file("pdf_file",["id" => "pdf_file"])
                        </div>
                        <button type="button" id="save-template" class="btn btn-info btn-lg btn-block">Save</button> 
                    </form>
                </div>
            </div>
        </div>
    </div>             
@endsection
@section('page-js')
    <script>
   
        $('#save-template').click(function(e) {
            e.preventDefault(); // Prevent form submission to avoid page refresh
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html(''); 
            $("#preloader").show();
            // Create a new FormData object for file upload support
            var formData = new FormData($('#saveccmtemplate-form')[0]);
            var editor = $("#editor").val();
            var pathArray = window.location.pathname.split('/');
            var url = window.location.protocol + "//" + window.location.host + "/" + pathArray[1] + "/save-template";
            var module_id = '{{ getPageModuleName() }}';
            var sub_module = $("#sub_module").val();

            // Append additional data to FormData
            formData.append("editorData", editor);
            formData.append("module", module_id);
            formData.append("sub_module", sub_module);

            var selectedPractices = [];
            $('#practices option:selected').each(function() {
                selectedPractices.push($(this).val());
            });

            // Check if "Select All Clinics" (value=0) is selected
            if (selectedPractices.includes('0')) {
                // If "Select All Clinics" is selected, set the value to 0
                selectedPractices = ['0'];
            }

            var selectedprovider = [];
            $('#provider option:selected').each(function() {
                selectedprovider.push($(this).val());
            });

            var selectedsurgery = [];
            $('#surgery_name option:selected').each(function() {
                selectedsurgery.push($(this).val());
            });

            // Append the array to FormData
            formData.append("practice_id", selectedPractices);
            formData.append("provider_id", selectedprovider);
            formData.append("surgery_id", selectedsurgery);

            var pdfFile = $('#pdf_file')[0].files[0]; // Assuming you have an input field with id `pdf_file`
            if (pdfFile) {
                formData.append('pdf_file', pdfFile); // Append PDF file to formData
            }
            
            // Ensure CSRF token is included
            var csrf_token = $('meta[name="csrf-token"]').attr('content');
            console.log(formData);
            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                processData: false, // Important to tell jQuery not to process data
                contentType: false, // Important to tell jQuery not to set contentType
                headers: {
                    'X-CSRF-TOKEN': csrf_token
                },
                success: function(response) {
                    if ($.trim(response) == 'success') {
                        $(".alert").removeClass('alert-danger').addClass('alert-success').show();
                        $(".user-msg").text("Template data added successfully!");
                        $('#saveccmtemplate-form')[0].reset();
                        $('#editorError').hide(); 
                        $("#preloader").hide(); 
                        // Redirect logic
                        var redirect_url = "{{ route('patients-content-template') }}"; // Adjust as needed
                        window.location = redirect_url;
                    }
                },
                error: function (request) {
                    console.log(request.responseJSON.errors);
                    var errors = request.responseJSON.errors;
                    // var error = request.responseJSON.error; 
 
                    // General error handler for form fields
                    $.each(errors, function(key, value) {
                        var field = $('[name="' + key + '"]');
                        field.addClass('is-invalid').next(".invalid-feedback").html(value[0]);
                    });

                    // // if (errors) {
                    // //     $('#editorError').html("field is required").show();
                    // //     $('#editorError').css('display', 'block');
                    // // } else {
                    // //     $('#editorError').hide();
                    // // }

                    // // if (error) {
                    // //     $('#pdfError').html(request.responseJSON.error);
                    // //         $('#pdfError').show();
                    // //     } else {
                    // //         $('#pdfError').hide();
                    // //     }

                    // $(".alert").addClass('alert-danger').show();
                    // $(".user-msg").text("Please fill all Mandatory Fields!");

                    // Scroll to top
                    $(window).scrollTop($(".main-content").offset().top);
                    $("#preloader").hide();
                }
            });

            return false;
        });

        $("[name='module']").on("change", function () { 
            util.updateSubModuleList(parseInt($(this).val()), $("#sub_module"));
        });

        $("[name='sub_module']").on("change", function () {
            util.updateStageList(parseInt($(this).val()), $("#stages"));
        });

        $("[name='stages']").on("change", function () {
            util.updateStageCodeList(parseInt($(this).val()), $("#stage_code"));
        });

        $(document).ready(function(){
            $('#from').hide();
            $('#sub').hide();
            $(template_type).change(function(){ 
                var selected = $('#template_type').val();
                if(selected != 1){
                    $('#from').hide();
                    $('#sub').hide();
                }
                if(selected == 1){
                    $('#from').show();
                    $('#sub').show();
                }
            });
            $('#template_type').val(2).trigger('change');
            var module_id    = '{{ getPageModuleName() }}';
            $("#module").val(module_id);

            $('#practices').on('change', function () {
                var selectedPractices = $(this).val(); // Get selected practice IDs
                $.ajax({
                    url: "{{ url('/org/get-practices-provider') }}",
                    type: "POST",
                    data: {
                        practice_ids: selectedPractices,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        var providerDropdown = $('#provider');
                        providerDropdown.empty(); // Clear existing options

                        providerDropdown.append('<option value="0">Select all Physicians</option>');

                        $.each(data, function (index, provider) {
                            providerDropdown.append('<option value="' + provider.users_physician.id + '">' + provider.users_physician.f_name + ' ' + provider.users_physician.l_name + '</option>');
                        });

                        providerDropdown.trigger('change'); // Refresh select2 if needed
                    }
                });
            });

            $('#provider').on('change', function () {
                var selectedProvider = $(this).val(); // Get selected practice IDs
                if(selectedProvider){
                $.ajax({
                    url: "{{ url('/org/get-providers-surgery') }}",
                    type: "POST",
                    data: {
                        provider_ids: selectedProvider,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        var surgeryDropdown = $('#surgery_name');
                        surgeryDropdown.empty(); // Clear existing options

                        surgeryDropdown.append('<option value="0">Select all Surgery</option>');

                        $.each(data, function (index, surgery) {
                            surgeryDropdown.append('<option value="' + surgery.id + '">' + surgery.name  + '</option>');
                        });

                        surgeryDropdown.trigger('change'); // Refresh select2 if needed
                    }
                });
                }
            });
        });
    </script>
@endsection