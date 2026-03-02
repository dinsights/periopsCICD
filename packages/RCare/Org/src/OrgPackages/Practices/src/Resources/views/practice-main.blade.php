@extends('Theme::layouts_2.to-do-master')
@section('main-content')
<div class="row mb-4" id="call-sub-steps">
    <div class="col-md-12">
        <div class="card12"> 
            <div class="row ">
                <div class="col-md-12 ">  
                    <div class="card text-left">
                        <div class="card-body" >
                            <h4 class="card-title mb-3">Clinic</h4>
                            @include('Theme::layouts.flash-message')
                            @if(isset($message))
                                <div class="col-sm-12">
                                    <div class="alert  alert-danger alert-dismissible fade show" role="alert">
                                    $message
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                    </div>
                                </div>
                            @endif
                            <ul class="nav nav-tabs" id="myIconTab" role="tablist">
                                <!-- <li class="nav-item">
                                    <a class="nav-link active" id="practice-icon-tab" data-toggle="tab" href="#practice" role="tab" aria-controls="practice" aria-selected="true"><i class="nav-icon color-icon i-Telephone mr-1"></i>Practice</a>
                                </li>
                                 -->
                            </ul>
                            <div class="tab-content" id="myIconTabContent">
                                <div class="tab-pane show active" id="practice" role="tabpanel" aria-labelledby="practice-icon-tab">
                                    @include('Practices::practice-list')
                                </div>
                               
                            </div>
                        </div>
                    </div>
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
var renderPracticeTable =  function() {
    var columns= [
          {data: 'DT_RowIndex', name: 'DT_RowIndex'},
          {data: 'name', name: 'name'},
          {data: 'location',name: 'location'},
          {data: 'number', name: 'number'},
          {data: 'address', data:'address'},
          {data: 'phone', name: 'phone'},
           {data: 'created_at',type: 'date-dd-mm-yyyy h:i:s', name: 'created_at',"render":function (value) {
                   if (value === null) return "";
                        return util.viewsDateFormatWithTime(value);
                    }
                },
          {data: 'users',
              mRender: function(data, type, full, meta){
                  if(data!='' && data!='NULL' && data!=undefined){
                      l_name = data['l_name'];
                      if(data['l_name'] == null && data['f_name'] == null){
                        l_name = '';
                        return '';
                      } else {
                        return data['f_name'] + ' ' + l_name;
                      }
                  } else { 
                      return ''; 
                  }    
              },orderable: false
          }, 
          {data: 'updated_at',name:'updated_at'},
          {data: 'action', name: 'action', orderable: false, searchable: false},
    ];
    var table = util.renderDataTable('practiceList', "{{ route('org_practices_list') }}", columns, "{{ asset('') }}");   
};


$(document).ready(function() {
    practices.init();
    renderPracticeTable(); 
    $("#addPractice").click(function() {
        $("#AddPracticeForm")[0].reset(),
        $(".invalid-feedback").text(""),
        $(".form-control").removeClass("is-invalid"),
        $("#add_practice_modal").modal("show"),
        $("#addPractice").html("Add Clinic")
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        } 
    });
    // $("[name='practice_id']").on("change", function () {
    //     util.updatePhysicianListWithoutOther(parseInt($(this).val()), $("#providers"))
    // });
            
});

let vendorCount = 0; 

function additionalVendor(triggerElement) {
    vendorCount++;
    // Clone the select from the original field
    let $selectOriginal = $('#vendor_name');
    let $selectClone = $selectOriginal.clone();

    $selectClone
        .attr('id', 'vendor_name_' + vendorCount)  // unique ID
       // .attr('name', 'vendor_id[]') // ✅ This line ensures form submission
        .val('')                                   // clear selected value
        .removeClass('select2-hidden-accessible')  // remove previous select2
        .next('.select2-container').remove();      // remove previous select2 container

         $selectClone.val(''); // clear selected value new added in code 

    let $wrapper = $(`
        <div class="row btn_remove mb-2 align-items-center" id="vendor_wrapper_${vendorCount}">
            <div class="col-md-5 form-group mb-3 pl-3">
                <label>Vendor Name <span class='error'>*</span></label>
            </div>
            <div class="col-md-1 d-flex align-items-center">
                <i class="remove-icons i-Remove" title="Remove Vendor" style="cursor:pointer;"></i>
            </div>
        </div>
    `);

    // Add the cloned select inside the label div
    $wrapper.find('.col-md-5').append($selectClone);

    // Add remove event only for this wrapper
    $wrapper.find('i.remove-icons').on('click', function () {
        $(this).closest('.btn_remove').remove();  // only this one gets removed
    });

    // Append the wrapper to the target container
    $(triggerElement).closest('form').find('#append_vendors').append($wrapper);

     // ✅ Re-initialize select2
   // $selectClone.select2();

}



$('body').on('click', '.vendorPractices', function () {
    var id = $(this).data('id');
    console.log('Vendor button clicked');
    $("input").removeClass("is-invalid");
    $("select").removeClass("is-invalid");
    $('.invalid-feedback').html('');

    // Reset the form to clear all inputs and selects
    $('#vendorPracticeForm')[0].reset();

    // Clear the error/success message container
    $('#vendor-error-msg').html('');

    // Remove dynamically added vendor selects
    $('#append_vendors').html('');

    // Clear and reset the original vendor select
    $('#vendor_name').empty().append('<option value="">Select Vendor</option>');

    // Reset submit button text to Save
    $('.btn-primary[type="submit"]').text('Save');
    $('#plus_icon_vendor_btn').show();

    $('#hidden_edit_vendor_id').val('');
    $('#vendor_practice_modal').modal('show');

    // Clear previous options in dropdown
    $('#vendor_name').empty().append('<option value="">Select Vendor</option>');


    // Fetch Physician Data (like editProvider)
    $.get("/org/ajax/practice_populate/" + id + "/populate", function (data) {
        if (data.EditPracticeForm && data.EditPracticeForm[0]) {
            $('#practice_id').val(data.EditPracticeForm[0].id); // hidden input
            $('#vendor_practice_name').text(data.EditPracticeForm[0].name);
            // ✅ After setting physician ID, load their assigned vendors
            // loadVendorListTable(data.EditPracticeForm[0].uid);
        }
    });

    let vendorOptionsHTML = '<option value="">Select Vendor</option>';  

    // Fetch Vendors
    $.ajax({
        url: "{{ route('getvendorsphysiciandata') }}",
        method: "GET",
        success: function (response) {
            if (response.vendors) {
                response.vendors.sort((a, b) => a.vendor_name.localeCompare(b.vendor_name));

                $.each(response.vendors, function (index, vendor) {
                    //$('#vendor_name').append('<option value="' + vendor.id + '">' + vendor.vendor_name + '</option>');
                    vendorOptionsHTML += '<option value="' + vendor.id + '">' + vendor.vendor_name + '</option>';
                });

                // Populate the initial select dropdown
            $('#vendor_name').html(vendorOptionsHTML);

            }
        },
        error: function () {
            console.error("Error fetching vendors.");
        }
    });


});

</script>
@endsection
