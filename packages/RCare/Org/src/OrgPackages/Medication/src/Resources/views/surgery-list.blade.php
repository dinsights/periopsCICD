@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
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
                    <!-- <th width="15px">Code</th>   -->
                    <th width="15px">Description</th>      
                    <th width="15px">Category</th>  
                    <th width="15px">Sub Category</th>      
                    <th width="15px">Tentative Duration</th>
                    <th width="15px">Vendors</th>
                    <th width="15px">Created At</th>   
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
           <!-- <div id="medication-error-messages">
     <small id="category-edit-exists-message" class="text-danger" style="display:none;"></small>
    <small id="subcategory-edit-exists-message" class="text-danger" style="display:none;"></small>
  </div> -->
          <form action="{{ route('update_org_medication') }}" method="POST" name="editSurgeryDataForm" id="editSurgeryDataForm">
          {{ csrf_field() }}
            <input type="hidden" name="id" id="medication_hidden_id">
            <div class="form-group">
              <div class="row">
                  <div class="col-md-12  form-group mb-3 d-none">            
                    <label for="code">Code </label>
                    @text("code", ["id" =>"code-edit", "placeholder" => "Enter Code"])
                  </div>
                  <div class="col-md-12  form-group mb-3 d-none">            
                    <label for="name">Name<span class='error'>*</span></label>
                    @text("name",["id" =>"name-edit", "placeholder" => "Enter Surgery Name"])
                  </div>
                  <div class="col-md-12  form-group mb-3">            
                    <label for="description">Description </label>
                    @text("description", ["id" =>"description-edit", "placeholder" => "Enter Description"])
                  </div>
                  
                  <div class="col-md-12  form-group mb-3">            
                    <label for="category">Category </label>
                    <!-- @selectsurgerycategory("category",["id"=>"category-edit"]) -->
                       @selectsurgerycategory("category", ["id"=>"category-edit", "class"=>"form-control editable-category"])
                        <small id="category-edit-exists-message" class="text-danger" style="display:none;"></small>
                       
                  </div>
                  
                  <div class="col-md-12  form-group mb-3">            
                    <label for="sub_category">Sub Category </label>
                    <!-- @selectsurgerysubcategory("sub_category",["id"=>"sub_category-edit"]) -->
                      @selectsurgerysubcategory("sub_category", ["id"=>"sub_category-edit", "class"=>"form-control editable-subcategory"])
                        <small id="subcategory-edit-exists-message" class="text-danger" style="display:none;"></small>
                     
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
         <!-- Error messages moved to top -->
  <!-- <div id="medication-error-messages">
    <small id="category-exists-message" class="text-danger" style="display:none;"></small>
    <small id="subcategory-exists-message" class="text-danger" style="display:none;"></small>
  </div> -->
        <form action="{{ route('create_org_medication') }}" method="POST" name="AddMedicationForm" id="AddMedicationForm">
          {{ csrf_field() }}
          <div class="form-group">
            <div class="row">
              <div class="col-md-12  form-group mb-3 d-none">            
                  <label for="code">Code </label>
                  @text("code", ["placeholder" => "Enter Code"])
                </div>
                <div class="col-md-12  form-group mb-3 d-none">            
                  <label for="name">Name <span class='error'>*</span> </label>
                  <!-- <span class='error'>*</span> -->
                  @text("name",["placeholder" => "Enter Surgery Name"])
                </div>
                        
                <div class="col-md-12  form-group mb-3">            
                  <label for="category">Category <span class='error'>*</span> </label>
                  <!-- @text("category", ["placeholder" => "Enter Category"]) -->
                  <!-- @selectsurgerycategory("category",["id"=>"category"]) -->
                   @selectsurgerycategory("category", ["id"=>"category", "class"=>"form-control editable-category"])
                    <strong id="category-exists-message" class="text-danger" style="display:none;"></strong>
                </div>
                
                <div class="col-md-12  form-group mb-3">            
                  <label for="sub_category">Sub Category <span class='error'>*</span> </label>
                  <!-- @text("sub_category", ["placeholder" => "Enter Surgery data"]) -->
                  <!-- @selectsurgerysubcategory("sub_category",["id"=>"sub_category"]) -->
                   @selectsurgerysubcategory("sub_category", ["id"=>"sub_category", "class"=>"form-control editable-subcategory"]) 
                    <strong id="subcategory-exists-message" class="text-danger" style="display:none;"></strong>
                </div>

                  <div class="col-md-12  form-group mb-3">            
                  <label for="description">Description</label>
                  @text("description", ["placeholder" => "Enter Description"])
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
          <div id ="vendor-error-msg"></div>
          <input type="hidden" name="hidden_edit_surgery_row_id" id="hidden_edit_surgery_row_id"> 
          <input type="hidden" name="surgery_id" id="surgery_id">
          <div id="vendor_surgery_name"></div>
          <div class="form-group">
              <div class="row">
                  <div class="col-md-5 form-group mb-3 pl-3">
                      <label for="name">Vendor Type</label><span class='error'>*</span> 
                        @selectvendortype("vendor_type_id",["id" => "vendor_type_id"])
                  </div>
                  <!-- Devices -->
                <!-- Devices (Checkbox version) -->
                <div class="col-md-5 form-group mb-3">
                    <div id="device-container" style="display:none;" class="mt-3">
                        <label>Select Devices</label>
                        <div id="device_list"></div> {{-- This will be populated dynamically --}}
                    </div>
                </div>

              </div>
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
                  <th>Devices</th>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">
