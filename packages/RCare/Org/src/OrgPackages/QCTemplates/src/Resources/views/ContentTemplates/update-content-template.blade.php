@extends('Theme::layouts.master')
@section('page-css')
    <style>
        .content { height :150px!important};
        #mandatory_module {
            width: 32px !important;
            height: 32px !important;
            border: 1px solid #ced4da !important;
            color: #777 !important;
        }; 

    </style>
@endsection

@section('main-content')
<div class="breadcrusmb">
        <div class="row">
            <div class="col-md-10">
                <h4 class="card-title mb-3">Update Content Template</h4>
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
    <div class="separator-breadcrumb border-top"></div>
<div class="row mb-4">
    <div class="col-md-12 mb-4">
        <div class="card text-left">
            <div class="card-body">
                <div class="alert" style="display: none;">
                    <button type="button" class="close" data-dismiss="alert">x</button>
                    <strong class="user-msg"></strong><span id="text"></span>
                </div>
                <?php
                    // var_dump($data);
                    if($data->template_type_id) { 
                        $content = json_decode($data->content);
                    }
                ?>
                <!--   <form class="" method="post" action="{{ route('save-template') }}"> -->
                <form class="" method="post" action="" id="updatetemplate-form" name="updatetemplate-form" enctype="multipart/form-data"> 
                    @csrf
                    @hidden("edit",["id"=>"edit", "value"=>"edit"])
                    @hidden("temp_id",["id"=>"temp_id", "value"=>"$data->id"])
                    <div class="form-group">
                        <div class="row">                                
                                <div class="col-md-3 mb-3">
                                    <label for="clinic_select" class=""> Clinic </label>
                                    <select id="practices" name="practices" class="select2" multiple="multiple">
                                        <option value="0">Select All Clinic</option>
                                        <!-- Dynamically populate the rest of the options -->
                                        @foreach($practices as $practice)
                                            <option value="{{ $practice->id }}">{{ $practice->name }} {{ $practice->location }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="physician_select" class=""> Physician </label>
                                    <select id="provider" name="provider" class="select2" multiple="multiple">
                                        <option value="0">Select All Physician</option>
                                        <!-- Dynamically populate the rest of the options -->
                                        @foreach($Providers as $Provider)
                                            @if(optional($Provider->users_physician))
                                                <option value="{{ $Provider->id }}">
                                                    {{ $Provider->users_physician->f_name }} {{ $Provider->users_physician->l_name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="surgery_select" class=""> Surgery</label>
                                    <select id="surgery_name" name="surgery_name" class="select2" multiple="multiple">
                                        <option value="0">Select All Surgery</option>
                                        <!-- Dynamically populate the rest of the options -->
                                        @foreach($Medications as $Medication)
                                            <option value="{{ $Medication->id }}"> {{ $Medication->name }} </option>
                                        @endforeach
                                    </select>
                                </div>   
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class=""><span class="error">*</span> Content Title</label>
                                @text("content_title", ["id"=>"content_title", "value"=>"$data->content_title"])
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="mandorty_module" class=""> Mandatory Module </label> <br>
                                <input type="checkbox" id="mandatory_module" name="mandatory_module" value="1"
                                {{ isset($data->mandatory_module) && $data->mandatory_module == 1 ? 'checked' : '' }}>
                            </div> 

                            
                            <div class="col-md-6 form-group mb-3" style="display:none">
                                <label class=""><span class="error">*</span> Content Type</label>
                                @selectContentType("template_type",["id"=>"template_type"])
                                <div class="invalid-feedback"></div>
                                <div class="col-md-6 mb-3">
                                    <label for="questionnaire_link" class=""> Questionnaire Link <span class="error">*</span></label>
                                    @text("questionnaire_link", ["id"=>"questionnaire_link"])
                                </div>
                            </div>
                        </div>
                         
                    </div>
                    
                    <label><b>Content</b><span class="error">*</span></label>
                    <?php
                    $dataContent = $data->content;  // This should be your JSON string
                    $decodedData = json_decode($dataContent, true);
                    ?>
                    <textarea name="content" id="editor" class="form-control content" cols="120" rows="15"><?php echo isset($decodedData['message'])?$decodedData['message']:'';?></textarea>
                    <div id="editorError" class="invalid-feedback"></div>
                    <br>
                    
                    <div class="col-md-6 form-group mb-3 pro_image">  
                        <?php $base_url = strtolower(URL::to('/'));?> 
                            <label for="upload_docs">Upload PDF File (Max size: 10 MB)</label>
                             @file("pdf_file",["id" => "pdf_file"])
                        </div>
                        <a id="uploaded_pdf_name" href="{{ $base_url }}/uploaded-doc-file/{{ $data->file_upload_path }}" target="_blank">
                            {{ basename($data->file_upload_path) }}
                        </a> 
                        <input type="hidden" name="hidden_file_upload_path" id="hidden_file_upload_path" value="{{ $data->file_upload_path }}">
                    </div>
                    <strong class="pdfError-msg"></strong><span id="pdfError" style="color:red"></span>
                    <button type="button" name="edit" id="update" class="btn btn-info btn-lg btn-block">Update</button>
                </form>
            </div>
        </div>
    </div>  
</div>             
@endsection
@section('page-js')
<script>		
    var editor = $("#editor").val(); //CKEDITOR.instances['editor'].getData();
    $('#pdf_file').change(function() {
        // Clear the existing PDF file link and hidden file path
        $('#uploaded_pdf_name').text('').attr('href', '#'); // Remove link text and URL
        $('#hidden_file_upload_path').val(''); // Clear the hidden input
    });
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Fetch from meta tag
        }
    });

    $('#update').click(function(e){
            e.preventDefault(); // Prevent form submission to avoid page refresh
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html(''); 
            $("#preloader").show(); 
            var formData = new FormData($('#updatetemplate-form')[0]); // Get form data
            formData.append('editorData', editor); // Append CKEditor content manually

            var pathArray = window.location.pathname.split('/');
            var url = window.location.protocol + "//" + window.location.host + "/" + pathArray[1] + "/save-template";
            var module_id = '{{ getPageModuleName() }}';
            var sub_module = $("#sub_module").val();
            var content_title = $("#content_title").val();
            var editor = $("#editor").val();     
            var hidden_file_upload_path =$("#hidden_file_upload_path").val();
            if (sub_module == "Select Sub Module") {
                sub_module = "";
            }
            formData.append('module', module_id);
            formData.append('sub_module', sub_module);
            formData.append('content_title', content_title);
            formData.append('content', editor);

            var selectedPractices = [];
            $('#practices option:selected').each(function() {
                selectedPractices.push($(this).val());
            });

            // Check if "Select All Clinics" (value=0) is selected
            if (selectedPractices.includes('0')) {
                // If "Select All Clinics" is selected, set the value to 0
                selectedPractices = ['0'];
            }

            var selectedProvider = [];
            $('#provider option:selected').each(function() {
                selectedProvider.push($(this).val());
            });

            var selectedSurgery = [];
            $('#surgery_name option:selected').each(function() {
                selectedSurgery.push($(this).val());
            });

            // Append the array to FormData
            formData.append("practice_id", selectedPractices);
            formData.append("provider_id", selectedProvider);
            formData.append("surgery_id", selectedSurgery);

            // Handle file upload
            var pdfFile = $('#pdf_file')[0].files[0]; // Assuming you have an input field with id `pdf_file`
            if (pdfFile) {
                formData.append('pdf_file', pdfFile); // Append PDF file to formData
            }else{
                formData.append('pdfFile',hidden_file_upload_path);
            }
            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                processData: false, // Important to tell jQuery not to process data
                contentType: false, // Important to tell jQuery not to set contentType
                success: function(response) {
                    if ($.trim(response) == 'success') {
                        $(".alert").removeClass('alert-danger');
                        $(".alert").addClass('alert-success');
                        $(".user-msg").text("Template saved successfully!");
                        $(".alert").show();
                        $('#updatetemplate-form')[0].reset();
                        // // CKEDITOR.instances['editor'].setData(''); // Reset CKEditor content
                        $("#preloader").hide(); 
                        var redirect_url = "{{ route('patients-content-template') }}"; ; // Adjust based on your redirect URL
                        window.location = redirect_url;
                    }
                },
                error: function (request) {
                    $("#preloader").hide(); 
                    console.log(request.responseJSON.errors);
                    var errors = request.responseJSON.errors;
                    // var error = request.responseJSON.error;
 
                    // General error handler for form fields
                    $.each(errors, function(key, value) {
                        var field = $('[name="' + key + '"]');
                        field.addClass('is-invalid').next(".invalid-feedback").html(value[0]);
                    });

                    // if(request.responseJSON.message){// Handle other errors (content_title, template_type, etc.) here
                    //     $(".alert").addClass('alert-danger');
                    //     $(".user-msg").text("Please fill all required fields!");
                    //     $(".alert").show();
                    // }
    
                }
            });
        });


    $("#template_type").change(function(){ 
        var selected = $(this).val();
        if(selected != 1){
            $('#from').hide();
            $('#sub').hide();
        };
        if(selected == 1){
            $('#from').show();
            $('#sub').show();
        }
    });

    
    // function fetchProviders(selectedPractices) {
    //     return new $.Deferred(function(defer) {
    //         $.ajax({
    //             url: "{{ url('/org/get-practices-provider') }}",
    //             type: "POST",
    //             data: {
    //                 practice_ids: selectedPractices,
    //                 _token: "{{ csrf_token() }}",
    //             },
    //             success: function (data) { 

    //                 var providerDropdown = $('#provider');
    //                 providerDropdown.empty();
    //                 providerDropdown.append('<option value="0">Select all Physicians</option>');

    //                 $.each(data, function (index, provider) {
    //                     if (provider.users_physician === null) {
    //                         console.log("Skipping provider due to null users_physician:", provider);
    //                         return true; // Continue to the next iteration
    //                     }

    //                     // console.log("Adding provider:", provider);  
    //                     providerDropdown.append('<option value="' + provider.id + '">' + provider.users_physician.f_name + ' ' + provider.users_physician.l_name + '</option>');
    //                 });

    //                 providerDropdown.select2();
    //                 providerDropdown.trigger('change');
                    
    //                 defer.resolve(); 
    //             },
    //             error: function (error) {
    //                 defer.reject(error);  
    //             }
    //         });
    //     }).promise();  
    // }

    function fetchProviders(selectedPractices) {
        return new $.Deferred(function(defer) {
            $.ajax({
                url: "{{ url('/org/get-practices-provider') }}",
                type: "POST",
                data: {
                    practice_ids: selectedPractices,
                    _token: "{{ csrf_token() }}",
                },
                success: function (data) { 
                    var providerDropdown = $('#provider');

                    // Store previously selected values
                    var previouslySelected = providerDropdown.val() || [];

                    providerDropdown.empty();
                    providerDropdown.append('<option value="0">Select all Physicians</option>');

                    $.each(data, function (index, provider) {
                        if (provider.users_physician === null) {
                            console.log("Skipping provider due to null users_physician:", provider);
                            return true; // Continue to the next iteration
                        }

                        providerDropdown.append(
                            '<option value="' + provider.id + '">' + provider.users_physician.f_name + ' ' + provider.users_physician.l_name + '</option>'
                        );
                    });

                    // Reapply previous selections
                    providerDropdown.val(previouslySelected);

                    providerDropdown.select2();
                    providerDropdown.trigger('change');
                    
                    defer.resolve(); 
                },
                error: function (error) {
                    defer.reject(error);  
                }
            });
        }).promise();  
    }
    function fetchSurgery(selectedPractices,selectedProvider) {
        return new $.Deferred(function(defer) {

            $.ajax({
                url: "{{ url('/org/get-providers-surgery') }}",
                type: "POST",
                data: {
                    practice_ids: selectedPractices,
                    provider_ids: selectedProvider,
                    _token: "{{ csrf_token() }}",
                },
                success: function (data) {
                    var surgeryDropdown = $('#surgery_name');
                    surgeryDropdown.empty(); // Clear existing options
                    surgeryDropdown.append('<option value="0">Select all Surgery</option>');

                    // Only add surgeries if data is not empty
                    if (data && data.length > 0) {
                        $.each(data, function (index, surgery) {
                            surgeryDropdown.append('<option value="' + surgery.id + '">' + surgery.name + '</option>');
                        });
                    } else {
                        surgeryDropdown.append('<option value="0">No surgeries available</option>');
                    }

                    // Initialize select2 after populating options
                    surgeryDropdown.select2();
                    surgeryDropdown.trigger('change');

                    // Only resolve the deferred if data is actually populated
                    if (data && data.length > 0) {
                        defer.resolve();
                    } else {
                        defer.reject("No surgeries available");
                    }
                },
                error: function (error) {
                    defer.reject(error);
                }
            });
        }).promise();
    }




    $(document).ready(function(){
        var selectedPractices = <?php echo json_encode($clinc); ?>;
        var selectedProvider = <?php echo json_encode($physician); ?>;
        var selectedSurgery = <?php echo json_encode($surgery); ?>;

        console.log("selectedPractices",selectedPractices);
            console.log("selectedProvider",selectedProvider);
            console.log("selectedSurgery",selectedSurgery);
        // console.log("Selected Practices:", selectedPractices);
        // console.log("Selected Provider:", selectedProvider);
        // console.log("Selected Surgery:", selectedSurgery);
        
        $("#practices").val(selectedPractices).trigger('change').select2();
        $("#provider").val(selectedProvider).trigger('change').select2();
        $("#surgery_name").val(selectedSurgery).trigger('change').select2();
        // Fetch providers first, then fetch surgeries after
        if (selectedPractices && selectedPractices.length > 0) {
            fetchProviders(selectedPractices).then(function() {
                console.log("Providers fetched successfully.");
                // Once providers are fetched, set the values
                $("#provider").val(selectedProvider).trigger('change');
            }).catch(function(error) {
                console.error("Error fetching providers:", error);
            });
        }
        $("#provider").select2();

        var module_id = <?php echo ($data->module_id!='' && $data->module_id != null) ? $data->module_id : '0'; ?>;
        var submodule_id = <?php echo ($data->component_id!='' && $data->component_id != null) ? $data->component_id : '0'; ?>;
        var stage_id = <?php echo ($data->stage_id!='' && $data->stage_id != null) ? $data->stage_id : '0'; ?>;
        var stage_code = <?php echo ($data->stage_code!='' && $data->stage_code != null) ? $data->stage_code : '0'; ?>;
        var template_type = <?php echo ($data->template_type_id!='' && $data->template_type_id != null) ? $data->template_type_id : '0'; ?>;
        var device_id = <?php echo ($data->device_id!='' && $data->device_id != null) ? $data->device_id : '0'; ?>;
        // var hidden_file_upload_path = <?php //echo ($data->file_upload_path!='' && $data->file_upload_path != null) ? $data->file_upload_path : 'null'; ?>; 
        // alert(hidden_file_upload_path);

        $('#module').val(module_id);
        $('#template_type').val(template_type);
        $('#devices').val(device_id);
        $('#template_type').val(2).trigger('change');   
        
        if(template_type != 1){
            $('#from').hide();
            $('#sub').hide();
        };
        if(template_type == 1){
            $('#from').show();
            $('#sub').show();
        }
        // pdf print 
        $('#content-printpdf').click(function(){
            var id=$('#temp_id').val();
            var url = window.location.pathname;
            var secondLevelLocation = url.split('/').reverse()[2];
            if(secondLevelLocation == 'rpm') {
                window.open('/rpm/print-content-template/'+id, '_blank');
            } else if(secondLevelLocation == 'ccm'){
                window.open('/ccm/print-content-template/'+id, '_blank');
            } else if(secondLevelLocation == 'patients'){
                window.open('/patients/print-content-template/'+id, '_blank');
            }
            // window.open('/ccm/print-content-template/'+id, '_blank');
        });

        // $('#practices').on('change', function () {
        //     var selectedPractices = $(this).val(); 
        //     if (selectedPractices.length > 0) {
        //         fetchProviders(selectedPractices).then(function() {
        //             console.log("Providers fetched successfully.");
        //             // Reset the provider dropdown and trigger change for surgeries
        //             // $("#provider").val(null).trigger('change');
        //             // $("#surgery_name").val(null).trigger('change');  // Reset surgery dropdown
        //         }).catch(function(error) {
        //             console.error("Error fetching providers:", error);
        //         });
        //     }
        // });

        $('#practices').on('change', function () {
            var selectedPractices = $(this).val(); 
            var selectedProvider = $('#provider').val(); 
            if (selectedPractices.length > 0) {
                fetchProviders(selectedPractices,selectedProvider).then(function() {
                    console.log("Providers fetched successfully.");
                }).catch(function(error) {
                    console.error("Error fetching providers:", error);
                });
                fetchSurgery(selectedPractices,selectedProvider).then(function() {
                    console.log("Surgeries fetched successfully.");
                    // $("#surgery_name").val(null).trigger('change');
                    $("#surgery_name").val(selectedSurgery).trigger('change');  

                }).catch(function(error) {
                    console.error("Error fetching surgeries:", error);
                });
            }
        });

        $('#provider').on('change', function () {
            var selectedPractices = $('#practices').val();
            var selectedProvider = $(this).val(); 
            console.log("Selected Provider:", selectedProvider);  
            if (selectedProvider && selectedProvider.length > 0) {
                fetchSurgery(selectedPractices,selectedProvider).then(function() {
                    console.log("Surgeries fetched successfully.");
                    // $("#surgery_name").val(null).trigger('change');
                    $("#surgery_name").val(selectedSurgery).trigger('change');  

                }).catch(function(error) {
                    console.error("Error fetching surgeries:", error);
                });
            }
        });



    });
</script>
@endsection