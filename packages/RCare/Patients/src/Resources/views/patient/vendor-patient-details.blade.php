@extends('Theme::layouts_2.to-do-master')
@section('page-css')
    <style> 
        .disabled { 
            pointer-events: none; 
            cursor: default; 
        } 
        .form-check-inline {
            margin-right: 15px;
            margin-bottom: 10px;
        }

    </style>
@endsection
<?php 
        if(isset($patient) && count($patient)>0){ 
            $patient_id = $patient[0]->pid;
    ?>
@section('main-content')

<div class="separator-breadcrumb "></div>
<div class="row text-align-center"> 
    @include('Theme::layouts_2.flash-message')  
    @csrf
    <div class="card">
    <form action="{{ route('ajax.patient.vendor')}}" method="post" name ="patient_vendor_form"  id="patient_vendor_form">
        <div class="card-body">
            <input type="hidden" id="patient_id" name="patient_id" value="{{$patient_id}}">
            <input type="hidden" id="vendor_service_id" name="vendor_service_id" value=""> 
            <input type="hidden" id="vendor_service_location_id" name="vendor_service_location_id" value="">
            <div class="row">
                <div class="col-md-6">
                    <label for="fname" data-toggle="tooltip" title="First Name">First Name</label>
                    <input type="text" class="form-control" name="fname" id="fname" value="">
                </div>

                <div class="col-md-6">
                    <label for="lname" data-toggle="tooltip" title="Last Name">Last Name</label>
                    <input type="text" class="form-control" name="lname" id="lname" value="">
                </div>

                <div class="col-md-6">
                    <label for="dob">DOB</label>
                    @date("dob",["id" => "dob"])
                </div>

                <div class="col-md-6">
                    <label for="gender" data-toggle="tooltip" title="Gender">Gender</label>
                    @select("Gender", "gender", [0 => "Male", 1 => "Female", 2 => "Other", 3 => "Prefer Not to Say"], ["id" => "gender"])
                </div>
                
                <div class="col-md-6">
                    <label for="country_code" data-toggle="tooltip" title="country code">Country code</label>
                    	@selectcountrycode("country_code", ["id" => "country_code"]) 
		        </div>

                <div class="col-md-6">
                    <label for="phone" data-toggle="tooltip" title="Phone">Phone</label>
                    @phone("mob", ["id"=>"mob"])
                </div>

                <div class="col-md-6">
                    <label for="mrn" data-toggle="tooltip" title="MRN">MRN</label>
                    <input type="text" class="form-control" name="mrn" id="mrn" value="">
                </div>

                <div class="col-md-6">
                    <label for="city" data-toggle="tooltip" title="City">City</label>
                    @text("city", ["id" => "city", "class" => "capitalize"])
                </div>

                <div class="col-md-6">
                    <label for="state" data-toggle="tooltip" title="State">State</label>
                    @selectstate("state", request()->input("state"))
                </div>

                <div class="col-md-6">
                    <label for="zipcode" data-toggle="tooltip" title="Zipcode">Zip Code</label>
                    @text("zipcode", ["id" => "zip"])
                </div>
                
                <div class="col-md-12">
                    <label for="address" data-toggle="tooltip" title="Address">Address</label>
                    <input type="text" class="form-control" name="address" id="address" value=" {{ $patient[0]->address}} ">
                </div>
            </div>
        </div> 
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <label for="physician_notes" data-toggle="tooltip" title="Physician Notes">Physician Notes</label>
                    <textarea class="form-control" name="physician_notes" id="physician_notes">{{ $patient[0]->address}} </textarea>
                </div>
            </div>
        </div>
        <div class="card-body"> 
            @php
                $selectedDeviceArray = json_decode($selected_Device, true) ?? [];
            @endphp
            @foreach($allDevices as $device)
                <div class="form-check"> 
                    <input 
                        type="checkbox" 
                        class="form-check-input device-checkbox"
                        name="devices[]" 
                        value="{{ is_array($device) ? $device['name'] : $device }}"     
                        onclick="updateSelectedDevices()"
                        {{ in_array($device, $selectedDeviceArray) ? 'checked' : '' }}
                    >
                    <label class="form-check-label">{{ is_array($device) ? $device['name'] : $device }}</label>
                    <!-- Hidden field to store selected values -->
                </div>
            @endforeach
        </div>
        <input type="hidden" name="selectedcheckbox" id="selectedcheckbox">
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
<div id="app"></div>
@endsection
@section('page-js')
    <script type="text/javascript">

        function updateSelectedDevices() {
            const selected = [];
            document.querySelectorAll('.device-checkbox:checked').forEach(cb => {
                selected.push(cb.value);
            });
            document.getElementById('selectedcheckbox').value = JSON.stringify(selected);
        }

        function populateForm(data, url) {
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response) {
                        $('#fname').val(response.static.fname || '');
                        $('#lname').val(response.static.lname || '');
                        $('#dob').val(response.static.dob ? formatDate(response.static.dob) : '');
                        // $('#gender').val(response.static.gender);
                        $('#gender').val(parseInt(response.static.gender)); // force to number
                        $('#address').val(response.static.address || '');
                        $('#city').val(response.static.city || '');
                        $('#state').val(response.static.state || '');
                        $('#zip').val(response.static.zipcode || '');
                        $('#mob').val(response.static.mob || '');
                        $('#mrn').val(response.static.mrn || '');
                        // Set country code if needed
                        $('#country_code').val(response.static.country_code || '');

                        // Optionally trigger change event if you need to dynamically load something
                        $('#state').trigger('change');
                    } else {
                        console.warn('Empty response for patient data.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching patient data:', error);
                }
            });
        }

        // Helper: format date as mm-dd-yyyy
        // function formatDate(dateStr) {
        //     const date = new Date(dateStr);
        //     if (isNaN(date)) return '';
        //     return `${String(date.getDate()).padStart(2, '0')}/${String(date.getMonth() + 1).padStart(2, '0')}/${date.getFullYear()}`;
        // }

        function formatDate(dateStr) {
            if (!dateStr) return '';
            const parts = dateStr.split('-');
            if (parts.length !== 3) return '';
            return `${parts[2]}/${parts[1]}/${parts[0]}`;  // dd/mm/yyyy
        }

        $(document).ready(function () {
            
            // Run once on page load in case checkboxes are pre-checked
            updateSelectedDevices();
            let patientId = $('#patient_id').val();
            if (patientId) {
                let formpopulateurl = `/patients/patient-edit/${patientId}/patientpopulate`; // Or set via route
                populateForm("", formpopulateurl);
            }
            const url = window.location.href;
            const parts = url.split("/");
            // const patientId = $('#patient_id').val(parts[5]);
            const serviceTypeId = $('#vendor_service_id').val(parts[6]);
            const vendorId = $('#vendor_service_location_id').val(parts[7]);


        });

        var onVendorPatientSaveData = function(formObj, fields, response) {
            var form_name = 'patient_vendor_form'; //fields.values.form_name;
            if (response.status == 200) {
                $("#vendor_patient_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Vendor Location data saved Successfully!</strong></div>';
                $("#vendor_patient_success").html(txt);
                $('#patient_vendor_form').trigger("reset");
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function() {
                    $("#vendor_patient_success").hide();
                }, 5000);

            }
        };
        form.ajaxForm("patient_vendor_form", onVendorPatientSaveData, function() {
            return true;
        });


    </script>
@endsection

<?php }else{ ?>
<!-- include("Ccm::monthly-monitoring.sub-steps.no-patient") -->
<?php } ?>