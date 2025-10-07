<div class="card-body">
    <!-- <h4 class="card-title mb-3">Physician</h4> -->
    <ul class="nav nav-tabs" id="myIconTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="dme-icon-tab" data-toggle="tab" href="#dme" role="tab" aria-controls="dme" aria-selected="true">
                <i class="nav-icon color-icon i-Telephone mr-1"></i>DME</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="vendor-location-icon-tab" data-toggle="tab" href="#home-health" role="tab" aria-controls="home-health" aria-selected="true">
                <i class="nav-icon color-icon i-Fax mr-1"></i>Home Health</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="physical-therapy-icon-tab" data-toggle="tab" href="#physical-therapy" role="tab" aria-controls="physical-therapy" aria-selected="false">
                <i class="nav-icon color-icon i-Home1 mr-1"></i>Physical Therapy</a>
        </li>
    </ul>
    
    <div class="tab-content" id="myIconTabContent">
        <div id="vendor_location_success"></div>
        <div class="tab-pane show active" id="dme" role="tabpanel" aria-labelledby="dme-icon-tab">
            <!-- <input type="text" id="dme-input" class="vendor_service_type_list" value="1"> -->
            @include('Patients::components.SubVendors.vendor-list', ['vendor_service_id' => 1])
        </div> 
        
        <div class="tab-pane" id="home-health" role="tabpanel" aria-labelledby="home-health-icon-tab">
            <!-- <input type="text" id="home-health-input" class="vendor_service_type_list" value="2"> -->
            @include('Patients::components.SubVendors.vendor-list', ['vendor_service_id' => 2])
        </div>

        <div class="tab-pane" id="physical-therapy" role="tabpanel" aria-labelledby="physical-therapy-icon-tab">
            <!-- <input type="text" id="physical-therapy-input" class="vendor_service_type_list" value="3"> -->
            @include('Patients::components.SubVendors.vendor-list', ['vendor_service_id' => 3])
        </div>
                
        <!-- Add Vendor Location Modal --> 
        <div id="add_vendor_location_container" style="display: none;">
            <div class="card">
                <div class="card-body">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modelHeading1">Add Vendor Location</h4>
                        <button type="button" class="close">&times;</button>
                    </div>
                <form action='{{ route("create_patient_vendor_location") }}' name="AddpatientVendorLocationForm" id="AddpatientVendorLocationForm" method="post">
                    {{ csrf_field() }}
                    <div class="modal-body"> 
                    <div class="form-group">
                        <div class="row">
                            <input type="hidden" name="vendor_id" id="vendor_id">
                            <input type="hidden" name="vendor_service_type" id="vendor_service_type">
                        <div class="col-md-6 form-group mb-3">
                            <label for="vendor_name"> Vendor Name</label>
                            @text("vendor_name", ["id" => "vendor_name"])
                        </div>
                        <div class="col-md-6  form-group mb-3">
                            <label for="vendor_type">Select Vendor Type <span class='error'>*</span></label>
                            <select name="vendor_type" id="vendor_type" class="form-select custom-select show-tick">
                            <option value ="1">Hospital</option>
                            <option value ="2">Pharmacy</option> 
                            <option value ="3">Lab</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label for="NPI_number"> NPI Number</label>
                            @text("npi_number", ["id" => "npi_number"])
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label for="tax_id"><span class="error">*</span> Tax ID</label>
                            @text("tax_id", ["id" => "tax_id"])
                        </div>

                        <div class="col-md-6 form-group mb-3 ">
                            <label for="status">Status <span class='error'>*</span></label>
                            <select name="status" id="status" class="form-select custom-select show-tick">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                            <option value="2">Suspended</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label for="hipaa_compliant"><span class="error">*</span> HIPAA Compliant</label>
                            <select name="hippa_compliment" id="hippa_compliment" class="form-select custom-select show-tick">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-12  form-group mb-3 ">
                            <label for="address">Address <span class='error'>*</span></label>
                            @text("address", ["id" =>"address", "class" =>"form-select custom-select"])
                        </div>
                            <div class="col-md-4 form-group mb-3" >
                            <label for="username"><span class="error">*</span> First Name</label>
                            @text("f_name", ["id" => "f_name", "class" => "capital-first "])
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label for="username">Middle Name</label>
                                @text("m_name", ["id" => "m_name","class" => "capital-first"])
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label for="username"><span class="error">*</span> Last Name</label>
                                @text("l_name", ["id" => "l_name","class" => "capital-first"])
                            </div>
                        <div class="col-md-4 form-group mb-3">
                            <label for="country_code"><span class="error">*</span>Country Code</label>
                            @selectcountrycode("country_code", ["id" => "country_code"])
                        </div>
                        <div class="col-md-4  form-group mb-3 ">
                            <label for="phone">Phone Number<span class='error'>*</span></label>
                            @phone('mob',["id"=>"mob"])
                        </div>
                            <div class="col-md-4  form-group mb-3">
                                <label for="fax_number">Fax Number</label>
                                @text("fax_number", ["id" => "fax_number"])
                            </div>
                            <div class="col-md-6  form-group mb-3 ">
                            <label for="email">Email<span class='error'>*</span></label>
                            @text('email',["id"=>"email"])
                        </div>
                        <div class="col-md-6  form-group mb-3 ">
                            <label for="phone">Password<span class='error'>*</span></label>
                            @text('password',["id"=>"password"])
                        </div>
                        </div>
                    </div>
                    </div>
                    <div class="card-footer">
                    <div class="mc-footer">
                        <div class="row">
                        <div class="col-lg-12 text-right">
                            <button type="submit" class="btn btn-primary m-1">Save</button>
                        </div>
                        </div>
                    </div>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->


