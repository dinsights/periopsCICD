@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
<div class="row">
  <div class="col-lg-12 mb-3">
    <div class="card">
      <div class=" card-body">
        <div class="row">
          <div class="col-md-10">
            <div id ="surgery_success"></div>
          </div>
          <div class="col-md-2">
            <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addMedication">Add Surgery</a>  
          </div>
          <div class="separator-breadcrumb border-top"></div>      
            @include('Theme::layouts.flash-message')
          <div class="table-responsive">
          <table id="MedicationList" class="display table table-striped table-bordered" style="width:100%">
              <thead>
                <tr>
                  <th width="15px">Sr No.</th>
                  <th width="15px">Name</th>      
                  <th width="15px">Code</th>  
                  <th width="15px">Description</th>      
                  <th width="15px">Category</th>  
                  <th width="15px">Sub Category</th>      
                  <th width="15px">Tentative Duration</th>
                  <th width="15px">Vendors</th>
                  <th width="15px">Created On</th>   
                  <th width="15px">Last Modified By</th>
                  <th width="15px">Last Modified On</th>                 
                  <th width="15px">Action</th>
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


<!-- Modal -->
<!-- Edit medication -->
<div class="modal fade" id="edit_surgery_data_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
                <h4 class="modal-title" id="modelHeading1">Edit Surgery</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
      <div class="modal-body">
      <form action="{{ route('update_org_medication') }}" method="POST" name="editSurgeryDataForm" id="editSurgeryDataForm">
         {{ csrf_field() }}
       <input type="hidden" name="id" id="medication_hidden_id">
          <div class="form-group">
          <div class="row">
            <div class="col-md-12  form-group mb-3">            
                <label for="code">Code </label>
                @text("code", ["id" =>"code-edit", "placeholder" => "Enter Code"])
              </div>
              <div class="col-md-12  form-group mb-3">            
                <label for="name">Name<span class='error'>*</span></label>
                @text("name",["id" =>"name-edit", "placeholder" => "Enter Surgery Name"])
              </div>
              <div class="col-md-12  form-group mb-3">            
                <label for="description">Description </label>
                @text("description", ["id" =>"description-edit", "placeholder" => "Enter Description"])
              </div>
              
              <div class="col-md-12  form-group mb-3">            
                <label for="category">Category </label>
                @selectsurgerycategory("category",["id"=>"category-edit"])
              </div>
              
              <div class="col-md-12  form-group mb-3">            
                <label for="sub_category">Sub Category </label>
                @selectsurgerysubcategory("sub_category",["id"=>"sub_category-edit"])
              </div>
              <div class="col-md-12  form-group mb-3">            
                <label for="duration">Tentative Duration</label>
                @text("duration",["id" =>"duration-edit", "placeholder" => "Enter Duration"])
              </div>     
            </div> 
          </div>
          </div>    
          <div class="card-footer">
              <div class="mc-footer">
                  <div class="row">
                      <div class="col-lg-12 text-right">
                          <button type="submit"  class="btn  btn-primary m-1">Update</button>
                          <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
                      </div>
                  </div>
              </div>
          </div>
     </form>
    </div>
  </div>
  </div>
</div> 

<!-- Add medication -->
<div class="modal fade" id="add_medication_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
                <h4 class="modal-title" id="modelHeading1">Add Surgery</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
    
      <div class="modal-body">
      <form action="{{ route('create_org_medication') }}" method="POST" name="AddMedicationForm" id="AddMedicationForm">
         {{ csrf_field() }}
        <div class="form-group">
          <div class="row">
            <div class="col-md-12  form-group mb-3">            
                <label for="code">Code </label>
                @text("code", ["placeholder" => "Enter Code"])
              </div>
              <div class="col-md-12  form-group mb-3">            
                <label for="name">Name <span class='error'>*</span> </label>
                <!-- <span class='error'>*</span> -->
                @text("name",["placeholder" => "Enter Surgery Name"])
              </div>
              <div class="col-md-12  form-group mb-3">            
                <label for="description">Description</label>
                @text("description", ["placeholder" => "Enter Description"])
              </div>
              
              <div class="col-md-12  form-group mb-3">            
                <label for="category">Category</label>
                <!-- @text("category", ["placeholder" => "Enter Category"]) -->
                @selectsurgerycategory("category",["id"=>"category"])
              </div>
              
              <div class="col-md-12  form-group mb-3">            
                <label for="sub_category">Sub Category</label>
                <!-- @text("sub_category", ["placeholder" => "Enter Surgery data"]) -->
                @selectsurgerysubcategory("sub_category",["id"=>"sub_category"])
                 
              </div>
              <div class="col-md-12  form-group mb-3">            
                <label for="duration">Tentative Duration</label>
                <!-- <span class='error'>*</span> -->
                @text("duration",["placeholder" => "Enter Duration"])
              </div>     
            </div>
          </div>    
          <div class="card-footer">
            <div class="mc-footer">
              <div class="row">
                  <div class="col-lg-12 text-right">
                      <button type="submit"  class="btn  btn-primary m-1">Save</button>
                      <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
                  </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div> 

