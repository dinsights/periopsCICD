@extends('Theme::layouts.master')
@section('page-css')

<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">


@endsection

@section('main-content')
<div class="breadcrumbs">
    <div class="row">
        <div class="col-md-11">
            <h4 class="card-title mb-3">Content Template</h4>
        </div>
        <div class="col-md-1">
            <a href="add-content-template">
                <i class="add-icons i-Split-Horizontal-2-Window" data-toggle="tooltip" data-placement="top" title="Add Content Template"></i>
                &nbsp;
                <i class="plus-icons i-Add" data-toggle="tooltip" data-placement="top" title="Add Content Template"></i>
            </a>
        </div>
    </div>
</div>

<!-- Flash Message Section for Success -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<!-- Flash Message Section for Errors -->
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $errors->first('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif


<div class="separator-breadcrumb border-top"></div>

 <div class="row mb-4">
    <div class="col-md-12 mb-4">
        <div class="card text-left">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="mailList" class="display table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <!-- <th>Content Name</th> -->
                            <th>Type</th> 
                            <!--th>Module</th>
                            <th>Sub Module</th>
                            <th>Stage</th>
                            <th>Step</th-->
                            <th>Last Modified By</th>
                            <th>Last Modified On</th>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
    <script src="{{asset('assets/js/datatables.script.js')}}"></script>
    <script type="text/javascript">
        
        var columns= [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'content_title', name: 'content_title', render: function(data, type, full, meta){
                            var name = "<span class='capital-first'>" + data + "</span>";
                            return name
                        }
                    },

                    {data: 'users.f_name', name: 'users.f_name',render: function(data, type, full, meta){
                        if(data!='' && data!='NULL' && data!=undefined){
                            return data + ' ' + full.users.l_name;
                        }else{return '';}
                        }
                    },

                    {data: 'updated_at', name: 'updated_at'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ];
                var url = $(location).attr('href');
                var secondLevelLocation = url.split('/').reverse()[1];
                if(secondLevelLocation == 'rpm') {
                    var table = util.renderDataTable('mailList', "{{ route('rpm-content-template') }}", columns, "{{ asset('') }}");  
                } else if(secondLevelLocation == 'ccm'){
                    var table = util.renderDataTable('mailList', "{{ route('ccm-content-template') }}", columns, "{{ asset('') }}");  
                } else if(secondLevelLocation == 'patients'){
                    var table = util.renderDataTable('mailList', "{{ route('patients-content-template') }}", columns, "{{ asset('') }}");  
                } 
        $(document).ready(function() {
            util.getToDoListData(0, {{getPageModuleName()}});
        });
    </script>
@endsection

 