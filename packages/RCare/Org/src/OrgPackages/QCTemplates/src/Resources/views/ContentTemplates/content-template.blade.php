@extends('Theme::layouts_2.to-do-master')
@section('page-css')

<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">


@endsection

@section('main-content')

<div class="breadcrusmb">

<div class="row">
                <div class="col-md-11">
                   <h4 class="card-title mb-3">Content Template</h4>
                </div>
                <div class="col-md-1">
                 <a class="" href="add-content-template"><i class="add-icons i-Split-Horizontal-2-Window" data-toggle="tooltip" data-placement="top" title="Add Content Template" style="margin-right:-7px"></i>&nbsp;<i class="plus-icons i-Add" data-toggle="tooltip" data-placement="top" title="Add Content Template"></i></a> 
                </div> 
              </div>
   <!-- ss -->             
</div>
<div id = "msg"></div>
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
                            <th>Type</th> 
                            <th>Mandatory Module</th> 
                            <th>Created At</th>
                            <!-- <th>Clinic</th> 
                            <th>Physician</th> 
                            <th>Surgeries</th>  -->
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
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
    <script src="{{asset('assets/js/datatables.script.js')}}"></script>
    <script type="text/javascript">
        var getTemplateList = function() {
                var columns= [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'content_title', name: 'content_title', render: function(data, type, full, meta){
                            var name = "<span class='capital-first'>" + data + "</span>";
                            return name
                        }
                    },
                    {data: 'mandatory_module', name: 'mandatory_module', render: function(data, type, full, meta) {
                            if (data == 1) {
                                return 'Yes';
                            }
                            return '';
                        }
                    },
                     {data: 'created_at',type: 'date-dd-mm-yyyy h:i:s', name: 'created_at',"render":function (value) {
                   if (value === null) return "";
                        return util.viewsDateFormatWithTime(value);
                    }
                },
                    // {
                    //     data: 'clinic_templates',
                    //     name: 'clinic_templates',
                    //     render: function(data, type, full, meta) {
                    //         if (data && data.length > 0) {
                    //             let names = data.map(ct => 
                    //                 ct.clinic?.name
                    //             ).filter(name => name !== 'undefined undefined').join(', ');

                    //             return names || '-';
                    //         } 
                    //         return '-';
                    //     }
                    // },
                    // {
                    //     data: 'physician_templates',
                    //     name: 'physician_templates',
                    //     render: function(data, type, full, meta) {
                    //         if (data && data.length > 0) {
                    //             let names = data.map(pt => 
                    //                 pt.provider?.users_physician?.f_name + ' ' + pt.provider?.users_physician?.l_name
                    //             ).filter(name => name !== 'undefined undefined').join(', ');

                    //             return names || '-';
                    //         } 
                    //         return '-';
                    //     }
                    // },
                    // {
                    //     data: 'surgery_templates',
                    //     name: 'surgery_templates',
                    //     render: function(data, type, full, meta) {
                    //         if (data && data.length > 0) {
                    //             let names = data.map(st => 
                    //                 st.surgery?.name
                    //             ).filter(name => name !== 'undefined undefined').join(', ');

                    //             return names || '-';
                    //         } 
                    //         return '-';
                    //     }
                    // },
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
        }
        $(document).ready(function() {
            getTemplateList();
            // util.getToDoListData(0, {{getPageModuleName()}});
        });
        $('body').on('click', '.deleteTemplate', function () {
            var pass_data = $(this).data('id');
            var data = pass_data.split("/");
            var id = data[0]; 
            var status = data[1]; 
            if(status == 1){
                var checkstr = confirm("Are you sure you want to deactivate this template record?");
                var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                        '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                        '<strong> Template deactivated successfully!</strong></div>';     
                    
            }else{
                var checkstr = confirm("Are you sure you want to activate this template record?");  
                var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                        '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                        '<strong> Template activated successfully!</strong></div>';     
                      
            }
            if(checkstr == true){ 
                $.ajax({
                    type: "get",
                    url: "/patients/delete-content-template/"+ id,
                    success: function (data){
                    getTemplateList(); 
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);
                    $("#msg").html(txt);
                    $("#msg").show();
                    // Hide the alert after 5 seconds
                    setTimeout(function () {
                        $("#msg").fadeOut('slow', function() {
                            $(this).hide(); // Remove the alert element from the DOM
                        });
                    }, 5000);

                    },
                    error: function (data) {
                        console.log('Error:', data);
                    }
                });
            }else{
                return false;
            }
        });
    </script>
@endsection

 