$(document).ready(function ()
 {

    // =========================
    // Render Surgery / Medication Table
    // =========================
    function renderSurgeryTable() {
        var columns = [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'name', name: 'name' },
            { data: 'description', name: 'description' },
            { data: 'category.category', name: 'category.category' },
            { data: 'subcategory.sub_category', name: 'subcategory.sub_category' },
            { data: 'duration', name: 'duration' },
            { data: 'addVendor', name: 'addVendor', orderable: false, searchable: false },
            {
                data: 'created_at', render: function (value) {
                    return value ? util.viewsDateFormatWithTime(value) : '';
                }
            },
            {
                data: 'users', orderable: false,
                render: function (data) {
                    return data ? ((data.f_name || '') + ' ' + (data.l_name || '')) : '';
                }
            },
            {
                data: 'updated_at', render: function (value) {
                    return value ? new Date(value).toLocaleDateString() : '';
                }
            },
            { data: 'action', orderable: false, searchable: false },
        ];

        util.renderDataTable('MedicationList', "{{ route('org_medication_list') }}", columns, "{{ asset('') }}");
    }

    renderSurgeryTable();

    // =========================
    // Load Categories & Subcategories
    // =========================
    function loadCategories(dropdownId, selectedVal = null, callback) {
        var $dropdown = $('#' + dropdownId);
        if ($dropdown.hasClass('select2-hidden-accessible')) $dropdown.select2('destroy');

        $.get('/org/getSurgeryCategories', function (data) {
            $dropdown.empty().append('<option value=""></option>');
            $.each(data, function (_, cat) {
                $dropdown.append(`<option value="${cat.id}">${cat.category}</option>`);
            });
            if (selectedVal) $dropdown.val(selectedVal);

            $dropdown.select2({
                placeholder: 'Select Category',
                tags: true,
                width: '100%',
                allowClear: true,
                dropdownParent: $dropdown.closest('.modal')
            });

            if (typeof callback === 'function') callback();
        });
    }

    function loadSubCategories(categoryId, subDropdownSelector, selectedVal = null, callback) {
        var $sub = $(subDropdownSelector);
        if ($sub.hasClass('select2-hidden-accessible')) $sub.select2('destroy');

        // if (!categoryId) {
        //     $sub.empty().append('<option value=""></option>');
        //     $sub.select2({
        //         placeholder: 'Select Sub Category',
        //         tags: true,
        //         width: '100%',
        //         allowClear: true,
        //         dropdownParent: $sub.closest('.modal')
        //     });
        //     if (typeof callback === 'function') callback();
        //     return;
        // }

        if (!categoryId) {
            $sub.empty();
            $sub.select2({
                tags: true,
                width: '100%',
                allowClear: true,
                placeholder: 'Type new Sub Category',
                dropdownParent: $sub.closest('.modal')
            });
            return;
        }


        $.get('/org/get-subcategory/' + categoryId, function (response) {
            // $sub.html(response);
             $sub.html('<option value=""></option>' + response);
            if (selectedVal) $sub.val(selectedVal);

            $sub.select2({
                tags: true,
                width: '100%',
                allowClear: true,
                placeholder: 'Select Sub Category',
                dropdownParent: $sub.closest('.modal')
            });

            if (typeof callback === 'function') callback();
        });
    }

    // =========================
    // Bind Subcategory → Hidden Name Field

    // =========================
    // Add Medication Modal
    // =========================
    $('#addMedication').click(function () {
        $("#AddMedicationForm")[0].reset();
        $(".invalid-feedback").text('');
        $(".form-control").removeClass("is-invalid");

        loadCategories('category', null, function () {
            $('#sub_category').empty().append('<option value=""></option>');
            $('#sub_category').select2({
                tags: true,
                width: '100%',
                allowClear: true,
                placeholder: 'Select Sub Category',
                dropdownParent: $('#add_medication_modal')
            });
           
            $("#add_medication_modal").modal('show');
        });
    });

   // $('#category').on('change', function () {
   //     loadSubCategories($(this).val(), '#sub_category', null, function () {
   //          $('#name').val(''); // Clear hidden field initially
   //     });
   // });

   $('#category').on('change', function () {
    let selectedData = $(this).select2('data')[0];

    // If category is a NEW TAG
    // if (selectedData && selectedData.element === undefined) 
       if (selectedData && selectedData.id && isNaN(selectedData.id))
      {

        // Clear subcategory completely
        $('#sub_category').empty().append('<option value=""></option>');

        // Re-init Select2 in TAG MODE ONLY
        $('#sub_category').select2({
            tags: true,
            width: '100%',
            allowClear: true,
            placeholder: 'Type new Sub Category',
            dropdownParent: $('#add_medication_modal'),
            selectOnClose: false,

             createTag: function (params) {
                let term = $.trim(params.term);
                if (term.length < 2) return null;

                return {
                    id: term,
                    text: term,
                    newTag: true
                };
            }
        });


    } else {
        // Existing category → load subcategories normally
        loadSubCategories($(this).val(), '#sub_category');
    }
});


    // =========================
    // Edit Medication Modal
    // =========================
    $('body').on('click', '.editMedication', function () {
        var id = $(this).data('id');
        $("input, select").removeClass("is-invalid");
        $('.invalid-feedback').html('');

        loadCategories('category-edit', null, function () {
            $.get("/org/ajax/medication_populate/" + id + "/populate", function (data) {
                let med = data.editSurgeryDataForm.static;
                $('#medication_hidden_id').val(id);
                $('#code-edit').val(med.code);
                $('#name-edit').val(med.name); // hidden
                $('#description-edit').val(med.description);
                $('#duration-edit').val(med.duration);

                $('#category-edit').val(med.category).trigger('change');

                loadSubCategories(med.category, '#sub_category-edit', med.sub_category, function () {
                });

                $("#edit_surgery_data_modal").modal("show");
            });
        });
    });

    // $('#category-edit').on('change', function () {
    //     loadSubCategories($(this).val(), '#sub_category-edit', null, function () {
    //     });
    // });

    $('#category-edit').on('change', function () {

    let selectedData = $(this).select2('data')[0];

    // 🔥 NEW CATEGORY (TAG)
    if (selectedData && selectedData.id && isNaN(selectedData.id)) {

        $('#sub_category-edit')
            .empty()
            .append('<option value=""></option>');

        $('#sub_category-edit').select2({
            tags: true,
            width: '100%',
            allowClear: true,
            placeholder: 'Type new Sub Category',
            dropdownParent: $('#edit_surgery_data_modal'),
            selectOnClose: false,

            createTag: function (params) {
                let term = $.trim(params.term);
                if (term.length < 2) return null;

                return {
                    id: term,
                    text: term,
                    newTag: true
                };
            }
        });

    } else {
        // ✅ EXISTING CATEGORY
        loadSubCategories($(this).val(), '#sub_category-edit');
    }
});


    // =========================
    // AJAX Save / Update Functions
    // =========================
    function showAlert(target, message, type = 'success') {
        $(target).html(`
            <div class="alert alert-${type} alert-block" style="margin-left:1.1em;margin-right:1.1em;">
                <button type="button" class="close" data-dismiss="alert">×</button>
                <strong>${message}</strong>
            </div>`).show();
        setTimeout(() => $(target).hide(), 5000);
    }

    var onMedicationSaveData = function (formObj, fields, response) {
        $('#category-exists-message, #subcategory-exists-message').hide().text('');
        if (response.status == 200) {
            renderSurgeryTable();
            showAlert('#surgery_success', 'Surgery Added Successfully!');
            $('#AddMedicationForm').trigger("reset");
            $('#add_medication_modal').modal('hide');
        } else if ([409, 422].includes(response.status)) {
            const res = response.responseJSON || response;
            if (res.data?.errors) {
                if (res.data.errors.category) $('#category-exists-message').text(res.data.errors.category[0]).show();
                if (res.data.errors.sub_category) $('#subcategory-exists-message').text(res.data.errors.sub_category[0]).show();
            } else if (res.data?.message) {
                $('#subcategory-exists-message').text(res.data.message).show();
            }
        }
    };

    $("#editSurgeryDataForm").on("submit", function (e) {
        e.preventDefault();
        if (!confirm("Are you sure you want to update this surgery?")) return;

        $('#category-edit-exists-message, #subcategory-edit-exists-message').hide().text('');

        $.ajax({
            url: "{{ route('update_org_medication') }}",
            type: "POST",
            dataType: "json",
            data: $(this).serialize(),
            success: function (response) {
                if (response.status == 200) {
                    renderSurgeryTable();
                    showAlert('#surgery_success', 'Surgery data Updated Successfully!');
                    $('#edit_surgery_data_modal').modal('hide');
                }
            },
            error: function (response) {
                if ([409, 422].includes(response.status)) {
                    const res = response.responseJSON || response;
                    if (res.errors) {
                        if (res.errors.category) $('#category-edit-exists-message').text(res.errors.category[0]).show();
                        if (res.errors.sub_category) $('#subcategory-edit-exists-message').text(res.errors.sub_category[0]).show();
                    } else if (res.message) $('#subcategory-edit-exists-message').text(res.message).show();
                } else {
                    console.error("Unexpected error:", response);
                    alert("Unexpected error occurred. Check console.");
                }
            }
        });
    });

    // =========================
    // Change Status
    // =========================
    $('body').on('click', '.change_medicationstatus', function () {
        var id = $(this).data('id');
        var title = $(this).attr('data-original-title');
        if (!confirm(`Are you sure you want to ${title} this surgery?`)) return;

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.post('/org/change_medicationstatus/' + id, { id: id }, function (response) {
            renderSurgeryTable();
            showAlert('#surgery_success', `Surgery ${response} Successfully!`);
            $(window).scrollTop($(".main-content").offset().top);
        });
    });

    // =========================
    // Vendor / Device Section
    // =========================
    function loadDevicesByVendor(vendorId, preselectedIds = []) {
        var $list = $('#device_list');
        if (!vendorId) { $list.empty(); $("#device-container").hide(); return; }

        $.get('/org/get-devices-by-vendor/' + vendorId, function (response) {
            var devices = response.devices || response;
            $list.empty();
            if (devices.length) {
                devices.forEach((device, i) => {
                    var checked = preselectedIds.includes(device.id.toString()) ? 'checked' : '';
                    $list.append(`
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="device_id[]" value="${device.id}" id="device_${i}" ${checked}>
                            <label class="form-check-label" for="device_${i}">${device.device}</label>
                        </div>
                    `);
                });
                $("#device-container").show();
            } else $("#device-container").hide();
        }).fail(() => $("#device-container").hide());
    }

    $('#vendor_type_id').on('change', function () {
        loadDevicesByVendor($(this).val());
    });

    // =========================
    // Form submission via AJAX
    // =========================
    form.ajaxForm("AddMedicationForm", onMedicationSaveData, function () { return true; });

});
</script>

