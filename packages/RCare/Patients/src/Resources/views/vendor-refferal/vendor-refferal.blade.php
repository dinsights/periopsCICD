<div id="error-msg" class="alert alert-danger" style="display:none;"></div>
<div id="success-msg" class="alert alert-success mt-3" style="display:none; position:relative; z-index:1061;"></div>
<div class="card-body">
<form action="{{ route('patient.vendorpatient.save') }}" method="POST" name="patient_vendor_reffer_form" id="patient_vendor_reffer_form">  
    @csrf     
    <div class="row" id="patient_vendor_reffer_form_page">   
        <div class="col-md-12  form-group mb-3">
        <label for="Vendor_type">Select Vendor Type <span class='error'>*</span></label>
            @selectvendortype("vendor_type",["id" => "vendor_type_patient"])
        </div>
    
        <div class="col-md-12 form-group mb-3" id="show_needed_vendor">
        <label for="f_name"><span class="error">*</span> Recommended Vendor</label> 
        @selectvendor("vendor_id",["id"=>"vendor_id"]) 
        </div>  

        <div class="col-md-12 form-group mb-3" id="show_all_vendor" style="display:none">
        <label for="f_name"><span class="error">*</span> All Vendor</label> 
        @selectvendor("all_vendor_id",["id"=>"all_vendor_id"])
        </div> 

        <div class="col-md-12  form-group mb-3" id="edit_patient_modal" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Patient Details</h4>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label for="practicename">Clinic <span class="error">*</span></label>
                            @selectpracticespcp("edit_practice_id", ["id" => "edit-practices", 'disabled' => true])
                            @hidden("practice_id", ["id" => "edit-input-practices"])
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label for="providername">Physician <span class="error">*</span></label>
                            @selectpcpprovider("edit_provider_id", ["id" => "edit-provider", 'disabled' => true]) 
                            @hidden("provider_id", ["id" => "edit-input-provider"])
                        </div>
                        <div class="col-md-3 form-group mb-3">
                            <label for="fname"><span class="error">*</span> First Name</label>
                            @text("fname", ["id" => "edit-fname", "class" => "capital-first", 'readonly' => true])
                        </div>
                        <div class="col-md-3 form-group mb-3">
                            <label for="lname"><span class="error">*</span> Last Name</label>
                            @text("lname", ["id" => "edit-lname", "class" => "capital-first", 'readonly' => true])
                        </div>
                        <div class="col-md-3 form-group mb-3">
                            <label for="mname">Middle Name</label>
                            @text("mname", ["id" => "edit-mname", "class" => "capital-first", 'readonly' => true])
                        </div>
                        <div class="col-md-3 form-group mb-3">
                            <label for="suffix">Suffix</label>
                            @text("suffix", ["id" => "edit-suffix", "class" => "capital-first", 'readonly' => true])
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label><span class="error">*</span> Date of Birth</label>
                            @date("dob", ["id" => "edit-dob", 'readonly' => true])
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label><span class="error">*</span> Gender</label>
                            @select("Gender", "gender", [0 => "Male", 1 => "Female", 2 => "Other", 3 => "Prefer Not to Say"], ['id' => 'edit-gender', 'disabled' => true])
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group mb-3">
                            <label>Country Code</label>
                            @selectcountrycode("country_code", ["id" => "edit-country_code", 'readonly' => true]) 
                        </div>
                        <div class="col-md-4 form-group mb-3">
                            <label for="mob"><span class="error">*</span> Contact Number</label>
                            @phone("mob", ["id"=> "edit-number", 'readonly' => true])
                        </div>
                        <div class="col-md-4 form-group mb-3">
                            <label for="email"><span class="error">*</span> Email Address</label>
                            @email("email", ["id" => "edit-email", "class" => "email", 'readonly' => true])
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label for="surgeryname">Surgery <span class="error">*</span></label> 
                            @selectsurgery("surgery_id",["id" =>"edit-surgery-name","placeholder" => "Enter Surgery Name", 'disabled' => true])
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label for="surgeryDate">Surgery Date <span class="error">*</span></label>
                            @date("surgery_date", ["placeholder" => "Enter Surgery Date","id"=>"edit-surgery-date", 'readonly' => true])
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <input type="hidden" id="edit_hidden_patient_id" name="hidden_patient_id">
                    <input type="hidden" id="ref_via" name="ref_via">
                    <div class="row">
                        <div class="col-md-12 form-group mb-3">
                        <label for="comments">Comments</label><br>
                        <textarea name="comment" class="form-control" id="comment"></textarea>  
                            <div class="invalid-feedback comments_error"></div>  
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label for="relevant_clinical_notes">Relevant clinical notes</label><br>
                            <textarea name="relevant_clinical_notes" class="form-control" id="relevant_clinical_notes"></textarea>  
                            <div class="invalid-feedback relevant_clinical_notes_error"></div>  
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label for="site_specific_instructions">Site specific instructions</label><br>
                            <textarea name="site_specific_instructions" class="form-control" id="site_specific_instructionsment"></textarea>  
                                <div class="invalid-feedback site_specific_instructions_error"></div>  
                        </div> 
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label>Scheduled start date <span style="color:red">*</span> </label>
                                @date("schedule_start_date", ["placeholder" => "mm/dd/yyyy","id"=>"schedule_start_date"])     
                        </div>
                        <div class="col-md-6 form-group mb-3"> 
                            <label for="time">Execution Time (CST) <span style="color:red">*</span></label>     
                                @timetext("schedule_time",["id" => "schedule_time"]) 
                        </div>
                        <div class="col-md-5 form-group mb-3">
                            <div id="device-container" class="mt-3">
                                <label>Select Devices <span style="color:red">*</span></label>
                                <div id="device_list"></div> {{-- This will be populated dynamically --}}
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
            <div class="card-footer text-right" id="preview_vendor">
                <button type="button" class="btn btn-primary" data-toggle="modal" id="preview_vendor_btn">PDF Preivew</button>
            </div>
        </div>
        </div> 
    </div> 
    <!-- Place this outside the form -->
    <div id="pdfPreviewContainer" style="display:none;"></div>
    <!-- <div id="error-msg" class="alert alert-danger mt-3" style="display:none;"></div> -->
    <div class="card-footer text-right" id="save_vendor"  style="display:none">
        <button type="submit" class="btn btn-primary m-1" id="send_fax">Send via E-fax</button>
        <button type="submit" class="btn btn-primary m-1" id="send_portal">Send to Vendor Portal</button>
        <button type="button" class="btn btn-outline-secondary m-1" id="remove_preview_btn">back</button>
    </div>