<!-- add Vendors -->
 <!-- Edit surgery data -->
<div class="modal fade" id="surgeries_vendor_type_modal" aria-hidden="true" style="display:none">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Vendor Type</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form action="{{ route('SurgeryVendorTypeStore') }}" method="POST" name="surgeriesVendorTypeForm" id="surgeriesVendorTypeForm">
        {{ csrf_field() }} 
        <div id ="error-msg"></div>
        <input type="hidden" name="hidden_edit_surgery_id" id="hidden_edit_surgery_id"> 
        <input type="hidden" name="surgery_id" id="surgery_id">
        <div class="row">
            <div class="form-group">
                <div class="col-md-12  form-group mb-3"><b>Surgery Name : </b> <span id ="vendor_surgery_name"></span></div>
            </div>
        </div>
        <div class="form-group">
          <div class="row">
          <div class="col-md-5  form-group mb-3 pl-3">            
          <label for="name">Vendor Type</label><span class='error'>*</span>
          @selectsurgery("vendor_type[]",["id" =>"vendor_type","placeholder" => "Enter Vendor Type"])
          </div>     
        </div>
        <div class="col-md-12 form-group mb-3" id="append_surgeries_vendor_type"></div>
        <i class="plus-icons i-Add" id="plus_icon_surgery_btn" class="btn btn-sprimary float-left"  onclick="additionalSurgeryVendorType(this)" title="Add Surgeries"></i>
        </div>
        </div>    
        <div class="card-footer"> 
        <div class="mc-footer">
        <div class="row">
        <div class="col-lg-12 text-right">
        <button type="submit" class="btn  btn-primary m-1">Save</button>
        <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
        </div>
        </div>
        </div>
        </div>
        <div class="row">
        <div class="col-lg-12 ">
        <div class="table-responsive" style="margin:10px;">
        <table id="vendor-type-list" class="display table table-striped table-bordered" style="width:95%">
            <thead>
                <tr>
                <th>Sr No.</th>
                <th>Vendor Type</th>
                <th>Created Date</th>
                <th>Updated Date</th>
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
        </form>
        </div>
    </div>
  </div>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script type="text/javascript">
  
    var surgerycount = 0;
   
    function additionalSurgeryVendorType(formsObj) {
        var formName = $(formsObj).closest(":has(form)").find('form').attr('name');
        surgerycount++;
        $("form[name='" + formName + "'] #append_surgeries_vendor_type").append('<div class="row btn_remove mb-2" id="btn_removeSuregery_' + surgerycount + '"><div class="col-md-5 form-group mb-3">@selectsurgery("vendor_Type[]",["id" =>"vendor_Type_' + surgerycount + '" ,"placeholder" => "Enter Vendor Type"])<div class="invalid-feedback"></div></div><div class="col-md-5 form-group mb-3"><div class="invalid-feedback"></div></div><i class="col-md-1 remove-icons i-Remove float-right mb-3" id="remove_vendor_type' + surgerycount + '" title="Remove vendor Type"></i></div>');
    } 

    var renderSurgeryTable =  function() {
      var columns= [
          {data: 'DT_RowIndex', name: 'DT_RowIndex'},
          {data: 'name', name: 'name'},
          {data: 'code', name: 'code'},
          {data: 'description', name: 'description'},
          {data: 'category.category', name: 'category.category'},
          {data: 'subcategory.sub_category', name: 'subcategory.sub_category'},
          {data: 'duration', name: 'duration'}, 
          {data: 'addVendor', name: 'addVendor', orderable: false, searchable: false},
          {data: 'created_at',name:'created_at',
              render: function(data, type, row) {
              var date = new Date(data);
              return date.toLocaleDateString(); // Formats the date according to the user's locale
              }
          },
          {data: 'users',
              mRender: function(data, type, full, meta){
              if(data!='' && data!='NULL' && data!=undefined){
              l_name = data['l_name'];
              if(data['l_name'] == null && data['f_name'] == null){
              l_name = '';
              return '';
              }
              else
              {

              return data['f_name'] + ' ' + l_name;
              }
              } else { 
                  return ''; 
              }    
              },orderable: false
              }, 
              {data: 'updated_at',name:'updated_at',
              render: function(data, type, row) {
              var date = new Date(data);
              return date.toLocaleDateString(); // Formats the date according to the user's locale
              }
          },
          {data: 'action', name: 'action', orderable: false, searchable: false},
          ];
      var table = util.renderDataTable('MedicationList', "{{ route('org_medication_list') }}", columns, "{{ asset('') }}");   
    };
      
    $("#addMedication").click(function(){
        $("#AddMedicationForm")[0].reset(),
        $(".invalid-feedback").text(""),
        $(".form-control").removeClass("is-invalid"),
        $("#AddMedicationForm")[0].reset(),
        refreshSurgeryCategoryDropdown('category');
        refreshSurgerySubCategoryDropdown('sub_category');
        $("#add_medication_modal").modal("show");
        
    });
    
    $('body').on('click', '.editMedication', function (){
        var id = $(this).data('id');
            $("input").removeClass("is-invalid");
            $("select").removeClass("is-invalid");
            $('.invalid-feedback').html('');
            refreshSurgeryCategoryDropdown('category-edit');
            refreshSurgerySubCategoryDropdown('sub_category-edit');
            $('#edit_surgery_data_modal').modal('show');
            $.get("/org/ajax/medication_populate" +'/' + id +'/populate', function (data) {
                $('#medication_hidden_id').val(id); 
                $('#code-edit').val(data.editSurgeryDataForm.static.code);
                $('#name-edit').val(data.editSurgeryDataForm.static.name); 
                $('#description-edit').val(data.editSurgeryDataForm.static.description); 
                $('#category-edit').val(data.editSurgeryDataForm.static.category).trigger('change'); 
                $('#sub_category-edit').val(data.editSurgeryDataForm.static.sub_category).trigger('change'); 
                $('#duration-edit').val(data.editSurgeryDataForm.static.duration);
            }); 
    });

      
    function refreshSurgeryCategoryDropdown(dropdownIds) {  
      console.log(dropdownIds);
        $.ajax({
            url: '/org/getSurgeryCategories', // Replace with your actual route
            type: 'GET',
            success: function (data) { 
              var $dropdown = $('#' + dropdownIds);
                $dropdown.empty(); // Clear existing options
                $dropdown.append('<option value="">Select  Category</option>'); // Default option

                $.each(data, function (index, category) {
                    console.log(category); // Debugging each object
                    $dropdown.append('<option value="' + category.id + '">' + category.category + '</option>');
                });
            },
            error: function () {
                console.error("Error fetching updated categories.");
            }
        });
    }

    function refreshSurgerySubCategoryDropdown(subdropdownIds) { console.log(subdropdownIds);
        $.ajax({
            url: '/org/getsubSurgeryCategories', // Replace with your actual route
            type: 'GET',
            success: function (data) { 
              var $dropdown = $('#' + subdropdownIds);
                $dropdown.empty(); // Clear existing options
                $dropdown.append('<option value="">Select Sub Category</option>'); // Default option

                $.each(data, function (index, subcategory) {
                    console.log(subcategory); // Debugging each object
                    $dropdown.append('<option value="' + subcategory.id + '">' + subcategory.sub_category + '</option>');
                });
            },
            error: function () {
                console.error("Error fetching updated categories.");
            }
        });
    }
      
    // $('body').on('click', '.change_medicationstatus', function () {
    //     var data = $(this).data("id");
    //     var parts = data.split('/'); 
    //     var id = parts[0];
    //     var status = parts[1];
    //     if(status == 1){
    //       var checkstr = confirm("Are you sure you want to deactivate this surgery?");
    //     }else{
    //       var checkstr = confirm("Are you sure you want to activate this surgery?");
    //     }
    //     if(checkstr == true){
    //         $.ajax({
    //             type: "get",
    //             url: "/org/change_medicationstatus"+'/'+ id,
    //             success: function (data){
    //             renderSurgeryTable();
    //             var scrollPos = $(".main-content").offset().top;
    //             $(window).scrollTop(scrollPos);
    //             var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
    //                             '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
    //                             '<strong> Surgery status updated successfully!</strong></div>';     
    //             $("#surgery_success").html(txt);
    //             $("#surgery_success").show();
    //             // Hide the alert after 5 seconds
    //             setTimeout(function () {
    //                 $("#surgery_success").fadeOut('slow', function() {
    //                     $(this).remove(); // Remove the alert element from the DOM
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

    $('body').on('click', '.change_medicationstatus', function () {
        var id = $(this).data('id');
        var title =$(this).attr('data-original-title');
        
        if (confirm("Are you sure you want to "+ title +" this surgery")) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'post',
                url: '/org/change_medicationstatus/' + id,
                // data: {"_token": "{{ csrf_token() }}","id": id},
                data: { "id": id },
                success: function (response) {
                  renderSurgeryTable();
                    $("#surgery_success").show();
                    var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Surgery '+ response +' Successfully!</strong></div>';
                    $("#surgery_success").html(txt);
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);
                    setTimeout(function () {
                        $("#surgery_success").hide();
                    }, 5000);
                }
            });
        } else { return false; }
    });

    $("#category").change(function(){
        var categoryVal = $("#category").val();
        $('#sub_category').html();
          // Call an AJAX function or update the practices dropdown dynamically based on categoryVal
        $.ajax({
            url: '/org/get-subcategory/' + categoryVal,  // The backend route to get practices based on category
            type: 'GET',
            success: function(response) {
                // Assuming response contains the practice options (HTML <option> tags)
                $('#sub_category').html(response); // Update the practices dropdown
            },
            error: function(xhr) {
                console.error("An error occurred while fetching practices.");
            }
        });
    });
    
    $("#category-edit").change(function(){
        var categoryVal = $("#category-edit").val();
        $('#sub_category-edit').html();
          // Call an AJAX function or update the practices dropdown dynamically based on categoryVal
        $.ajax({
            url: '/org/get-subcategory/' + categoryVal,  // The backend route to get practices based on category
            type: 'GET',
            success: function(response) {
                // Assuming response contains the practice options (HTML <option> tags)
                $('#sub_category-edit').html(response); // Update the practices dropdown
            },
            error: function(xhr) {
                console.error("An error occurred while fetching practices.");
            }
        });
    });

    //vendor
    $('body').on('click', '.addVendorsType', function () {
        var id = $(this).data('id');
        $("#surgeriesVendorTypeForm")[0].reset(), 
        $('#append_surgeries_vendor_type').html('');
        $('#surgeries_vendor_type_modal').modal('show');
        var change_date_format = id.split('/');
        // var set_date = change_date_format[2] + '-' + change_date_format[1] + '-' + change_date_format[0];
        var id = change_date_format[0];
        $("#surgery_id").val(change_date_format[0]);
        $("#vendor_surgery_name").html(change_date_format[1]);
        getSurgeryVendorTypeList(id);
        $("input").removeClass("is-invalid");
        $("select").removeClass("is-invalid");
        $('.invalid-feedback').html(''); 
      
    });

    var getSurgeryVendorTypeList = function(surgery_id = null) {
        var columns = [ 
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},

            {data: 'name',name: 'name'},

            {data: 'surgery_date', type: 'date-dd-mmm-yyyy', name: 'surgery_date',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            {data: 'created_at', type: 'date-dd-mmm-yyyy', name: 'created_at',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            {data: 'updated_at', type: 'date-dd-mmm-yyyy', name: 'updated_at',
                "render":function (value) {
                    if (value === null) return "";
                    return moment(value).format('MM-DD-YYYY');
                } 
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]

        util.renderDataTable('vendor-type-list',"/org/SurgeryVendorType/list" + surgery_id + "/search", columns, "{{ asset('') }}");  
    }


    $(document).ready(function() {
      renderSurgeryTable();
          var onMedicationSaveData = function (formObj, fields, response) {
            var form_name = 'AddMedicationForm';//fields.values.form_name;
            if (response.status == 200) {
                // $('#add_medication_modal').modal('hide');
                // renderSurgeryTable();
                //   $("#AddMedicationForm")[0].reset();
                // var scrollPos = $(".main-content").offset().top;
                // $(window).scrollTop(scrollPos);
                // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                //                 '<strong> Surgery data saved successfully!</strong></div>';     
                // $("#surgery_success").html(txt);
                // $("#surgery_success").show();
                // // Hide the alert after 5 seconds
                // setTimeout(function () {
                //     $("#surgery_success").fadeOut('slow', function() {
                //         $(this).remove(); // Remove the alert element from the DOM
                //     });
                // }, 5000);

                renderSurgeryTable();
                $("#surgery_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Surgery Added Successfully!</strong></div>';
                $("#surgery_success").html(txt);
                // $("#success").html('<strong>User Saved Successfully!</strong>');        
                $('#AddMedicationForm').trigger("reset");
                $('#add_medication_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
                setTimeout(function () { $("#surgery_success").hide(); }, 5000);
          
            }
          };
          
          form.ajaxForm("AddMedicationForm", onMedicationSaveData, function () {
              return true;
          });


          $("#editSurgeryDataForm").on("submit", function (e) {
              var checkstr = confirm("Are you sure you want to update this surgery?");
              if(checkstr == true){
                var id = $("#medication_hidden_id").val();
                $.ajax({ 
                    url: "{{ route('update_org_medication') }}",
                    type: "POST", 
                    data: $(this).serialize(), // Serialize form data
                    success: function (response) {
                        if (response.status == 200) { 
                            // $("#edit_surgery_data_modal").modal("hide");
                            // renderSurgeryTable();
                            // // showSuccessMessage("Surgery data updated successfully!");
                            // var scrollPos = $(".main-content").offset().top;
                            // $(window).scrollTop(scrollPos);
                            // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                            //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                            //                 '<strong> Surgery data updated successfully!</strong></div>';     
                            // $("#surgery_success").html(txt);
                            // $("#surgery_success").show();
                            // // Hide the alert after 5 seconds
                            // setTimeout(function () {
                            //     $("#surgery_success").fadeOut('slow', function() {
                            //         $(this).remove(); // Remove the alert element from the DOM
                            //     });
                            // }, 5000);

                            renderSurgeryTable();
                            $("#surgery_success").show();
                            var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Surgery data Updated Successfully!</strong></div>';
                            $("#surgery_success").html(txt);
                            //$('#user_details').trigger("reset");
                            $('#edit_surgery_data_modal').modal('hide');
                            var scrollPos = $(".main-content").offset().top;
                            $(window).scrollTop(scrollPos);
                            setTimeout(function () { $("#surgery_success").hide(); }, 5000);
                        }
                    },
                    error: function (response) {
                        if (response.status === 422) {
                        // Clear previous validation errors
                        $(".invalid-feedback").text("").hide();
                        $(".is-invalid").removeClass("is-invalid");

                        var errors = response.responseJSON.errors;

                        $.each(errors, function (field, messages) {
                            var inputField = $("[name='" + field + "']");
                            inputField.addClass("is-invalid");
                            inputField.next(".invalid-feedback").text(messages[0]).show();
                        });
                    } else {
                        console.log("Error:", response);
                    }
                        // Handle form errors
                        console.log("Error:", response);
                    }
                });
              }
              e.preventDefault(); // Prevent page refresh
          });
    });

</script>
