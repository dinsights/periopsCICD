@extends('Theme::layouts_2.to-do-master')
@section('page-css')
    <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection

@section('main-content')
<div class="breadcrusmb">
    <div class="row">
        <div class="col-md-11">
            <h4 class="card-title mb-3">Decision Tree Template</h4>
        </div>
        <div class="col-md-1">
            <a class="" href="add-decisiontree-template"><i class="add-icons i-Blinklist" data-toggle="tooltip" data-placement="top" title="Add DecisionTree Template" style="margin-right: -7px"></i>&nbsp;<i class="plus-icons i-Add" data-toggle="tooltip" data-placement="top" title="Add DecisionTree Template"></i></a> 
        </div> 
    </div>
</div>
<div id="msg"></div>
<div class="separator-breadcrumb border-top"></div>
<div class="row mb-4">
    <div class="col-md-12 mb-4">
        <div class="card text-left">
            <div class="card-body">
                <div class="table-responsive">
                @csrf
                    <table id="mailList" class="display table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Questionnaire Name</th>
                            <th>Sequence</th>
                            <th>Mandatory Module</th> 
                            <th>Created At</th>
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
        var getDecisionTreeTable =  function() {
        var columns= [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'content_title', name: 'content_title', render: function(data, type, full, meta){
                            var name = "<span class='capital-first'>" + data + "</span>";
                            return name
                        }
                    },
                    {data: 'sequence', name: 'sequence'},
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
            var table = util.renderDataTable('mailList', "{{ route('rpm-decisiontree-template') }}", columns, "{{ asset('') }}");  
        } else if(secondLevelLocation == 'ccm'){
            var table = util.renderDataTable('mailList', "{{ route('ccm-decisiontree-template') }}", columns, "{{ asset('') }}");  
        } else if(secondLevelLocation == 'patients'){
            var table = util.renderDataTable('mailList', "{{ route('patients-decisiontree-template') }}", columns, "{{ asset('') }}");  
        }
    };
    $(document).ready(function() {
        getDecisionTreeTable();
    });
        // $('body').on('click', '.deleteTemplate', function () {
        //     var pass_data = $(this).data('id');
        //     var data = pass_data.split("/");
        //     var id = data[0]; 
        //     var status = data[1]; 
        //     if(status == 1){
        //         var checkstr = confirm("Are you sure you want to deactivate this template record?");
        //         var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
        //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        //                 '<strong> Template deactivated successfully!</strong></div>';     
                    
        //     }else{
        //         var checkstr = confirm("Are you sure you want to activate this template record?");  
        //         var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
        //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        //                 '<strong> Template activated successfully!</strong></div>';     
                      
        //     }
        //     if(checkstr == true){ 
        //         $.ajax({
        //             type: "get",
        //             url: "/patients/delete-content-template/"+ id,
        //             success: function (data){
        //             getTemplateList(); 
        //             var scrollPos = $(".main-content").offset().top;
        //             $(window).scrollTop(scrollPos);
        //             $("#msg").html(txt);
        //             $("#msg").show();
        //             // Hide the alert after 5 seconds
        //             setTimeout(function () {
        //                 $("#msg").fadeOut('slow', function() {
        //                     $(this).hide(); // Remove the alert element from the DOM
        //                 });
        //             }, 5000);

        //             },
        //             error: function (data) {
        //                 console.log('Error:', data);
        //             }
        //         });
        //     }else{
        //         return false;
        //     }
        // });
        $('body').on('click', '.copyform', function () {
    var id = $(this).data('id');
    
    if (confirm("Are you sure you want to Copy this Decision Tree Template?")) {
        // Set up CSRF token
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Build the URL dynamically
        var currentUrl = $(location).attr('href');
        var secondLevelLocation = currentUrl.split('/').reverse()[1];

        var url = ''; // Default value for URL

        // Assign URL based on the second level location
        if (secondLevelLocation === 'rpm') {
            url = '/rpm/copy-decisiontree-template/' + id;
        } else if (secondLevelLocation === 'ccm') {
            url = '/ccm/copy-decisiontree-template/' + id;
        } else if (secondLevelLocation === 'patients') {
            url = '/patients/copy-decisiontree-template/' + id;
        }

        // Make the AJAX request
        $.ajax({
            type: 'GET',  // GET method to fetch data
            url: url,
            data: { id: id },  // Send the ID in the data
            success: function(response) {
                // Reload the table after success
                getDecisionTreeTable();

                // Display success message
                var successMsg = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                 '<button type="button" class="close" data-dismiss="alert">× </button>' +
                                 '<strong>Decision Tree Template Copied Successfully!</strong></div>';
                $("#msg").html(successMsg);
                $("#msg").show();
                    // Hide the alert after 5 seconds
                    setTimeout(function () {
                        $("#msg").fadeOut('slow', function() {
                            $(this).hide(); // Remove the alert element from the DOM
                        });
                    }, 5000);
            },
            error: function(xhr, status, error) {
                // Handle errors if needed
                var errorMsg = '<div class="alert alert-danger alert-block " style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                '<button type="button" class="close" data-dismiss="alert">× </button>' +
                                '<strong>Error: ' + error + '</strong></div>';
                $("#msg").html(errorMsg);
                $("#msg").show();
                    // Hide the alert after 5 seconds
                    setTimeout(function () {
                        $("#msg").fadeOut('slow', function() {
                            $(this).hide(); // Remove the alert element from the DOM
                        });
                    }, 5000);
            }
        });
    } else {
        return false; // User canceled the action
    }
});

    $('body').on('click', '.change_status_decision_template_active', function () { 
        var id = $(this).data('id');
        if(confirm("Are you sure you want to Deactivate this Decision Tree Template")){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var url = $(location).attr('href');
            var secondLevelLocation = url.split('/').reverse()[1];
                
                if(secondLevelLocation == 'rpm') {
                    var url = '/rpm/delete-questionnaire-template/'+id;  
                } else if(secondLevelLocation == 'ccm'){
                    var url = '/ccm/delete-questionnaire-template/'+id;  
                } else if(secondLevelLocation == 'patients'){
                    var url = '/patients/delete-questionnaire-template/'+id;  
                }
            $.ajax({
                type   : 'get',
                url    : url,
               // data: {"_token": "{{ csrf_token() }}","id": id},
                data   :  {"id": id},
                success: function(response) {
                    getDecisionTreeTable();
                    var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Decision Tree Template Deactivated Successfully!</strong></div>';
                    $("#msg").html(txt);

                    $("#msg").show();
                    // Hide the alert after 5 seconds
                    setTimeout(function () {
                        $("#msg").fadeOut('slow', function() {
                            $(this).hide(); // Remove the alert element from the DOM
                        });
                    }, 5000);
                }
            });
        }else{ return false;}
    });
    $('body').on('click', '.change_status_decision_template_deactive', function () {  
        var id = $(this).data('id');

        if(confirm("Are you sure you want to Activate this Decision Tree Template")){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var url = $(location).attr('href');
            var secondLevelLocation = url.split('/').reverse()[1];
                
                if(secondLevelLocation == 'rpm') {
                    var url = '/rpm/delete-questionnaire-template/'+id;  
                } else if(secondLevelLocation == 'ccm'){
                    var url = '/ccm/delete-questionnaire-template/'+id;  
                } else if(secondLevelLocation == 'patients'){
                    var url = '/patients/delete-questionnaire-template/'+id;  
                }
            $.ajax({
                type   : 'get',
                url    : url,
               // data: {"_token": "{{ csrf_token() }}","id": id},
                data   :  {"id": id},
                success: function(response) {
                    getDecisionTreeTable();
                    var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Decision Tree Template Activated Successfully!</strong></div>';
                    $("#msg").html(txt);
                    $("#msg").show();
                    // Hide the alert after 5 seconds
                    setTimeout(function () {
                        $("#msg").fadeOut('slow', function() {
                            $(this).hide(); // Remove the alert element from the DOM
                        });
                    }, 5000);
                }
            });
        }else{ return false;}
    });
    </script>
@endsection