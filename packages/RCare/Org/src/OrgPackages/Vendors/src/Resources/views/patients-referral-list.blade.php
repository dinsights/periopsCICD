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
<h4 class="card-title mb-2">Vendor Order Referral</h4>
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
        { data: 'patient', name: 'patient', orderable: false, searchable: false, render: data => data || 'N/A' },
        { data: 'physician', name: 'physician', orderable: false, searchable: false, render: data => data || 'N/A' },
        { data: 'vendor_services', name: 'vendor_services', render: data => data || 'N/A' },
        { data: 'fax_from', name: 'fax_from', render: data => data || 'N/A' },
        { data: 'fax_id', name: 'fax_id', render: data => data || '—' },
        { data: 'status', name: 'status', render: data => data || 'N/A' }, // ✅ NEW COLUMN
        { data: 'order_id', name: 'order_id', render: data => data || 'N/A' }, // ✅ NEW COLUMN    
        { data: 'order_status', name: 'order_status', render: data => data || 'N/A' }, // ✅ NEW COLUMN
        { data: 'order_type', name: 'order_type', render: data => data || 'N/A' }, // ✅ NEW COLUMN
        { data: 'devices', name: 'devices', orderable: false, searchable: false, render: data => data || 'N/A' },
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

  

renderVendorsReferalList();
</script>
@endsection