</form>
</div>

<div id="modal-loader" class="text-center" style="display:none;position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); z-index:1051;">
    <img src="/images/loading.gif" width="120" height="120">
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript"> 

$("#preview_vendor_btn").click(function() {
    // Hide the form
    $("#patient_vendor_reffer_form_page").hide(); 
    $("#row_patient_name").hide();
    // Show preview container
    $("#pdfPreviewContainer").show();
    $("#save_vendor").show(); 
    const formData = gatherFormData();
    generatePdfPreview(formData); // ✅ will insert iframe into #pdfPreviewContainer
}); 

$("#remove_preview_btn").click(function() {
    $("#patient_vendor_reffer_form_page").show();
    $("#row_patient_name").show();
    $("#pdfPreviewContainer").hide().empty(); // remove iframe
    $("#preview_vendor").show();
    $("#save_vendor").hide();

    $("#error-msg").hide().empty(); // ✅ Reset error box on close
    $("#ref_via").val(""); // ✅ Reset hidden field
});

     //   $("#send_portal").click(function(){
      //      $("#ref_via").val("sent_via_portal");
      //  }); 

      //  $("#send_fax").click(function(){ 
      //      $("#ref_via").val("sent_via_fax");
       // });

function scrollToModalTop() {
    const modalBody = $("#select_vendor_modal .modal-body");
    if (modalBody.length) {
        modalBody.animate({ scrollTop: 0 }, "slow");
    }
}
function submitReferral(refVia) {
    $("#ref_via").val(refVia);
    $("#error-msg").hide().empty();
    $("#success-msg").hide().empty();

    const form = $("#patient_vendor_reffer_form");
    const url = form.attr("action");
    const formData = form.serialize();

    $.ajax({
        url: url,
        type: "POST",
        data: formData,

        beforeSend: function () {
            // Show loader inside modal
            $("#modal-loader").show();
        },

        success: function (response) {
            $("#modal-loader").data("ajaxResponse", response);
        },

        error: function (xhr) {
            let errorData = { success: false, message: "", errors: {} };

            if (xhr.status === 422) {
                const res = xhr.responseJSON || {};
                errorData.message = res.message || "Validation failed";
                errorData.errors = res.errors || {};
            } else {
                errorData.message = "An unexpected error occurred.";
            }

            $("#modal-loader").data("ajaxResponse", errorData);
        },
        complete: function () {
            $("#modal-loader").hide();

            const response = $("#modal-loader").data("ajaxResponse");
            if (!response) return;

            if (response.success) {
                $("#success-msg").text(response.message).show();

                // 🔹 Delay scroll to allow DOM to update
                setTimeout(function () {
                    scrollToModalTop();
                }, 200);

                // Hide modal after 2s (optional)
                setTimeout(function () {
                    $("#select_vendor_modal").modal("hide");
                    form[0].reset();
                    $("#success-msg").hide().empty();
                }, 2000);

            } else {
                $("#success-msg").hide();
                $("#error-msg")
                    .html('<div class="alert alert-danger">' + response.message + "</div>")
                    .show();

                if (response.errors) {
                    displayValidationErrors(response.errors);
                }

                // 🔹 Delay scroll so error is visible
                setTimeout(function () {
                    scrollToModalTop();
                }, 200);
            }

            $("#modal-loader").removeData("ajaxResponse");
        }

    });
}



