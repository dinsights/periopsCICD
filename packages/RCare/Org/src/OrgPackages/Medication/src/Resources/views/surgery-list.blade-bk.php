@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
<div class="row">
  <div class="col-lg-12 mb-3">
    <div class="card">
      <div class=" card-body">
        <div class="row">
          <div class="col-md-10">
            <div id="surgery_error"></div>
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
<!-- Edit Surgery -->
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

<!-- Add Surgery -->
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
</div> 

<!-- add Vendors -->
<div class="modal fade" id="surgeries_vendor_type_modal" aria-hidden="true" style="display:none">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Vendor Type</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('SurgeryVendorTypeStore') }}" method="POST" name="surgeriesVendorTypeForm" id="surgeriesVendorTypeForm">
          {{ csrf_field() }} 
        <div class="modal-body">
          <div id ="error-msg"></div>
          <input type="hidden" name="hidden_edit_surgery_row_id" id="hidden_edit_surgery_row_id"> 
          <input type="hidden" name="surgery_id" id="surgery_id">
          <div id="vendor_surgery_name"></div>
          <div class="form-group">
              <div class="row">
                  <div class="col-md-5 form-group mb-3 pl-3">
                      <label for="name">Vendor Type</label><span class='error'>*</span> 
                      <select name="vendor_type_id[]" class="form-control dynamic-vendor-type" data-index="0" id="vendor_type_0">
                          <option value="">Select Vendor Type</option>
                          @foreach ($vendorTypes as $type)
                              <option value="{{ $type->id }}">{{ $type->name }}</option>
                          @endforeach
                      </select>
                  </div>

                  <!-- Devices -->
                  <div class="col-md-5 form-group mb-3">
                      <div id="device-container_0" style="display:none;" class="mt-3">
                          <label>Select Devices</label>
                          <div id="device-list_0"></div>
                      </div>
                  </div>
              </div>

              <div class="col-md-12 form-group mb-3" id="append_surgeries_vendor_type"></div>
            
              <i class="plus-icons i-Add" id="addVendorsTypeDevices" onclick="additionalSurgeryVendorType(this)" title="Add Vednors Type" style="cursor:pointer;"></i>
            
            </div>
          </div>    
          <div class="card-footer"> 
            <div class="mc-footer">
            <div class="row">
            <div class="col-lg-12 text-right">
            <button type="submit" class="btn  btn-primary m-1" id="surgery_vendor_btn"></button>
            <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
          </div>
        </div>
      </form>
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
                  <th>Updated By</th>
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
</div>




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script type="text/javascript">
    let surgerycount = 0;

    function additionalSurgeryVendorType(formsObj) {
        surgerycount++;
        const formName = $(formsObj).closest(":has(form)").find('form').attr('name');

        const newHtml = `
            <div class="row btn_remove mb-2" id="btn_removeSuregery_${surgerycount}">
                <div class="col-md-5 form-group mb-3">
                    <select name="vendor_type_id[]" id="vendor_type_${surgerycount}" class="form-control dynamic-vendor-type" data-index="${surgerycount}">
                        <option value="">Enter Vendor Type</option>
                        @foreach($vendorTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-5 form-group mb-3">
                    <div id="device-container_${surgerycount}" style="display:none;" class="mt-3">
                        <label>Select Devices</label>
                        <div id="device-list_${surgerycount}"></div>
                    </div>
                    <div class="invalid-feedback"></div>
                </div>

                <i class="col-md-1 remove-icons i-Remove float-right mb-3" id="remove_vendor_type${surgerycount}" title="Remove vendor Type"></i>
            </div>
        `;

        $(`form[name='${formName}'] #append_surgeries_vendor_type`).append(newHtml);
        updateVendorTypeDropdowns();
    }

 function updateVendorTypeDropdowns() {
    const selected = [];
    const totalOptions = $('.dynamic-vendor-type:first option').length - 1; // exclude the default blank option

    // Collect all selected vendor type values
    $('.dynamic-vendor-type').each(function () {
        const val = $(this).val();
        if (val !== '') selected.push(val);
    });

    // Disable selected options in all dropdowns except the one currently selected
    $('.dynamic-vendor-type').each(function () {
        const currentDropdown = $(this);
        const currentVal = currentDropdown.val();

        currentDropdown.find('option').each(function () {
            const optionVal = $(this).val();
            if (optionVal === '' || optionVal === currentVal) {
                $(this).prop('disabled', false);
            } else {
                $(this).prop('disabled', selected.includes(optionVal));
            }
        });
    });

    // Hide '+' button if all vendor types are selected
    if (selected.length >= totalOptions) {
      debugger;
        $('#addVendorsTypeDevices').hide(); // <-- update this selector if your "+" icon has a different ID/class
    } else {
        $('#addVendorsTypeDevices').show();
    }
}


