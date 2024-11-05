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
                        
                        <label><h1>Content</h1> <span class="error">*</span></label>
                        <textarea name="content" id="editor" class="form-control content" cols="120" rows="15"></textarea>
                        <div id="editorError" class="invalid-feedback"></div>
                        <br>
                         
                        <div class="col-md-6 form-group mb-3 pro_image"> 
                            <label for="upload_docs">Upload File</label>
                            <input type="file" name="pdf_file" id="pdf_file"  accept="application/pdf"/>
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
       // CKEDITOR.replace( 'editor');
    // $('#save-template').click(function(e) {
    //         e.preventDefault(); // Prevent form submission to avoid page refresh
    //         var formdata = $('#saveccmtemplate-form').serialize();
    //         var editor = $("#editor").val();
    //         var pathArray = window.location.pathname.split('/');
    //         var url = window.location.protocol + "//" + window.location.host + "/" + pathArray[1] + "/save-template";
    //         var module_id = '{{ getPageModuleName() }}';
    //         var sub_module = $("#sub_module").val();
    //         var pdfFile = $('#pdf_file')[0].files[0];
            
    //         if(sub_module == "Select Sub Module") {
    //             sub_module = "";
    //         }
    //         if (pdfFile) {
    //             pdfFile = $('#pdf_file')[0].files[0];
    //         }
            
    //         var data = $('#saveccmtemplate-form').serialize() + "&editorData=" + editor + "&module=" + module_id + "&sub_module=" + sub_module;
    //         var csrf_token = $('meta[name="csrf-token"]').attr('content');
            
    //         $.ajax({
    //             type: 'POST',
    //             url: url,
    //             data: data,
    //             processData: false, // Important to tell jQuery not to process data
    //             contentType: false, // Important to tell jQuery not to set contentType
    //             headers: {
    //                 'X-CSRF-TOKEN': csrf_token
    //             },
    //             success: function(response) {
    //                 if($.trim(response) == 'success') {
    //                     $(".alert").removeClass('alert-danger').addClass('alert-success').show();
    //                     $(".user-msg").text("Template data added successfully!");
    //                     $('#saveccmtemplate-form')[0].reset();
    //                     $('#editorError').hide();
    //                     // Redirect logic
    //                     var redirect_url = "{{ route('ccm-content-template') }}"; // Adjust as needed
    //                     window.location = redirect_url;
    //                 }
    //             },
    //             error: function (request) {
    //                 var errors = request.responseJSON.errors;

    //                 // General error handler for form fields
    //                 $.each(errors, function(key, value) {
    //                     var field = $('[name="' + key + '"]');
    //                     field.addClass('is-invalid').next(".invalid-feedback").html(value[0]);
    //                 });

    //                 if (errors.editorData) {
    //                     $('#editorError').html("Content field is required").show();
    //                 } else {
    //                     $('#editorError').hide();
    //                 }
    //                     if (errors.editorData.pdf_file) {
    //                         $('#pdfError').html(errors.editorData.pdf_file);
    //                         $('#pdfError').show();
    //                     } else {
    //                         $('#pdfError').hide();
    //                     }


    //                 $(".alert").addClass('alert-danger').show();
    //                 $(".user-msg").text("Please fill all Mandatory Fields!");

    //                 // Scroll to top
    //                 $(window).scrollTop($(".main-content").offset().top);
    //             }
    //         });
            
    //         return false;
    // });

    $('#save-template').click(function(e) {
            e.preventDefault(); // Prevent form submission to avoid page refresh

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
            var pdfFile = $('#pdf_file')[0].files[0]; // Assuming you have an input field with id `pdf_file`
            if (pdfFile) {
                formData.append('pdf_file', pdfFile); // Append PDF file to formData
            }
            
            // Ensure CSRF token is included
            var csrf_token = $('meta[name="csrf-token"]').attr('content');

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
                        // Redirect logic
                        var redirect_url = "{{ route('patients-content-template') }}"; // Adjust as needed
                        window.location = redirect_url;
                    }
                },
                error: function (request) {
                    var errors = request.responseJSON.errors;
 
                    // General error handler for form fields
                    $.each(errors, function(key, value) {
                        var field = $('[name="' + key + '"]');
                        field.addClass('is-invalid').next(".invalid-feedback").html(value[0]);
                    });

                    if (errors.editorData) {
                        $('#editorError').html("field is required").show();
                        $('#editorError').css('display', 'block');
                    } else {
                        $('#editorError').hide();
                    }

                    if (errors.pdf_file) {
                        $('#pdfError').html(errors.pdf_file[0]).show();
                    } else {
                        $('#pdfError').hide();
                    }

                    $(".alert").addClass('alert-danger').show();
                    $(".user-msg").text("Please fill all Mandatory Fields!");

                    // Scroll to top
                    $(window).scrollTop($(".main-content").offset().top);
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
            //util.updateSubModuleList(parseInt(module_id), $("#sub_module"));
            //util.getToDoListData(0, {{getPageModuleName()}});
        });
    </script>
@endsection