function displayValidationErrors(errors) {
    $(".invalid-feedback").remove(); 
    $(".form-control").removeClass("is-invalid");

    $.each(errors, function(field, messages) {
        const input = $(`[name="${field}"]`);
        if(input.length) {
            input.addClass("is-invalid");
            input.after(`<div class="invalid-feedback">${messages[0]}</div>`);
        }
    });
}


// Hook buttons to use the above logic
$("#send_portal").click(function (e) {
    e.preventDefault(); // prevent form submit
    submitReferral("sent_via_portal");
});

$("#send_fax").click(function (e) {
    e.preventDefault(); // prevent form submit
     submitReferral("sent_via_fax");
});

function gatherFormData() {
    // Set vendor_type using logic before return
    let vendor_type_recommanded = $("#vendor_id option:selected").text();
    console.log("vendor_type_recommanded",vendor_type_recommanded);
    let vendor_type_all = $("#all_vendor_id option:selected").text();
    console.log("vendor_type_all",vendor_type_all);
    let vendor_name = vendor_type_recommanded !=='Other' ? vendor_type_recommanded : vendor_type_all;
     // ✅ Log before returning
    // console.log(vendor_name, "from conditional logic above");
    return {
        patient: {
            id: $("#edit_hidden_patient_id").val(),
            fname: $("#edit-fname").val(),
            lname: $("#edit-lname").val(),
            mname: $("#edit-mname").val(),
            suffix: $("#edit-suffix").val(),
            dob: $("#edit-dob").val(),
            gender: $("#edit-gender option:selected").text(),
            country_code: $("#edit-country_code").val(),
            number: $("#edit-number").val(),
            email: $("#edit-email").val(),
            practices: $("#edit-practices option:selected").text(),
            provider: $("#edit-provider option:selected").text(),
        },
        vendor_type: $("#vendor_type_patient option:selected").text(),
        vendor_name: vendor_name, // from conditional logic above
        surgery_name: $("#edit-surgery-name option:selected").text(),
        surgery_date: $("#edit-surgery-date").val(),
        schedule_start_date: $("#schedule_start_date").val(),
        schedule_time: $("#schedule_time").val(),
        devices: getSelectedDevices(),
        comment: $("#comment").val(),
        relevant_clinical_notes: $("#relevant_clinical_notes").val(),
        site_specific_instructions: $("#site_specific_instructionsment").val()
    };
}

function getSelectedDevices() {
    let selectedDevices = [];
    $("input.form-check-input[name^='device_id']:checked").each(function() {
        // safer way: use the label connected with 'for'
        let label = $(`label[for='${$(this).attr("id")}']`).text().trim();
        selectedDevices.push(label);
    });
    return selectedDevices;
}