$(document).on('change', '.dynamic-vendor-type', function () {
    const vendorTypeId = $(this).val();
    const index = $(this).data('index');
    const deviceList = $(`#device-list_${index}`);
    const deviceContainer = $(`#device-container_${index}`);

    deviceList.empty();
    deviceContainer.hide();
   
    if (vendorTypeId) {
        $.ajax({
            url: `/org/get-devices-by-vendor/${vendorTypeId}`,
            type: 'GET',
            success: function (devices) {
                if (devices.length > 0) {
                    devices.forEach((device, i) => {
                        deviceList.append(`
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="devices_${index}[]" value="${device.id}" id="device_${index}_${i}">
                                <label class="form-check-label" for="device_${index}_${i}">${device.device}</label>
                            </div>
                        `);
                    });
                    deviceContainer.show();
                }
            },
            error: function () {
                alert('Could not load devices.');
            }
        });
    }
    updateVendorTypeDropdowns(); // 🔁 refresh dropdowns and "+" visibility

});
// REMOVE ICONS
$(document).on('click', '.remove-icons', function () {
    $(this).closest('.btn_remove').remove();
    updateVendorTypeDropdowns(); // 🔁 refresh
});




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

    //Surgeryvendor
    $('body').on('click', '.addVendorsType', function () {
        var id = $(this).data('id');
        $("#surgeriesVendorTypeForm")[0].reset(), 
        $('#append_surgeries_vendor_type').html('');
        updateVendorTypeDropdowns();
        $('#surgeries_vendor_type_modal').modal('show');
        $('#surgery_vendor_btn').text('Save');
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
            {data: 'vendors_type.name', name: 'vendors_type.name',render: function(data, type, full, meta){
                if(data!='' && data!='NULL' && data!=undefined){
                    return data;
                }else{ return '';} 
              }
            },
            {data: 'users.f_name', name: 'users.f_name',render: function(data, type, full, meta){
                if(data!='' && data!='NULL' && data!=undefined){
                    return data + ' ' + full.users.l_name;
                }else{ return '';} 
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
        // console.log('SurgeryVendorType Route' + "/org/SurgeryVendorType/list/" + surgery_id);

        util.renderDataTable('vendor-type-list',"/org/SurgeryVendorType/list/" + surgery_id, columns, "{{ asset('') }}");  
    }

    $('body').on('click', '.editSurgeryVendor', function (){
      var id = $(this).data('id');
        $("input").removeClass("is-invalid");
        $("select").removeClass("is-invalid");
        $('.invalid-feedback').html('');
        $('#surgery_vendor_btn').text('Update');
        // $('#surgeries_vendor_type_modal').modal('show');
        $.get("/org/SurgeryVendorType/show"+ id, function (data) {
            $("#addVendorsTypeDevices").hide();
            $('#hidden_edit_surgery_row_id').val(id); 
            $('#surgey_id').val(data.surgery_id);
            $('#vendor_type_0').val(data.vendor_type_id).change(); 
            $('#devices').val(data.device); 
        }); 
      });

      var onMedicationSaveData = function (formObj, fields, response) {
        var form_name = 'AddMedicationForm';//fields.values.form_name;
        if (response.status == 200) {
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

      // var onVendorSaveData = function (formObj, fields, response) {
      //   var surgery_id = $("#surgery_id").val();
      //   var form_name = 'surgeriesVendorTypeForm';//fields.values.form_name;
      //   if (response.status == 200) {
      //       getSurgeryVendorTypeList(surgery_id); 
      //       $("#surgery_success").show();
      //       var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Surgery Added Successfully!</strong></div>';
      //       $("#surgery_success").html(txt);
      //       // $("#success").html('<strong>User Saved Successfully!</strong>');        
      //       $('#surgeriesVendorTypeForm').trigger("reset");
      //       $('#surgeries_vendor_type_modal').modal('hide');
      //       var scrollPos = $(".main-content").offset().top;
      //       $(window).scrollTop(scrollPos);
      //       setTimeout(function () { $("#surgery_success").hide(); }, 5000);
      
      //   }
      // };
      
      var onVendorSaveData = function (formObj, fields, response) {
        debugger;
        var surgery_id = $("#surgery_id").val();
        var form_name = 'surgeriesVendorTypeForm';
        alert(response.status);
        if (response.status === 200) {
            getSurgeryVendorTypeList(surgery_id);

            var successHtml = '<div class="alert alert-success alert-block" style="margin-left: 1.1em; margin-right: 1.1em;">' +
                              '<button type="button" class="close" data-dismiss="alert">×</button>' +
                              '<strong>Surgery Added Successfully!</strong></div>';
            $("#surgery_success").html(successHtml).show();
            $('#surgeriesVendorTypeForm').trigger("reset");
            $('#surgeries_vendor_type_modal').modal('hide');

            var scrollPos = $(".main-content").offset().top;
            $(window).scrollTop(scrollPos);
            setTimeout(function () {
                $("#surgery_success").hide();
            }, 5000);
            updateVendorTypeDropdowns();
        }
        // 🔴 Show single error message from Laravel (e.g., duplicate vendor type)
        else{ //if (response.status === 422 && response.responseJSON?.error) {
          debugger;
            var errorHtml = '<div class="alert alert-danger alert-block" style="margin-left: 1.1em; margin-right: 1.1em;">' +
                            '<button type="button" class="close" data-dismiss="alert">×</button>' +
                            '<strong>' + response.responseJSON.error + '</strong></div>';

            $("#surgery_error").html(errorHtml).show();

            setTimeout(function () {
                $("#surgery_error").hide();
            }, 7000);
        }
    };

    $(document).ready(function() {
      //surgery table
      renderSurgeryTable();
      form.ajaxForm("AddMedicationForm", onMedicationSaveData, function () {
        return true;
      });
      form.ajaxForm("surgeriesVendorTypeForm", onVendorSaveData, function () {
          return true;
      });

    });

</script>