<script type="text/javascript">
    $(document).on("input", ".vendor_search", function () {
        const query = $(this).val();
        // 👇 Get the vendor_service_type in the same tab as this input
        const tabPane = $(this).closest('.tab-pane');
        const vendorServiceType = tabPane.find('.vendor_service_type').val();

        if (query.length >= 2) {
            $.ajax({
                url: '/org/vendor_searchbar',
                type: 'GET',
                data: { search: query, type: vendorServiceType },
                success: function (data) {
                    let suggestions = '';
                    if (data.length === 0) { 
                        suggestions = `<div class='suggestion-item' style="color:red;">
                            No vendor found. Please add vendor.
                        </div>`;
                        $(".vendor_service_type_vednor_id").val(''); 
                        $("#toggleVendorLocationForm").show(); 
                    } else {
                        data.forEach(function (item) {
                            suggestions += `<div class='suggestion-item' data-name="${item.name}">
                                <strong>${item.name}</strong><br>
                                Vendor: ${item.vendor}<br>
                                Fax: ${item.fax_number}
                            </div>`;
                            $(".vendor_service_type_vednor_id").val(item.id);
                            $("#toggleVendorLocationForm").hide(); 
                            $('#add_vendor_location_container').hide();
                        });
                    }

                    // 👇 Suggestion box scoped to this tab
                    tabPane.find('.suggestion-box').html(suggestions).show();
                },
                error: function () {
                    tabPane.find('.suggestion-box').html(`<div class='suggestion-item' style="color:red;">
                        Error fetching vendors.
                    </div>`).show();
                }
            });
        } else {
            tabPane.find('.suggestion-box').html('').hide();
            $("#toggleVendorLocationForm").hide(); 
            $('#add_vendor_location_container').hide();
        }
    });

    // Handle click on suggestion item
    $(document).on("click", ".suggestion-item", function () {
        const selectedName = $(this).find('strong').text();

        // Find the parent tab to scope the input field
        const tabPane = $(this).closest('.tab-pane');
        const vendorInput = tabPane.find('.vendor_search');

        vendorInput.val(selectedName); // 👈 Set selected name to input
        tabPane.find('.suggestion-box').hide(); // 👈 Hide suggestions
    });

    //click handler slightly:
    $(document).on("click", ".suggestion-item", function () {
        const name = $(this).data("name");
        if (!name) return; // Don't select "No vendor found"

        const tabPane = $(this).closest('.tab-pane');
        tabPane.find('.vendor_search').val(name);
        tabPane.find('.suggestion-box').hide();
    });


    $(document).ready(function () {
        $('#add_vendor_location_container').hide();
        $('#vendor_id').val($('#selected_vendor_id').val());
        // Get active tab text on page load
        const activeTab = $('a[data-toggle="tab"].active, a[data-bs-toggle="tab"].active').text().trim();
        let vendorTypeValue = '';

        if (activeTab === 'DME') {
            vendorTypeValue = '1';
        } else if (activeTab === 'Home Health') {
            vendorTypeValue = '2';
        } else if (activeTab === 'Physical Therapy') {
            vendorTypeValue = '3';
        }

        if (vendorTypeValue !== '') {
            $('#vendor_service_type').val(vendorTypeValue);
        }

        console.log('Page Load: Active tab is', activeTab, '=> vendor_service_type set to', vendorTypeValue);

        // Optional: Triggered when a tab is *clicked* (even if already active)
        $('a[data-toggle="tab"], a[data-bs-toggle="tab"]').on('click', function (e) {
            const tabText = $(this).text().trim();
            // alert(tabText);
            // Mapping tab text to vendor_service_type values
            let vendorTypeValue = '';
            if (tabText === 'DME') {
                vendorTypeValue = '1'; //Lab
            } else if (tabText === 'Home Health') {
                vendorTypeValue = '2'; //Hospital
            } else if (tabText === 'Physical Therapy') {
                vendorTypeValue = '3'; // Pharmacy 
            }

            if (vendorTypeValue !== '') {
                $('#vendor_service_type').val(vendorTypeValue);
            }
            // 🔄 Reset the #questionstatus select box to default (All)
            $('#selected_vendor_id').val('').trigger('change'); // if you're using any plugins like Select2
            // or simply:
            // $('#questionstatus').val('');
            // alert(vendorTypeValue);
            console.log('Clicked tab:', tabText, '=> vendor_service_type set to', vendorTypeValue);
        });

    });
    
    $('#selected_vendor_id').on('change', function () {
        const selectedValue = $(this).val();
        $('#vendor_id').val(selectedValue);
    });

    // $("#addVendorLocation").click(function() {
    $(document).on("click", ".toggleVendorLocationForm", function() {
        alert($("#vendor_service_type").val());
        alert($("#vendor_id").val());
        // $('#AddpatientVendorLocationForm')[0].reset(); // reset the form
        $(".invalid-feedback").text(""),
        $(".form-control").removeClass("is-invalid"),
        $("#add_vendor_location_container").show();
    });

    $(document).on("click", ".close", function() {
        // $('#AddpatientVendorLocationForm')[0].reset(); // reset the form
        $(".invalid-feedback").text(""),
        $(".form-control").removeClass("is-invalid"),
        $("#add_vendor_location_container").hide();
    });

    var onPatientVendorLocationSaveData = function(formObj, fields, response) {
        var form_name = 'AddpatientVendorLocationForm'; //fields.values.form_name;
        if (response.status == 200) {
            $("#vendor_location_success").show();
            var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor Location data saved Successfully!</strong></div>';
            $("#vendor_location_success").html(txt);
            $('#AddpatientVendorLocationForm').trigger("reset");
            $('#add_vendor_location_container').hide();
            var scrollPos = $(".main-content").offset().top;
            $(window).scrollTop(scrollPos);
            setTimeout(function() {
                $("#vendor_location_success").hide();
            }, 5000);
            $('.suggestion-box').html('').hide();
        }
    };

    // form.ajaxForm("AddpatientVendorLocationForm", onPatientVendorLocationSaveData, function() {
    //     return true;
    // });

    //End Vendor JS
</script>