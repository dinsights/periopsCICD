@extends('Theme::layouts_2.to-do-master')

@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">

    <style>
        /* ✅ Custom modal width for file upload modal */
        .custom-modal-width {
            max-width: 95% !important;
            width: 95% !important;
        }

          /* Prevent last_access_time column content from wrapping */
    #uploaded-files-table td:nth-child(3) {
        white-space: nowrap;
    }
    </style>
@endsection


@section('main-content')
<div class="breadcrusmb">
<div class="row">
<div class="col-md-10">
<h4 class="card-title mb-2">Vendor Referral Order</h4>
</div>
<div class="col-md-2">
<!-- <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addPatient">Add New Patient</a>   -->
</div>
</div>
<!-- ss -->
<div id="msg"></div>

</div>
<div class="separator-breadcrumb border-top"></div>
<!-- include('Rpm::patient.filter-practice-patient') -->
<div class="row mb-4">
    <div class="col-md-12 mb-4">
        <div class="card text-left">
            <div class="card-body">
            <!--  <a class="btn btn-success btn-sm " href="javascript:void(0)" id="addUser"> Add Role</a>    -->            
            @include('Theme::layouts.flash-message')
            <div id ="response-msg"></div>
            <div class="table-responsive">
            <table id="patients-referral-list" class="display table table-striped table-bordered nowrap" style="width: 100%;font-size: small;">
            <thead>
            <tr>
            <th>Sr No.</th>
            <th>Patient</th>
            <th>Physician</th>
            <th>Vendor Services</th>
            <th>From</th>
            <th>Fax ID</th>
            <th>Status</th>
            <th>Order ID</th>
            <th>Order Status</th>
            <th>Vendor Notes </th>
            <th>Order Type</th>
            <th>Device Name</th>
            <th>Record Date</th>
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

<!-- Vendor Details Modal -->
<div class="modal fade" id="vendorDetailsModal" tabindex="-1" role="dialog" aria-labelledby="vendorDetailsLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="vendorDetailsLabel">Order Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <div class="modal-body">
        <!-- Order Preview --> 
        <div class="mb-3">
          <input type="hidden" name="order_ref_hid_id" id="order_ref_hid_id">
          <input type="hidden" name="order_ref_via" id="order_ref_via">
          <input type="hidden" name="patient_id" id="patientId">
            <label><strong>Order Preview:</strong></label>
            <div class="border p-2" style="height:400px; ">
                <!-- Embed PDF / iframe / image overflow:auto;" -->
                <iframe id="pdfPreview" src="" style="width:100%; height:100%;" frameborder="0"></iframe>
            </div>
            <a href="#" id="pdfDownload" class="btn btn-primary mt-2" target="_blank">Download</a>
        </div>
               
        <!-- Order Information -->
        <div class="border p-3">
          <div class="row">
            <div class="col-md-6">
              <p><strong>Patient Name:</strong> <span id="patientName"></span></p>
              <p><strong>Physician Name:</strong> <span id="physicianName"></span></p>
              <p><strong>Vendor:</strong> <span id="vendorName"></span></p>
              <p><strong>Order Date:</strong> <span id="orderDate"></span></p>
            </div>
            <div class="col-md-6">
              <p><strong>Order Type:</strong> <span id="orderType"></span></p>
              <!-- <p><strong>Fax Status:</strong> <span id="faxStatus"></span></p> -->
              <p>
                <strong>Status:</strong> 
                <select id="orderStatus" class="form-control" name="order_status">
                  <option value="new">New</option>
                  <option value="in_progress">In Progress</option>
                  <option value="dispatched">Dispatched</option>
                  <option value="completed">Completed</option>
                </select>
              </p>
            </div>
          </div>
          <!-- Vendor Note -->
          <div class="form-group">
            <label for="vendorNote"><strong>Vendor Note:</strong></label>
            <textarea id="vendorNote" class="form-control" rows="3"></textarea>
          </div>
          <button type="button" class="btn btn-primary" id="saveOrder">Save</button>
        </div>
        <br>
        <!-- Respond to Physician -->
        <div class="border p-3">
          <h6>Respond to Physician</h6>
          <div class="form-group">
            <label for="physicianNote">Note to Physician:</label>
            <textarea id="physicianNote" name="physician_note" class="form-control" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label for="description">Description:</label>
            <input id="description" name="description" class="form-control">
          </div> 
          <div class="form-group">
            <label for="uploadFile">Upload File:</label>
            <input type="file" id="uploadFile" name="upload_file" class="form-control-file">
          </div>
          <button type="button" class="btn btn-success" id="sendResponse">Send Response</button>
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
      
    </div>
  </div>
</div>

<div id="modal-loader" class="tex-t-center" style="display:none;position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); z-index:1051;">
    <img src="/images/loading.gif" width="120" height="120">
</div>

@endsection  


@section('page-js')
<script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
<script src="{{ asset('assets/js/datatables.script.js') }}"></script>
<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script src="{{ asset('assets/js/tooltip.script.js') }}"></script>