function generatePdfPreview(data) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ unit: 'pt', format: 'letter' });
    let y = 60;

    const img = new Image();
    img.src = '/assets/images/logo.png';
    img.onload = () => {
        const imgWidth = 100;
        const pageWidth = doc.internal.pageSize.getWidth();
        const centerX = (pageWidth - imgWidth) / 2;
        doc.addImage(img, 'PNG', centerX, 30, imgWidth, 50);
        y = 100;
        drawContent();
    };

    function formatDateMMDDYYYY(dateStr) {
        if (!dateStr) return '';
        const date = new Date(dateStr);
        if (isNaN(date)) return ''; // invalid date check

        let mm = String(date.getMonth() + 1).padStart(2, '0');
        let dd = String(date.getDate()).padStart(2, '0');
        let yyyy = date.getFullYear();

        return `${mm}-${dd}-${yyyy}`;
    }

    function drawContent() {
        const blue = '#007bff';
        const black = '#333';
        const pageWidth = doc.internal.pageSize.getWidth();
        const centerX = pageWidth / 2;

        // Header
        doc.setFontSize(17);
        doc.setTextColor(blue);
        doc.setFont('Helvetica', 'bold');
        doc.text('Periops Ortho', centerX, y, { align: 'center' });
        y += 20;

        doc.setDrawColor(blue);
        doc.setLineWidth(1);
        doc.line(40, y, pageWidth - 40, y);
        y += 20;

        doc.setFontSize(14);
        doc.setTextColor(black);
        doc.setFont('Helvetica', 'bold');
        doc.text('Patient Vendor Referral', centerX, y, { align: 'center' });
        y += 10;

        doc.setDrawColor(blue);
        doc.line(40, y, pageWidth - 40, y);
        y += 20;

        doc.setFontSize(12);
        doc.setTextColor(black);

        function drawRow(label, value) {
            doc.setFont('Helvetica', 'bold');
            doc.text(label + ':', 40, y);
            doc.setFont('Helvetica', 'normal');
            doc.text(value || '', 210, y);
            y += 20;
        }

        drawRow('Patient Name', `${data.patient.fname} ${data.patient.lname}`);
        drawRow('Email', data.patient.email || 'N/A');
        drawRow('Mobile', `${data.patient.country_code} ${data.patient.number}`);
        // usage in your code
        drawRow('DOB', formatDateMMDDYYYY(data.patient.dob) || '');
        drawRow('Gender', data.patient.gender || '');
        drawRow('Surgery Name', data.surgery_name || '');
        drawRow('Surgery Date', formatDateMMDDYYYY(data.surgery_date) || '');
        drawRow('Vendor Name', data.vendor_name || '');
        drawRow('Vendor Type', data.vendor_type || '');
        drawRow('Scheduled Date', formatDateMMDDYYYY(data.schedule_start_date) || '');
        drawRow('Execution Time (CST)', data.schedule_time || '');
        drawRow('Comments', data.comment || 'N/A'); 
        drawRow('Relevant Clinical Notes', data.relevant_clinical_notes || 'N/A');
        drawRow('Site Specific Instructions', data.site_specific_instructions || 'N/A');

        if (Array.isArray(data.devices) && data.devices.length) {
            doc.setFont('Helvetica', 'bold');
            doc.text('Devices:', 40, y);
            y += 20;
            doc.setFont('Helvetica', 'normal');
            data.devices.forEach(device => {
                doc.text(`• ${device}`, 60, y);
                y += 20;
            });
            y += 10;
        }

        y += 30;
        drawRow('Date', new Date().toLocaleDateString());
        y += 20;
        doc.setDrawColor(0);
        doc.setLineWidth(0.5);
        doc.line(40, y, 200, y);
        y += 15;
        doc.text('Signature', 40, y);

        // Show PDF preview in iframe
        const pdfBlob = doc.output('blob');
        const pdfUrl = URL.createObjectURL(pdfBlob);

        let iframe = document.createElement('iframe');
        iframe.style.width = '100%';
        iframe.style.height = '600px';
        iframe.style.border = '1px solid #ccc';
        iframe.src = pdfUrl;

        // Append iframe to dedicated container
        const container = document.getElementById('pdfPreviewContainer');
        container.innerHTML = ''; // clear previous preview
        container.appendChild(iframe);
    }
}
</script>