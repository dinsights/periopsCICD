@extends('Theme::layouts_2.to-do-master')
@section('page-css')
    <style> 
        .disabled { 
            pointer-events: none; 
            cursor: default; 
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
          <th>Execution Time</th>
          <th>Order Type</th>
          <th>Order Status</th>
          <th>Record Date</th>
          <th>Fax ID</th>
          <th>Devices</th>
          <th>Status</th>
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
@endsection
@section('page-js')

<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/datatables.script.js')}}"></script>
<script src="{{asset('assets/js/tooltip.script.js')}}"></script>
<script type="text/javascript">
var getPatientList = function(patient_id = null, surgery_date = null, status = null) {
   var columns = [
    { data: 'DT_RowIndex', name: 'DT_RowIndex' },
    { data: 'order_id', name:'order_id'},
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


    // ✅ Execution Time
    {
        data: 'schedule_time',
        name: 'schedule_time',
        render: function(data) {
            return data || '';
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

     {
    data: 'record_date',
    name: 'record_date',
    render: function(data) {
        if (!data) return '';

        const date = new Date(data);
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();

        let hours = date.getHours();
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const ampm = hours >= 12 ? 'PM' : 'AM';

        hours = hours % 12;
        hours = hours ? hours : 12; // the hour '0' should be '12'
        const formattedTime = `${hours}:${minutes} ${ampm}`;

       // return `${day}-${month}-${year}`;
       return `${month}-${day}-${year}  ${formattedTime}`;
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
</script>
@endsection
<?php }else{ ?>
<!-- include("Ccm::monthly-monitoring.sub-steps.no-patient") -->
<?php } ?>