<script type="text/javascript">



    var renderVendorsReferalList = function () {
        var columns = [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'patient', name: 'patient', render: data => data || 'N/A' },
            { data: 'physician', name: 'physician', render: data => data || 'N/A' },
            { data: 'vendor_services', name: 'vendor_services', render: data => data || 'N/A' },
            { data: 'fax_from', name: 'fax_from', render: data => data || 'N/A' },
            { data: 'fax_id', name: 'fax_id', render: data => data || '—' },
            { data: 'status', name: 'status', render: data => data || 'N/A' }, // ✅ NEW COLUMN
            { data: 'order_id', name: 'order_id', render: data => data || 'N/A' }, // ✅ NEW COLUMN    
            { 
                data: 'order_status', 
                name: 'order_status', 
                render: data => {
                    if (!data) return 'N/A';
                    let formatted = data.replace(/_/g, " ");
                    return formatted.charAt(0).toUpperCase() + formatted.slice(1);
                } 
            },
            { data: 'vendor_notes', name: 'vendor_notes', render: data => data || 'N/A' }, // ✅ NEW COLUMN
            { data: 'order_type', name: 'order_type', render: data => data || 'N/A' }, // ✅ NEW COLUMN
            { data: 'devices', name: 'devices', render: data => data || 'N/A' },
            { data: 'record_date', type: 'date-dd-mmm-yyyy', name: 'record_date',
                    "render":function (value) {
                        if (value === null) return "";
                        return moment(value).format('MM-DD-YYYY');
                    } 
            },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ];
        util.renderDataTable('patients-referral-list',"{{ route('patients_referral_list') }}",columns,"{{ asset('') }}");
    };

  $(document).on('click', '.detalisVendorModal', function() {
      let ref = $(this).data("id");
      let parts = ref.split("/");

      let Id   = parts[0]; // "4"
      let type = parts[1]; // "sent_via_portal"

      // Show modal
      $("#vendorDetailsModal").modal("show");
      $("#order_ref_hid_id").val(Id);
      $("#order_ref_via").val(type);

      // Clear previous data including iframe
      $("#patientName, #physicianName, #vendorName, #orderDate, #orderType").text("");
      $("#vendorNote, #physicianNote").val("");
      $("#pdfPreview").attr("src", "");          // Clear iframe
      $("#pdfDownload").attr("href", "#");      // Clear download link

      // Fetch details from backend
      $.ajax({
          url: "/org/vendors/" + Id + "/" + type + "/details",  // create this route in Laravel
          type: "GET",
          success: function (data) {
              // Fill modal fields
              $("#pdfPreview").attr("src", data.pdf_url);
              $("#pdfDownload").attr("href", data.pdf_url);
              $("#patientId").val(data.patient_id);
              $("#patientName").text(data.patient_name);
              $("#physicianName").text(data.physician_name);
              $("#vendorName").text(data.vendor_name);
              $("#orderDate").text(data.order_date);
              $("#orderType").text(data.order_type); 
              $("#orderStatus").val(data.status);
              if (data.status === 'completed') {
                  $("#orderStatus").prop('disabled', true);
              } else {
                  $("#orderStatus").prop('disabled', false);
              }
              $("#vendorNote").val(data.vendor_note);
              $("#physicianNote").val(data.note_to_physicians);
          },
           error: function(xhr, status, error) {
              // Simple error handling
              alert("Failed to load vendor details. Please try again.");
              console.error("AJAX Error:", status, error);
          }
      });
  });

  $(document).on('click', '#pdfDownload', function(e) {
    e.preventDefault(); // prevent default anchor behavior

    // Get the current PDF URL from the iframe
    let fileUrl = $("#pdfPreview").attr("src");

    // Create a temporary link element
    let a = document.createElement('a');
    a.href = fileUrl;

    // Extract filename from URL or set a default
    let filename = fileUrl.split("/").pop() || "document.pdf";
    a.download = filename;

    // Append to body, click, then remove
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
});

// Save button
$("#saveOrder").on("click", function () {
    let payload = {
        id: $("#order_ref_hid_id").val(),
        type: $("#order_ref_via").val(),
        patient_id: $("#patientId").val(),
        status: $("#orderStatus").val(),
        vendor_note: $("#vendorNote").val()
    };

    $.ajax({
        url: "/org/vendors/save-referral-details", // 👉 backend route
        type: "POST",
        data: payload, 
        success: function () {
            alert("Details saved successfully!");
            renderVendorsReferalList();
            // ✅ Reset modal fields
            // $("#order_ref_hid_id").val("");
            // $("#order_ref_via").val("");
            // $("#patientId").val("");
            // $("#orderStatus").val("");
            // $("#vendorNote").val("");
            // $("#physicianNote").val("");
            // $("#uploadFile").val("");

            // Reset text labels
            // $("#patientName, #physicianName, #vendorName, #orderDate, #orderType").text("");

            // Reset pdf preview
            // $("#pdfPreview").attr("src", "");
            // $("#pdfDownload").attr("href", "#");

            // ✅ Close modal
            // $("#vendorDetailsModal").modal("hide");
        }
    });
});


$('#sendResponse').on('click', function() {
    let formData = new FormData();
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
    formData.append('id', $('#order_ref_hid_id').val());
    formData.append('type', $("#order_ref_via").val());
    formData.append('patient_id', $('#patientId').val());
    formData.append('physician_note', $('#physicianNote').val());
    formData.append('description', $('#description').val());

    let fileInput = $('#uploadFile')[0].files[0];
    if (fileInput) {
        formData.append('upload_file', fileInput);
    }

    // ✅ Show loader
    $("#modal-loader").show();

    $.ajax({
        url: '/org/vendors/physician/response',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(data) {
            alert(data.message);
            renderVendorsReferalList();

            // ✅ Reset modal fields
            $('#physicianNote').val('');
            $('#uploadFile').val('');
            $('#order_ref_hid_id').val('');
            $('#order_ref_via').val('');
            $('#patientId').val('');
            $('#pdfPreview').attr('src', ''); 
            $('#pdfDownload').attr('href', '#'); 
            $('#vendorDetailsModal').modal('hide');
        },
        error: function(xhr) {
            alert("Failed to send response. Please try again.");
            console.error(xhr.responseText);
        },
        complete: function() {
            // ✅ Hide loader in both success/error cases
            $("#modal-loader").hide();
        }
    });
});




renderVendorsReferalList();
</script>
@endsection
