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
                                        <i class="nav-icon color-icon i-Telephone mr-1"></i>Physicians</a> 
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="provider-speciality-icon-tab" data-toggle="tab" href="#provider-speciality" role="tab" aria-controls="provider-speciality" aria-selected="false">
                                        <i class="nav-icon color-icon i-Home1 mr-1"></i>Specialities</a>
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
@endsection
@section('page-js')
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script type="text/javascript"> 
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
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];
        var table = util.renderDataTable('providerList', "{{ route('org_providers_list') }}", columns, "{{ asset('') }}");   
    };


    var renderSpecialityTable =  function() {
        var columns=[
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'speciality', name: 'speciality'},    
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
