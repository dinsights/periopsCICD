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
                                    <a class="nav-link" id="vendor-icon-tab" data-toggle="tab" href="#vendor-location" role="tab" aria-controls="vendor-location" aria-selected="true">
                                        <i class="nav-icon color-icon i-Telephone mr-1"></i>Vendors Location</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="vendor-services-icon-tab" data-toggle="tab" href="#vendor-services" role="tab" aria-controls="vendor-services" aria-selected="false">
                                        <i class="nav-icon color-icon i-Home1 mr-1"></i>Services</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myIconTabContent">
                                <div class="tab-pane show active" id="vendor" role="tabpanel" aria-labelledby="vendor-icon-tab">
                                    @include('Vendors::vendor-list') 
                                </div>
                                
                                <div class="tab-pane" id="vendor-location" role="tabpanel" aria-labelledby="vendor-location-icon-tab">
                                    @include('Vendors::vendor-location-list')
                                </div>

                                <div class="tab-pane" id="vendor-services" role="tabpanel" aria-labelledby="vendor-services-icon-tab">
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

    var renderVendorsTable = function () {
        var columns = [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },

            {
                data: 'vendor_name',
                name: 'vendor_name'
            },
            
            {data: 'users', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['l_name'] == null && data['f_name'] == null){
                            return '';
                        }else{
                            return data['f_name'] + ' ' + data['l_name'];
                        }
                    }else { return '';}    
                },orderable: false},
            {
                data: 'updated_at',
                name: 'updated_at',
                render: function (value) {
                    if (!value) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ];

        util.renderDataTable('vendorList',"{{ route('org_vendor_list') }}",columns,"{{ asset('') }}");
    };

    var renderVendorsLocationTable = function () {
        var columns = [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },  
            
            {data : 'email', name: 'email'},

            {data: 'email', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['email'] == 1){
                            return 'Yes';
                        }else{
                            return 'No';
                        }
                    }else { return '';}    
                },orderable: false
            },
            
            {data: 'vendors', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['vendor_name'] == null){
                            return '';
                        }else{
                            return data['vendor_name'];
                        }
                    }else { return '';}    
                },orderable: false
            },
            
            {data : 'hippa_compliment', name: 'hippa_compliment'},
            {
                data: 'type',
                name: 'type',
                render: function (data, type, row) {
                    if (data == 1) return 'Hospital';
                    if (data == 2) return 'Pharmacy';
                    if (data == 3) return 'Lab';
                    return 'Unknown';
                }
            },

            {
                data: 'npi_number',
                name: 'npi_number'
            },
            {
                data: 'address',
                name: 'address'
            },
            {
                data: 'mob',
                name: 'mob'
            },
            {
                data: 'vendor_id',
                name: 'services',
                render: function (data, type, row) {
                    const vendorName = row.vendors?.vendor_name || '';
                    return `
                        <button 
                            class="btn btn-sm btn-info" 
                            data-toggle="modal" 
                            data-target="#servicesModal" 
                            onclick="loadVendorServices('${vendorName}', ${row.id})">
                            View Services
                        </button>`;
                }
            },
            {data: 'users', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['l_name'] == null && data['f_name'] == null){
                            return '';
                        }else{
                            return data['f_name'] + ' ' + data['l_name'];
                        }
                    }else { return '';}    
                },orderable: false},
            {
                data: 'updated_at',
                name: 'updated_at',
                render: function (value) {
                    if (!value) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ];

        util.renderDataTable('vendorLocationList',"{{ route('org_vendor_location_list') }}",columns,"{{ asset('') }}");
    };

    
    var renderServiceTable = function() {
        //alert("test");
        var columns = [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'service_name',name: 'service_name',
                mRender: function(data, type, full, meta){ 
                if(data!='' && data!='NULL' && data!=undefined){
                    return full['service_name'];
                 } else {
                    return '';
                }
            },
                orderable: true
            },
            {data: 'cpd_code', name: 'cpd_code'},
            {
                data: 'device',
                name: 'device',
                mRender: function(data, type, full, meta) {
                    if (typeof data === 'string') {
                        try {
                            // Decode HTML entities (e.g., &quot; to ")
                            const decoded = data.replace(/&quot;/g, '"');

                            const parsed = JSON.parse(decoded);

                            if (Array.isArray(parsed)) {
                                return parsed.join(', ');
                            }

                            return data;
                        } catch (e) {
                            // Fallback if JSON.parse fails
                            return data;
                        }
                    }
                    return '';
                }
            },

            // {
            //     data: 'status', name: 'status',
            //     mRender: function(data, type, full, meta) {
            //         return data == 1 ? 'Active' : 'Deactive';
            //     }
            // },
            // {data: 'created_at', name: 'created_at'},  
            {data: 'users', mRender: function(data, type, full, meta){
                if(data!='' && data!='NULL' && data!=undefined){
                    if(data['l_name'] == null && data['f_name'] == null){
                        return '';
                    }else{
                        return data['f_name'] + ' ' + data['l_name'];
                    } 
                }else { return '';}    
            },orderable: false}, 
            {data: 'updated_at', name: 'updated_at'}, 
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];
       // console.log(columns);
        var table = util.renderDataTable('ServicesList', "{{ route('org_services_list') }}", columns, "{{ asset('') }}");
    }

    var renderProvidersTable = function() {
        var columns = [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },

            {
                data: 'vendor_name',
                name: 'vendor_name'
            },
            
            {data: 'users', mRender: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        if(data['l_name'] == null && data['f_name'] == null){
                            return '';
                        }else{
                            return data['f_name'] + ' ' + data['l_name'];
                        }
                    }else { return '';}    
                },orderable: false},
            {
                data: 'updated_at',
                name: 'updated_at',
                render: function (value) {
                    if (!value) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ];

        util.renderDataTable('vendorList',"{{ route('org_vendor_list') }}",columns,"{{ asset('') }}");
    };

    var rendervendorServicesTable = function(vendorId = null) {
        var columns = [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex'
            },

            { data: 'service_name', title: 'Service Name' },
            { data: 'cpd_code', title: 'CPD Code' },
            {
                data: 'device',
                name: 'device',
                mRender: function(data, type, full, meta) {
                    if (typeof data === 'string') {
                        try {
                            // Decode HTML entities (e.g., &quot; to ")
                            const decoded = data.replace(/&quot;/g, '"');

                            const parsed = JSON.parse(decoded);

                            if (Array.isArray(parsed)) {
                                return parsed.join(', ');
                            }

                            return data;
                        } catch (e) {
                            // Fallback if JSON.parse fails
                            return data;
                        }
                    }
                    return '';
                }
            },
            {
                data: 'updated_at',
                name: 'updated_at',
                render: function (value) {
                    if (!value) return "";
                    return util.viewsDateFormatWithTime(value);
                }
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ];
        
        if(vendorId==''){vendorId=null;}    
        util.renderDataTable('service-list',"/org/get-vendor-services/" + vendorId , columns, "{{ asset('') }}");  
   
    };


    function refreshProviderDropdown(dropdownIds) {
        console.log(dropdownIds);
        $.ajax({
            url: '/org/get-specialities', // Replace with your actual route
            type: 'GET',
            success: function(data) {
                var $dropdown = $('#' + dropdownIds);
                $dropdown.empty(); // Clear existing options
                $dropdown.append('<option value="">Select  Services</option>'); // Default option

                $.each(data, function(index, soeciality) {
                    console.log(soeciality); // Debugging each object
                    $dropdown.append('<option value="' + soeciality.id + '">' + soeciality.services + '</option>');
                });
            },
            error: function() {
                console.error("Error fetching updated Services.");
            }
        });
    }

    $('#country_code option:contains(United States (US) +1)').attr('selected', 'selected');
    renderVendorsTable();
    renderVendorsLocationTable();
    renderServiceTable();

    // function loadVendorServices(vendorName, vendorId) {
    //     document.getElementById('vendorServicesTitle').innerText = vendorName + ' - Services';

    //     // Fetch vendor services from the backend
    //     fetch(`/org/get-vendor-services/${vendorId}`)
    //         .then(response => response.json())
    //         .then(services => {
    //             const tableBody = document.getElementById('vendorServicesTable');
    //             tableBody.innerHTML = ""; // Clear previous entries

    //             services.forEach(service => {
    //                 const row = `
    //                     <tr>
    //                         <td>${service.service_name}</td>
    //                         <td>${service.cpd_code}</td>
    //                         <td>${service.device}</td>
    //                     </tr>`;
    //                 tableBody.insertAdjacentHTML('beforeend', row);
    //             });
    //         })
    //         .catch(error => {
    //             console.error('Error loading vendor services:', error);
    //             document.getElementById('vendorServicesTable').innerHTML = `<tr><td colspan="3">Failed to load services</td></tr>`;
    //         });

    //     // const mockServices = [{
    //     //         name: "CBC Test",
    //     //         cpt: "85025",
    //     //         devices: "Test device1,Test devices2",
    //     //         // category: "Pathology"
    //     //     },
    //     //     {
    //     //         name: "Urinalysis",
    //     //         cpt: "81003",
    //     //         devices: "Test device,Test Device1",
    //     //         // category: "Lab"
    //     //     }
    //     // ];

    //     // const tableBody = document.getElementById('vendorServicesTable');
    //     // tableBody.innerHTML = "";

    //     // mockServices.forEach(service => {
    //     //     const row = `<tr>
    //     //   <td>${service.name}</td>
    //     //   <td>${service.cpt}</td>
    //     //   <td>${service.devices}</td>
    //     // </tr>`;
    //     //     tableBody.insertAdjacentHTML('beforeend', row);
    //     // });
    // }

    function loadVendorServices(vendorName, vendorId) {
        currentVendorId = vendorId;
        document.getElementById('vendorServicesTitle').innerText = vendorName + ' - Services';
        document.getElementById('hidden_vendor_id').value = vendorId;

        
        $('#servicesForm').trigger("reset");
        $('#append_services').empty();
        $('#device_id').val(null).trigger('change');
        $('.is-invalid').removeClass('is-invalid');        
        $('.text-danger').remove(); 
        rendervendorServicesTable(vendorId);
    }


    var servicecount = 0;

    function additionalService(btn) {
        servicecount++;

        $.ajax({
            url: '/org/render-service-block/' + servicecount,
            type: 'GET',
            success: function (html) {
                $("form[name='servicesForm'] #append_services").append(html);

                const currentServiceId = '#service_id_' + servicecount;
                const currentCptInput = '#cpt_code_' + servicecount;
                const currentDeviceId = '#device_id_' + servicecount;

                // Re-initialize select2 if needed
                $(currentDeviceId).select2();

                // Bind change event for newly added service dropdown
                $(currentServiceId).on('change', function () {
                    const selectedService = $(this).val();

                    if (selectedService) {
                        $.ajax({
                            url: '/org/populate-services/' + selectedService,
                            type: 'GET',
                            success: function (response) {
                                // Set CPT code
                                
                                const cptcode = $(currentCptInput);
                                cptcode.val(response.static.cpd_code);

                                // Clear and repopulate device select
                                const deviceSelect = $(currentDeviceId);
                                deviceSelect.empty();
                                deviceSelect.append('<option value="0">Select All Devices</option>');

                                // Assuming devices are in response.static.device and are JSON-encoded string
                                let devices = [];
                                try {
                                    devices = JSON.parse(response.static.device);
                                } catch (e) {
                                    console.error("Invalid device JSON", response.static.device);
                                }

                                devices.forEach(device => {
                                    deviceSelect.append(`<option value="${device}">${device}</option>`);
                                });

                                deviceSelect.trigger('change');
                            },
                            error: function () {
                                alert('Failed to load service details.');
                            }
                        });
                    }
                });
            },
            error: function () {
                alert('Failed to add service block.');
            }
        });
    }


    // function additionalService(formsObj) {
    //         var formName = $(formsObj).closest(":has(form)").find('form').attr('name');
    //         servicecount++;
    //         var html = `
    //         <div class="row btn_remove mb-2" id="btn_removeService_${servicecount}">
    //             <div class="col-md-4 form-group mb-3">
    //                 <label for="service_name_${servicecount}">Service Name<span class='error'>*</span></label>
    //                 <select id="service_name_${servicecount}" name="service_name[]" class="form-select custom-select show-tick">
    //                     <option value="">Select Service</option>
    //                     <option value ="1">Home health</option>
    //                     <option value ="2">Physical therapy</option> 
    //                     <option value ="3">DME</option>
    //                     <!-- {{--@foreach($services as $service)
    //                     <option value="{{ $service->id }}">{{ $service->name }}</option>
    //                     @endforeach--}} -->
                        
    //                 </select>
    //             </div>
    //             <div class="col-md-4 form-group mb-3">
    //                 <label for="cpt_code_${servicecount}">CPT Code<span class='error'>*</span></label>
    //                 <input type="text" name="cpt_code[]" id="cpt_code_${servicecount}" class="form-control" />
    //             </div>

    //             <div class="col-md-4 form-group mb-3">
    //                 <label for="devices_${servicecount}">Select Devices</label><span class='error'>*</span>
    //                 <div class="wrapper">
    //                     <button class="form-control toggle-next ellipsis" type="button">Select Devices</button>
    //                     <div class="checkboxes" id="devices_${servicecount}" style="display:none;">
    //                         <div class="inner-wrap">
    //                             <label>
    //                                 <input type="checkbox" value="1" name="devices_${servicecount}[]" />
    //                                 <span>Test device 1 </span>
    //                             </label>
    //                             <label>
    //                                 <input type="checkbox" value="2" name="devices_${servicecount}[]" />
    //                                 <span>Test device 2 </span>
    //                             </label>
    //                             <label>
    //                                 <input type="checkbox" value="3" name="devices_${servicecount}[]" />
    //                                 <span>Test device 3 </span>
    //                             </label>
    //                         </div>
    //                     </div>
    //                 </div>
    //             </div>

    //             <div class="col-md-1 d-flex align-items-end">
    //                 <button type="button" class="btn btn-danger btn-sm removeServiceBtn" onclick="$('#btn_removeService_${servicecount}').remove();" title="Remove Service">
    //                     <i class="i-Remove"></i>
    //                 </button>
    //             </div>
    //         </div>
    //         `;

    //         $("form[name='" + formName + "'] #append_services").append(html);

    //         // Attach toggle handler for the newly appended block
    //         var newBlock = $("#btn_removeService_" + servicecount);
    //         newBlock.find('.toggle-next').on('click', function() {
    //             $(this).siblings('.checkboxes').toggle();
    //         });
    //     }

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

         $('body').on('click', '.editVendor', function() {
            var id = $(this).data('id');
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
            refreshProviderDropdown('services_id');
            $('#edit_vendor_modal').modal('show');
            $.get("/org/ajax/vendor_populate" + '/' + id + '/vendorpopulate', function(data) {
                $('#id').val(id);
                $('#vendor_name').val(data.EditVendorForm[0].vendor_name);
            });
        });

        
        var onVendorSaveData = function(formObj, fields, response) {
            var form_name = 'AddVendorForm'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsTable();
                $("#vendor_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Physician data saved Successfully!</strong></div>';
                $("#vendor_success").html(txt);
                $('#AddVendorForm').trigger("reset");
                $('#add_vendor_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_success").hide();
                }, 5000);

            }
        };


        form.ajaxForm("AddVendorForm", onVendorSaveData, function() {
            return true;
        });


        var onVendorUpdateData = function(formObj, fields, response) {
            var form_name = 'EditVendorForm'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsTable();
                $("#vendor_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor data Updated Successfully!</strong></div>';
                $("#vendor_success").html(txt);
                $('#edit_vendor_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("EditVendorForm", onVendorUpdateData, function() {
            return true;
        });


        //services

        $("#addServices").click(function() { 
            $("#AddServicesForm")[0].reset(),
            $(".invalid-feedback").text(""),
            $(".form-control").removeClass("is-invalid"),
            $("#add_services_modal").modal("show");
        });

        $(document).on("click", ".editServices", function() { 
            var id = $(this).data("id");
            
            $.ajax({
                url: '/org/populate-services/' + id,
                type: 'GET',
                success: function(response) { console.log(response); 
                    $("#EditServicesForm")[0].reset();
                    $(".invalid-feedback").text("");
                    $(".form-control").removeClass("is-invalid");

                    $("#hidden_Services_id").val(response.static.id);
                    $("#editf_name").val(response.static.service_name);
                    $("#editcpt_code").val(response.static.cpd_code);

                    // Populate devices array
                    let devices = JSON.parse(response.static.device || '[]'); // fallback for null/empty

                    $("#device-list-edit").empty();
                    devices.forEach(function(device) {
                        $("#device-list-edit").append(`
                            <div class="input-group mb-2 device-input-edit">
                                <input type="text" name="devices[]" class="form-control" value="${device}" placeholder="Enter device name" required>
                                 <i class="i-Remove btn btn-danger btn-remove-device-edit" title="Remove Devices"></i>
                            </div>
                        `);
                    });

                    $("#edit_services_modal").modal("show");
                }
            });
        });


        $('body').on('click', '.changeServicesstatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');

            if (confirm("Are you sure you want to " + title + " this Services")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeServicesstatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        renderServiceTable();
                        $("#provider_Services_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Speciality ' + response + ' Successfully!</strong></div>';
                        $("#provider_Services_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function () {
                            $("#provider_Services_success").fadeOut('slow', function () {
                                $(this).empty(); // Clean up the alert
                            });
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
        });

        var onServiceSaveData = function (formObj, fields, response) {
            if (response.status === 200) {
                renderServiceTable(); // Refresh your service table data (if needed)

                var successHtml = `
                    <div class="alert alert-success alert-block" style="margin-left: 1.1em; margin-right: 1.1em;">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>Service saved successfully!</strong>
                    </div>
                `;

                $("#provider_Services_success").html(successHtml).show();

                $('#AddServicesForm').trigger("reset");
                $('#add_services_modal').modal('hide');

                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);

                // Auto-hide after 5 seconds
                setTimeout(function () {
                    $("#provider_Services_success").fadeOut('slow', function () {
                        $(this).empty(); // Clean up the alert
                    });
                }, 5000);
            }
        };

        // Initialize the AJAX form handling for your service form
        form.ajaxForm("AddServicesForm", onServiceSaveData, function () {
            return true; // continue submitting
        });

        var onServiceUpdateData = function (formObj, fields, response) {
            if (response.status === 200) {
                renderServiceTable(); // Refresh your service table data (if needed)

                var successHtml = `
                    <div class="alert alert-success alert-block" style="margin-left: 1.1em; margin-right: 1.1em;">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>Service Update Successfully!</strong>
                    </div>
                `;

                $("#provider_Services_success").html(successHtml).show();

                $('#EditServicesForm').trigger("reset");
                $('#edit_services_modal').modal('hide');

                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);

                // Auto-hide after 5 seconds
                setTimeout(function () {
                    $("#provider_Services_success").fadeOut('slow', function () {
                        $(this).empty(); // Clean up the alert
                    });
                }, 5000);
            }
        };

        // Initialize the AJAX form handling for your service form
        form.ajaxForm("EditServicesForm", onServiceUpdateData, function () {
            return true; // continue submitting
        });

        

        $('#country_code option:contains(United States (US) +1)').attr('selected', 'selected');
        renderProvidersTable();


        $('body').on('click', '.editProvider', function() {
            var id = $(this).data('id');
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
            refreshProviderDropdown('services_id');
            $('#edit_vendor_modal').modal('show');
            $.get("/org/ajax/vendor_populate" + '/' + id + '/vendorpopulate', function(data) {
                $('#id').val(id);
                $('#vendor_name').val(data.EditVendorForm[0].vendor_name);
            });
        });


        $('body').on('click', '.updateVendorLocationStatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');

            if (confirm("Are you sure you want to " + title + " this Vendor location details")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeVendorLocationstatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        renderVendorsTable();
                        $("#vendor_location_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>vendor location ' + response + ' Successfully!</strong></div>';
                        $("#vendor_location_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function() {
                            $("#vendor_location_success").hide();
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
        });


        //======================vendorLocation===========================================================================================\\
        
        $("#addVendorLocation").click(function() {
            $("#AddVendorLocationForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#add_vendor_location_modal").modal("show");
        });
        $("#editVendorLocation").click(function() {
            $("#EditVendorLocationForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#edit_vendor_location_modal").modal("show");
        });

        

        $('body').on('click', '.editVendorLocation', function() {
            var id = $(this).data('id');
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
            // refreshProviderDropdown('services_id');
            $('#edit_vendor_location_modal').modal('show');
            $.get("/org/ajax/vendor_populatelocation" + '/' + id + '/vendorpopulatelocation', function(data) {
                // alert(data.EditVendorLocationForm[0].vendor_id); 
                $('#rowid').val(data.EditVendorLocationForm[0].id);
                $("#vendor_location_id_change_pwd").val(data.EditVendorLocationForm[0].vendor_location_id);
                $('#vendor_location_id').val(data.EditVendorLocationForm[0].vendor_location_id);
                $('#npi_number').val(data.EditVendorLocationForm[0].npi_number);
                $('#vendor_id').val(data.EditVendorLocationForm[0].vendor_id).trigger('change');
                $('#type').val(data.EditVendorLocationForm[0].type).trigger('change');
                $('#tax_id').val(data.EditVendorLocationForm[0].tax_id);
                $('#status').val(data.EditVendorLocationForm[0].status).trigger('change');
                $('#hipaa_compliant').val(data.EditVendorLocationForm[0].hipaa_compliant).trigger('change');
                $('#country_code').val(data.EditVendorLocationForm[0].country_code);
                $('#mob').val(data.EditVendorLocationForm[0].mob);
                $('#email').val(data.EditVendorLocationForm[0].email);
                $('#f_name').val(data.EditVendorLocationForm[0].f_name);
                $('#l_name').val(data.EditVendorLocationForm[0].l_name);
                $('#m_name').val(data.EditVendorLocationForm[0].m_name);
                $('#address').val(data.EditVendorLocationForm[0].address);
                
            });
        });

        var onVendorLocationSaveData = function(formObj, fields, response) {
            var form_name = 'AddVendorLocationForm'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsLocationTable();
                $("#vendor_location_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor Location data saved Successfully!</strong></div>';
                $("#vendor_location_success").html(txt);
                $('#AddVendorLocationForm').trigger("reset");
                $('#add_vendor_location_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_location_success").hide();
                }, 5000);

            }
        };


        form.ajaxForm("AddVendorLocationForm", onVendorLocationSaveData, function() {
            return true;
        });


        var onVendorLocationUpdateData = function(formObj, fields, response) {
            var form_name = 'change_password'; //fields.values.form_name;
            if (response.status == 200) {
                renderVendorsLocationTable();
                $("#vendor_location_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor Password Updated Successfully!</strong></div>';
                $("#vendor_location_success").html(txt);
                $('#edit_vendor_location_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_location_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("change_password", onVendorLocationUpdateData, function() {
            return true;
        });

        isPopulatingForm = false;
        
        $('#service_id').on('change', function () { 

            if (isPopulatingForm) return;

            var serviceId = $(this).val();
            if (serviceId) {
                $.ajax({
                    url: '/org/populate-services/' + serviceId,
                    type: 'GET',
                    success: function (response) {
                        console.log(response);

                        // Set CPT Code
                        $('#cpt_code').val(response.static.cpd_code);

                        // Handle Devices
                        const deviceSelect = $('#device_id');
                        deviceSelect.empty(); // Clear current options

                        deviceSelect.append('<option value="0">Select All Devices</option>');

                        let devices = [];

                        try {
                            devices = JSON.parse(response.static.device); // Parse the JSON string
                        } catch (e) {
                            console.error("Device parse error:", e);
                        }

                        $.each(devices, function (index, device) {
                            deviceSelect.append(`<option value="${device}">${device}</option>`);
                        });

                        deviceSelect.trigger('change'); // If using select2
                    },
                    error: function () {
                        alert('Failed to load service details.');
                    }
                });
            }
        });


        $(document).on("click", ".editVendorServices", function () {
            var id = $(this).data("id");

            $.ajax({
                url: '/org/populate-vendor-services/' + id,
                type: 'GET',
                success: function (response) {
                    console.log(response);
                    isPopulatingForm = true;

                    // Reset form and validation
                    $("#servicesForm")[0].reset();
                    $(".invalid-feedback").text("");
                    $(".form-control").removeClass("is-invalid");

                    // Fill hidden ID
                    $("#hidden_vendor_Services_id").val(response.static.id);
                    $("#hidden_vendor_id").val(response.static.vendor_id);

                    // Set service and CPT code
                    $("#service_id").val(response.static.service_id).trigger('change'); // trigger for select2
                    $("#cpt_code").val(response.static.cpd_code);

                    // Populate devices in select2
                    let devices = [];
                    try {
                        devices = JSON.parse(response.static.device || '[]');
                    } catch (e) {
                        console.error("Invalid device JSON", response.static.device);
                    }

                    // Clear and set selected values in #device_id
                    const deviceSelect = $("#device_id");
                    deviceSelect.val(null).trigger('change'); // clear
                    deviceSelect.val(devices).trigger('change'); // set selected values

                    isPopulatingForm = false;

                },
                error: function () {
                    alert('Failed to load vendor service details.');
                }
            });
        });


        $('body').on('click', '.changeVendorServicesstatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');

            if (confirm("Are you sure you want to " + title + " this Services")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeVendorServicesstatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        rendervendorServicesTable(currentVendorId);
                        $("#vendor_services_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor Service ' + response + ' Successfully!</strong></div>';
                        $("#vendor_services_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function () {
                            $("#vendor_services_success").fadeOut('slow', function () {
                                $(this).empty(); // Clean up the alert
                            });
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
        });


        var onVendorServiceData = function(formObj, fields, response) {
            var form_name = 'servicesForm';
            if (response.status == 200) {
                rendervendorServicesTable(currentVendorId);
                $("#vendor_services_success").show();
                var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">×</button><strong>Vendor Service data saved successfully!</strong></div>';
                $("#vendor_services_success").html(txt);
                $('#servicesForm').trigger("reset");
                $('#append_services').empty();
                $('#device_id').val(null).trigger('change');
                $('.is-invalid').removeClass('is-invalid');        // Remove red borders
                $('.text-danger').remove(); 
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_services_success").hide();
                }, 5000);
            }
        };


        form.ajaxForm("servicesForm", onVendorServiceData, function() {
            return true;
        });

        // form.ajaxForm("servicesForm",onVendorServiceData,function () {
        //         return true;
        //     },
        //     function (response) { 
        //         console.log('Full AJAX error response:', response);
        //         const errors = response;

        //         if (errors) {
        //             // Clear old errors
        //             $('.is-invalid').removeClass('is-invalid');
        //             $('.invalid-feedback').remove();

        //             // Display new ones
        //             $('select, input').each(function () {
        //                 const name = $(this).attr('name');
        //                 const normalized = name.replace(/\[\]$/, '');

        //                 if (errors[normalized]) {
        //                     $(this).addClass('is-invalid');
        //                     $(this).next('.invalid-feedback').remove();
        //                     $(this).after(`<div class="invalid-feedback d-block">${errors[normalized][0]}</div>`);
        //                 }
        //             });
        //         }
        //     }
        // );



        $('body').on('click', '.updateProviderStatus', function() {
            var id = $(this).data('id');
            var title = $(this).attr('data-original-title');
            if (confirm("Are you sure you want to " + title + " this vendor details")) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'post',
                    url: '/org/changeVendorStatus/' + id,
                    // data: {"_token": "{{ csrf_token() }}","id": id},
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        renderVendorsTable();
                        $("#vendor_success").show();
                        var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>vendor ' + response + ' Successfully!</strong></div>';
                        $("#vendor_success").html(txt);
                        var scrollPos = $(".main-content").offset().top;
                        $(window).scrollTop(scrollPos);
                        setTimeout(function() {
                            $("#vendor_success").hide();
                        }, 5000);
                    }
                });
            } else {
                return false;
            }
        });


        //==============================================================Services JS========================================================
        
        
        //services
        

        $("#addServices").click(function() {
            $("#AddServicesForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#add_services_modal").modal("show");
        });


        $("#addservices").click(function() {
            $("#AddProviderServicesForm")[0].reset(),
                $(".invalid-feedback").text(""),
                $(".form-control").removeClass("is-invalid"),
                $("#add_provider_services_modal").modal("show")
        });


        var onServicesSaveData = function(formObj, fields, response) {
            var form_name = 'AddProviderServicesForm'; //fields.values.form_name;
            if (response.status == 200) {
                // renderServicesTable();
                $("#provider_services_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Services Added Successfully!</strong></div>';
                $("#provider_services_success").html(txt);
                // $("#success").html('<strong>User Saved Successfully!</strong>');
                $('#AddProviderServicesForm').trigger("reset");
                $('#add_provider_services_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#provider_services_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("AddProviderServicesForm", onServicesSaveData, function() {
            return true;
        });


        var onServicesUpdate = function(formObj, fields, response) {
            var form_name = 'EditProviderServicesForm'; //fields.values.form_name;
            if (response.status == 200) {
                // renderServicesTable();
                $("#provider_services_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Services data Updated Successfully!</strong></div>';
                $("#provider_services_success").html(txt);
                //$('#user_details').trigger("reset");
                $('#edit_provider_services_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#provider_services_success").hide();
                }, 5000);

            }
        };

        form.ajaxForm("EditProviderServicesForm", onServicesUpdate, function() {
            return true;
        });




        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

</script>
<script>
    //  let serviceTableInitialized = false;

    // $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    //     let target = $(e.target).attr("href"); // e.g., "#vendor-speciality"

    //     if (target === "#vendor-speciality" && !serviceTableInitialized) {
    //         renderServiceTable();
    //         serviceTableInitialized = true;
    //     }
    // });
</script>
@endsection