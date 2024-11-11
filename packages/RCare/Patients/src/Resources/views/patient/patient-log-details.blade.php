@extends('Theme::layouts_2.to-do-master')

@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection

@section('main-content')
<div class="breadcrusmb">

<div class="row">
<div class="col-md-10">
<h4 class="card-title mb-2">Surgery Log</h4>
</div>
<div class="row mb-4">
    <div class="col-md-12 mb-4">
        <div class="card text-left">
            <div class="card-body">
            <!--  <a class="btn btn-success btn-sm " href="javascript:void(0)" id="addUser"> Add Role</a>    -->            
            @include('Theme::layouts.flash-message')
            <div id ="response-msg"></div>
            <div class="table-responsive">
            <table id="log-list" class="display table table-striped table-bordered nowrap" style="width: 100%;font-size: small;">
            <thead>
            <tr> 
            <th>Sr No.</th>
            <th>Record date</th>
            <th>Modified by</th>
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
    <script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
    <script src="{{asset('assets/js/datatables.script.js')}}"></script>
    <script src="{{asset('assets/js/tooltip.script.js')}}"></script>
    <script type="text/javascript">
        
        var getSurgeryPatientLogsList = function(action = null,fromdate = null,todate = null,userid = null) {
            var columns = [
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                
                {data: 'record_date', type: 'date-dd-mmm-yyyy', name: 'record_date',
                    "render":function (value) {
                        if (value === null) return "";
                        return moment(value).format('MM-DD-YYYY');
                    } 
                },
                
                
                {data: 'users.f_name', name: 'users.f_name',render: function(data, type, full, meta){
                    if(data!='' && data!='NULL' && data!=undefined){
                        return data + ' ' + full.users.l_name;
                    }else{return '';}
                    }
                },
                
                
                // {data: 'questions', name: 'questions', orderable: false, searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
            if(action==''){action=null;}  
            if(userid==''){userid=null;}                        
            if(fromdate==''){ fromdate=null; }
            if(todate==''){ todate=null; }
            util.renderDataTable('log-list',"/patients/surgery-log-list/" + action +"/" + fromdate + "/" + todate + "/" + userid + "/search", columns, "{{ asset('') }}");  
            console.log("/patients/surgery-log-list/" + action +"/" + fromdate + "/" + todate + "/" + userid + "/search");
           
        }
        $(document).ready(function() {  
            getSurgeryPatientLogsList();
        });
    </script> 
@endsection 
