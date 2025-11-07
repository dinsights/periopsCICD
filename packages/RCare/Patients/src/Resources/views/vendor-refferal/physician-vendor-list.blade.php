@extends('Theme::layouts_2.to-do-master')
@section('page-css')
    <style> 
        .disabled { 
            pointer-events: none; 
            cursor: default; 
        } 

        /* Order History */
        .timeline-container {
    position: relative;
    margin: 20px 0;
    padding-left: 40px;
}

.timeline-container::before {
    content: "";
    position: absolute;
    top: 0;
    left: 18px;
    width: 4px;
    height: 100%;
    background: #e9ecef;
    border-radius: 2px;
}

.timeline-item {
    position: relative;
    margin-bottom = 25px;
}

.timeline-icon {
    position: absolute;
    left: 0;
    top: 5px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    color: #fff;
    text-align: center;
    line-height: 36px;
    font-size: 18px;
    box-shadow: 0 0 0 3px #fff;
}

.timeline-content {
    background: #fff;
    padding: 12px 15px;
    margin: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    margin-left: 45px;
}

.timeline-title {
    font-weight: 600;
    color: #333;
    margin: 0;
}

.timeline-datetime {
    font-size: 0.85rem;
    color: #6c757d;
}

.timeline-notes {
    margin-top: 5px;
}

.timeline-extra {
    background: #f8f9fa;
    padding: 6px 10px;
    border-radius: 6px;
    margin-top: 8px;
    font-size: 0.9rem;
}


      

    </style>
