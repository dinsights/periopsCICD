@extends('Theme::layouts_2.to-do-master')
@section('main-content')

<!-- Bootstrap Select CSS -->
<style>
  .wrapper {
    position: relative;
    width: 250px;
  }
  .toggle-next {
    width: 100%;
    cursor: pointer;
  }
  .checkboxes {
    display: none; /* hide by default */
    position: absolute;
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    max-height: 200px;
    overflow-y: auto;
    padding: 10px;
    box-sizing: border-box;
    z-index: 10;
    border-radius: 4px;
  }
  .checkboxes.show {
    display: block;
  }
  .checkboxes label {
    display: block;
    cursor: pointer;
    user-select: none;
    margin-bottom: 5px;
  }
</style>

<div class="row mb-4" id="call-sub-steps">
    <div class="col-md-12">
        <div class="card12">
            <div class="row ">
                <div class="col-md-12 ">
                    <div class="card text-left">
                        <div class="card-body">
                            <!-- <h4 class="card-title mb-3">Physician</h4> -->
                            <ul class="nav nav-tabs" id="myIconTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="vendor-icon-tab" data-toggle="tab" href="#vendor" role="tab" aria-controls="vendor" aria-selected="true">
                                        <i class="nav-icon color-icon i-Telephone mr-1"></i>Vendors</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="vendor-speciality-icon-tab" data-toggle="tab" href="#vendor-speciality" role="tab" aria-controls="vendor-speciality" aria-selected="false">
                                        <i class="nav-icon color-icon i-Home1 mr-1"></i>Services</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myIconTabContent">
                                <div class="tab-pane show active" id="vendor" role="tabpanel" aria-labelledby="vendor-icon-tab">
                                    @include('Vendors::vendor-list')
                                </div>

                                <div class="tab-pane " id="vendor-speciality" role="tabpanel" aria-labelledby="vendor-speciality-icon-tab">
                                    @include('Vendors::vendor-services-list')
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
    var renderProvidersTable = function() {
        var columns = [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },
            {
                data: 'name',
                name: 'name'
            },
            {
                data: 'practices',
                name: 'practices'
            },
            {
                data: 'speciality',
                name: 'speciality'
            },
            {
                data: 'number',
                name: 'number'
            },
            {
                data: 'email',
                name: 'email'
            },
            {
                data: 'created_by_name',
                name: 'created_by_name'
            },
            {
                data: 'updated_at',
                type: 'date-dd-mm-yyyy h:i:s',
                name: 'updated_at',
                "render": function(value) {
                    if (value === null) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ];
        var table = util.renderDataTable('providerList', "{{ route('org_providers_list') }}", columns, "{{ asset('') }}");
    };


    var renderSpecialityTable = function() {
        var columns = [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },
            {
                data: 'speciality',
                name: 'speciality'
            },
            {
                data: 'users.f_name',
                name: 'users.f_name',
                render: function(data, type, full, meta) {
                    if (data != '' && data != 'NULL' && data != undefined) {
                        return data + ' ' + full.users.l_name;
                    } else {
                        return '';
                    }
                }
            },
            {
                data: 'updated_at',
                name: 'updated_at'
            },
            {
                data: 'updated_at',
                name: 'updated_at'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ];
        var table = util.renderDataTable('SpecialityList', "{{ route('org_providers_speciality_list') }}", columns, "{{ asset('') }}");
    };

    function refreshProviderDropdown(dropdownIds) {
        console.log(dropdownIds);
        $.ajax({
            url: '/org/get-specialities', // Replace with your actual route
            type: 'GET',
            success: function(data) {
                var $dropdown = $('#' + dropdownIds);
                $dropdown.empty(); // Clear existing options
                $dropdown.append('<option value="">Select  Speciality</option>'); // Default option

                $.each(data, function(index, soeciality) {
                    console.log(soeciality); // Debugging each object
                    $dropdown.append('<option value="' + soeciality.id + '">' + soeciality.speciality + '</option>');
                });
            },
            error: function() {
                console.error("Error fetching updated Speciality.");
            }
        });
    }


    function loadVendorServices(vendorName) {
        document.getElementById('vendorServicesTitle').innerText = vendorName + ' - Services';

        const mockServices = [{
                name: "CBC Test",
                cpt: "85025",
                devices: "Test device1,Test devices2",
                // category: "Pathology"
            },
            {
                name: "Urinalysis",
                cpt: "81003",
                devices: "Test device,Test Device1",
                // category: "Lab"
            }
        ];

        const tableBody = document.getElementById('vendorServicesTable');
        tableBody.innerHTML = "";

        mockServices.forEach(service => {
            const row = `<tr>
          <td>${service.name}</td>
          <td>${service.cpt}</td>
          <td>${service.devices}</td>
        </tr>`;
            tableBody.insertAdjacentHTML('beforeend', row);
        });
    }

    // Toggle dropdown on button click multi select start
        const toggleBtn = document.querySelector('.toggle-next');
        const checkboxesDiv = document.querySelector('.checkboxes');

        toggleBtn.addEventListener('click', () => {
            checkboxesDiv.classList.toggle('show');
        });

        // Optional: Close dropdown if clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.wrapper')) {
            checkboxesDiv.classList.remove('show');
            }
        });
    //multi select end
        
    var servicecount = 0;

        function additionalService(formsObj) {
            var formName = $(formsObj).closest(":has(form)").find('form').attr('name');
            servicecount++;
            var html = `
            <div class="row btn_remove mb-2" id="btn_removeService_${servicecount}">
                <div class="col-md-4 form-group mb-3">
                    <label for="service_name_${servicecount}">Service Name<span class='error'>*</span></label>
                    <select id="service_name_${servicecount}" name="service_name[]" class="form-select custom-select show-tick">
                        <option value="">Select Service</option>
                        <option value ="1">Home health</option>
                        <option value ="2">Physical therapy</option> 
                        <option value ="3">DME</option>
                        <!-- {{--@foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach--}} -->
                        
                    </select>
                </div>
                <div class="col-md-4 form-group mb-3">
                    <label for="cpt_code_${servicecount}">CPT Code<span class='error'>*</span></label>
                    <input type="text" name="cpt_code[]" id="cpt_code_${servicecount}" class="form-control" />
                </div>

                <div class="col-md-4 form-group mb-3">
                    <label for="devices_${servicecount}">Select Devices</label><span class='error'>*</span>
                    <div class="wrapper">
                        <button class="form-control toggle-next ellipsis" type="button">Select Devices</button>
                        <div class="checkboxes" id="devices_${servicecount}" style="display:none;">
                            <div class="inner-wrap">
                                <label>
                                    <input type="checkbox" value="1" name="devices_${servicecount}[]" />
                                    <span>Test device 1 </span>
                                </label>
                                <label>
                                    <input type="checkbox" value="2" name="devices_${servicecount}[]" />
                                    <span>Test device 2 </span>
                                </label>
                                <label>
                                    <input type="checkbox" value="3" name="devices_${servicecount}[]" />
                                    <span>Test device 3 </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm removeServiceBtn" onclick="$('#btn_removeService_${servicecount}').remove();" title="Remove Service">
                        <i class="i-Remove"></i>
                    </button>
                </div>
            </div>
            `;

            $("form[name='" + formName + "'] #append_services").append(html);

            // Attach toggle handler for the newly appended block
            var newBlock = $("#btn_removeService_" + servicecount);
            newBlock.find('.toggle-next').on('click', function() {
                $(this).siblings('.checkboxes').toggle();
            });
        }

        // vendors

        $("#addVendor").click(function() {
            $("#AddVendorForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#add_vendor_modal").modal("show");
        });
        $("#editVendor").click(function() {
            $("#EditVendorForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#edit_vendor_modal").modal("show");
        });


        //services
        

        $("#addServices").click(function() {
            $("#AddServicesForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#add_services_modal").modal("show");
        });

        $('#country_code option:contains(United States (US) +1)').attr('selected', 'selected');
        renderProvidersTable();


        $('body').on('click', '.editProvider', function() {
            var id = $(this).data('id');
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
            refreshProviderDropdown('speciality_id');
            $('#edit_provider_modal').modal('show');
            $.get("/org/ajax/provider_populate" + '/' + id + '/providerpopulate', function(data) {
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

                var selectedservice = data.existingServiceIds;
                $("#service_id").select2();
                $("#service_id").val(selectedservice).trigger('change');
            });
        });

        var onPhysicianSaveData = function(formObj, fields, response) {
            var form_name = 'AddProviderForm'; //fields.values.form_name;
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
                setTimeout(function() {
                    $("#provider_success").hide();
                }, 5000);

            }
        };


        form.ajaxForm("AddProviderForm", onPhysicianSaveData, function() {
            return true;
        });


        var onPhysicianUpdateData = function(formObj, fields, response) {
            var form_name = 'EditProviderForm'; //fields.values.form_name;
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
                setTimeout(function() {
                    $("#provider_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("EditProviderForm", onPhysicianUpdateData, function() {
            return true;
        });

        var onPhysicianUpdatePassword = function(formObj, fields, response) {
            var form_name = 'change_password'; //fields.values.form_name;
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
                setTimeout(function() {
                    $("#provider_success").hide();
                }, 5000);
            }
        };

        form.ajaxForm("change_password", onPhysicianUpdatePassword, function() {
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

        $('body').on('click', '.updateProviderStatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');

            if (confirm("Are you sure you want to " + title + " this physician details")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeProviderstatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        renderProvidersTable();
                        $("#provider_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Physician ' + response + ' Successfully!</strong></div>';
                        $("#provider_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function() {
                            $("#provider_success").hide();
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
        });

        //==============================================================Speciality JS========================================================
        renderSpecialityTable();
        $("#addspeciality").click(function() {
            $("#AddProviderSpecialityForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#add_provider_speciality_modal").modal("show")
        });


        var onSpecialitySaveData = function(formObj, fields, response) {
            var form_name = 'AddProviderSpecialityForm'; //fields.values.form_name;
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
                setTimeout(function() {
                    $("#provider_speciality_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("AddProviderSpecialityForm", onSpecialitySaveData, function() {
            return true;
        });

        $('body').on('click', '.editSpeciality', function() {
            var id = $(this).data('id');
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
            $('#edit_provider_speciality_modal').modal('show');
            $.get("/org/ajax/provider_speciality_populate" + '/' + id + '/specialitypopulate', function(data) {
                // alert(data.static.speciality);
                $('#hidden_providerspeciality_id').val(id);
                $('#speciality').val(data.static.speciality);
            });
        });


        var onSpecialityUpdate = function(formObj, fields, response) {
            var form_name = 'EditProviderSpecialityForm'; //fields.values.form_name;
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
                setTimeout(function() {
                    $("#provider_speciality_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("EditProviderSpecialityForm", onSpecialityUpdate, function() {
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

        $('body').on('click', '.changeSpecialitystatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');

            if (confirm("Are you sure you want to " + title + " this Specialities")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeSpecialitystatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        renderSpecialityTable();
                        $("#provider_speciality_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Speciality ' + response + ' Successfully!</strong></div>';
                        $("#provider_speciality_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function() {
                            $("#provider_speciality_success").hide();
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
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

</script>
@endsection