@endsection
<?php 
        if(isset($patient) && count($patient)>0){ 
            $patient_id = $patient[0]->pid;
    ?>
@section('main-content')
<div class="separator-breadcrumb "></div>
<div class="row">
  <div class="col-md-12">
    <h4 class="card-title mb-2">Vendor Refferal History</h4>
  </div>
<input type="hidden" id="patient_id" name="patient_id" value="{{ $patient_id }}">
  <div class="col-md-12">
      @include('Patients::components.patient-basic-info')
  </div>
    <div class="col-md-12 mb-4">
      <div class="card text-left">
          <div class="card-body">
          <!--  <a class="btn btn-success btn-sm " href="javascript:void(0)" id="addUser"> Add Role</a>    -->            
          @include('Theme::layouts.flash-message')
          <div id ="response-msg"></div>
          <div class="table-responsive">
          <table id="physician-vendor-list" class="display table table-striped table-bordered nowrap" style="width: 100%;font-size: small;">
          <thead>
          <tr>
          <th>Sr No.</th>
          <th>Order Id</th>
          <th>Vendor Name</th>
          <th>Vendor Type</th>
          <th>Scheduled Date</th> 
          <th>Order Type</th>
          <th>Order Status</th>
          <th>Order Date</th>
          <th>Fax ID</th>
          <th>Devices</th>
          <th>Status</th>
          <th>Vendor Response</th>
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
<div id="app"></div>

<!-- Modal for vendor Order History List -->
<div class="modal fade" id="PhysicianResponseListModal" tabindex="-1" role="dialog" aria-labelledby="referralListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- XL size for wider table -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Vendor Order History</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <!-- ✅ Flex row for Order ID, Vendor Name, and Vendor Type -->
    <div class="d-flex flex-wrap mb-3" style="gap: 7rem;">
        <div>
            <strong>Order ID:</strong> <span id="modal-order-id">N/A</span>
        </div>
        <div>
            <strong>Vendor Name:</strong> <span id="modal-vendor-name">N/A</span>
        </div>
        <div>
            <strong>Vendor Type:</strong> <span id="modal-vendor-service">N/A</span>
        </div>
    </div>

    <!-- ✅ Dynamic Content Injected Here -->
                <div id="dynamic-order-details">
                    <!-- This will be filled via AJAX -->
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal" id="close_order">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection
@section('page-js')

<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script src="{{asset('assets/js/tooltip.script.js')}}"></script>
<script type="text/javascript">
var getPatientList = function(patient_id = null, surgery_date = null, status = null) {
   var columns = [
    { data: 'DT_RowIndex', name: 'DT_RowIndex' },
    {
        data: 'order_id',
        name: 'order_id',
        render: function(data, type, row, meta) {
            if (data && data.length > 10) {
            return data.substring(0, 10) + '...';
            }
            return data; // if it's shorter than 10, show as-is
        }
    },

    // ✅ Vendor Name
    {
        data: 'vendor_name',
        name: 'vendor_name',
        render: function(data) {
            return data || '';
        }
    },

    // ✅ Vendor Type
    {
        data: 'vendor_services',
        name: 'vendor_services',
        render: function(data) {
            return data || '';
        }
    },

    // ✅ Scheduled Date
    {
        data: 'schedule_start_date',
        name: 'schedule_start_date',
        render: function(data) {
            if (!data) return '';

            const date = new Date(data);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();

            return `${month}-${day}-${year}`;
        }
    },

    {
        data: 'order_type',
        name: 'order_type',
        render: function(data) {
            return data || '';
        }
    },

    {
        data: 'order_status',
        name: 'order_status',
        render: function(data) {
            return data || '';
        }
    },

    {data: 'record_date', type: 'date-dd-mmm-yyyy', name: 'record_date',
        "render":function (value) {
            if (value === null) return ""; 
            return moment(value).format('MM-DD-YYYY H:mm:ss');
        } 
    },

    // ✅ Fax ID
    {
        data: 'fax_id',
        name: 'fax_id',
        render: function(data) {
            return data || '—';
        }
    },

    // ✅ Devices
    {
        data: 'devices',
        name: 'devices',
        render: function(data) {
            return data || 'N/A';
        }
    },

    // ✅ Status
    {
        data: 'status',
        name: 'status',
        render: function(data) {
            return data || 'N/A';
        }
    },

    {
        data: 'order_id',
        name: 'vendor_response',
        orderable: false,
        searchable: false,
        render: function(data, type, row) {
            return `
                <button 
                    class="btn btn-primary btn-sm open-vendor-response-modal"
                    data-order-id="${data}"
                    data-vendor-name="${row.vendor_name || ''}"
                    data-vendor-service="${row.vendor_services || ''}"
                >
                    Vendor Order
                </button>
            `;
        }
    },

    // ✅ Action column (Preview/download icon)
    {
        data: 'action',
        name: 'action',
        orderable: false,
        searchable: false
    }
];
                  

    if(patient_id==''){ patient_id=null; }
    if(surgery_date==''){ surgery_date=null; }
    if(status==''){ status=null; }  

    util.renderDataTable(
        'physician-vendor-list',"/patients/physician-vendor-list/" + patient_id + "/" + surgery_date + "/" + status + "/physicianpatientvendorsearch",  columns, "{{ asset('') }}"
    );  
};

  $(document).ready(function(){
    var patient_id = $('#patient_id').val();
    var surgery_date = $('#surgery_date').val();
    var status =  $('#status').val(); 
    // alert(surgery_date);
    getPatientList(patient_id,null,null);
  });

$(document).on('click', '.open-vendor-response-modal', function() {
    var orderId = $(this).data('order-id');
    var vendorName = $(this).data('vendor-name');
    var vendorService = $(this).data('vendor-service');

    // Populate modal header info
    $('#modal-order-id').text(orderId);
    $('#modal-vendor-name').text(vendorName);
    $('#modal-vendor-service').text(vendorService);

    // Clear old dynamic data and show loading text
    $('#dynamic-order-details').html('<p>Loading...</p>');

    // Define URL template from blade, with a placeholder string
    var baseUrl = "{{ route('patient.getOrderDetails', ['orderId' => 'ORDERID_PLACEHOLDER']) }}";

    // Replace placeholder with actual orderId
    var url = baseUrl.replace('ORDERID_PLACEHOLDER', orderId);

$.ajax({
    url: url,
    type: 'GET',
    success: function(response) {
if (response.success && response.data.length > 0) {

    const orderHistory = response.data || [];
    const vendorResponses = response.vendor_responses || [];
    console.log(vendorResponses);

    // Reverse to show latest first
    response.data.reverse();

    let html = `<div class="timeline-container">`;

    response.data.forEach(function(item) {
        let createdAt = new Date(item.created_at).toLocaleString();
        let statusColor = "#17a2b8";// default color (blue)
        let icon = "📝";

        if (item.order_status === "completed") {
            statusColor = "#28a745"; // green
            icon = "✅";
        } 
        // else if (item.order_status === "cancelled") {
        //     statusColor = "#dc3545"; // red
        //     icon = "❌";
        // } 
        else if (item.order_status === "dispatched") {
            statusColor = "#007bff"; // default color (blue)
            icon = "📦";
        }else if (item.order_status === "in_progress") {
            statusColor = "#ffc107"; // yellow
            icon = "⏳";
        } else if (item.order_status === "new") {
            statusColor = "#17a2b8"; // teal
            icon = "📝";
        }

        html += `
        <div class="timeline-item">
            <div class="timeline-icon" style="background:${statusColor}">${icon}</div>
            <div class="timeline-content">
                <h6 class="timeline-title">${item.order_status.toUpperCase()}</h6>
                <p class="timeline-datetime">${createdAt}</p>
                <p class="timeline-notes"><b>Vendor Notes:</b> ${item.vendor_notes || 'No notes'}</p>
            </div>
        </div>`;
    });

    html += `</div>`; // close timeline-container

    // ✅ Add vendor responses table BELOW all timeline cards
    if (vendorResponses.length > 0) {
        html += `
        <div class="vendor-response-section ml-4">
            <h5 class="mb-3"><i class="fas fa-comments"></i> Vendor Responses</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Note</th>
                            <th>File</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        vendorResponses.forEach(function(resp, index) {
            html += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${resp.note || 'No note'}</td>
                    <td>
                        ${resp.file_path ? 
                            `<a href="${resp.file_path}" target="_blank" class="text-primary">${resp.description || 'View File'}</a>` 
                            : '<span class="text-muted">No file</span>'
                        }
                    </td>

    
                <td>${new Date(resp.created_at).getMonth() + 1}-${new Date(resp.created_at).getDate()}-${new Date(resp.created_at).getFullYear()}</td>
                </tr>
            `;
        });

        html += `
                    </tbody>
                </table>
            </div>
        </div>`;
    } else {
        html += `<p class="text-muted mt-4">No vendor responses found.</p>`;
    }

    // Inject all HTML at once
    $('#dynamic-order-details').html(html);

} else {
    $('#dynamic-order-details').html('<p class="text-muted">No order history found.</p>');
}

    },
    error: function() {
        $('#dynamic-order-details').html('<p class="text-danger">Failed to load data. Please try again later.</p>');
    }
});

    // Show modal
    $('#PhysicianResponseListModal').modal('show');
});



</script>
@endsection
<?php }else{ ?>
<!-- include("Ccm::monthly-monitoring.sub-steps.no-patient") -->
<?php } ?>