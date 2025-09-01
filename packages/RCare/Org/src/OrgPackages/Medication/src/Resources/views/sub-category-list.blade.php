<div class="tsf-step-content">
  <div class="row">
    <div class="col-lg-12 mb-3">
      <div class="card">
        <div class="alert alert-success" id="success-alert" style="display: none;">
          <button type="button" class="close" data-dismiss="alert">x</button>
          <strong>Sub Category  Data saved successfully! </strong><span id="text"></span>
        </div>
        <div id="subcategory_success"></div>
        <div class=" card-body">
          <div class="row">
            <div class="col-md-10">
              <!-- <h4 class="card-title mb-3">Physicians</h4> -->
            </div>
            <div class="col-md-2">
              <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addSubcategory"> Add Sub Category </a>  
            </div>
            <div class="separator-breadcrumb border-top"></div>
            <!--  <a class="btn btn-success btn-sm " href="javascript:void(0)" id="addUser"> Add Role</a>    -->            
            @include('Theme::layouts.flash-message')
            <div class="table-responsive">
              <table id="SubCategoryList" class="display table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                    <th width='20px'>Sr No.</th>
                    <th width='20px'>Category </th> 
                    <th width='20px'>Sub Category</th>
                    <th width='20px'>Last Modifed By</th>
                    <th width='20px'>Last Modifed On</th>
                    <th width='20px'>Action</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> 


<!-- Modal -->

<div class="modal fade" id="edit_subcategory_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Edit Sub category </h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body"> 
          <form action="{{ route('update_org_subcategory') }}" method="post" id="EditSubcategoryForm" name="EditSubcategoryForm" class="form-horizontal">
          {{ csrf_field() }}
          <input type="hidden" name="id" id="hidden_subcategory_id">
          <div class="form-group">
            <div class="row">
              <div class="col-md-12  form-group mb-3 ">
                <label for="physicianame">Category<span style="color:red">*</span></label>
                @selectsurgerycategory("category",["id"=>"subcategory-category-edit"])
              </div>
              <div class='invalid-feedback'></div>
              <div class="col-md-12  form-group mb-3 ">
                <label for="physicianame">Sub Category<span style="color:red">*</span></label>
                @text("sub_category", ["id" =>"subcategory-edit","placeholder" => "Enter Sub category "])
              </div>
              <div class='invalid-feedback'></div>
            </div>  
          </div>
        </div>
        <div class="card-footer">
          <div class="mc-footer">
            <div class="row">
              <div class="col-lg-12 text-right">
                <button type="submit"  class="btn  btn-primary m-1" id="updatesubtype">Update</button>
                <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="add_subcategory_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Add Sub Category </h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form action="{{ route('create_org_subcategory') }}" name="AddSubcategoryForm" id="AddSubcategoryForm" method="post">
          {{ csrf_field() }}
          <div class="form-group">
            <div class="row">
              <div class="col-md-12  form-group mb-3 ">
                <label for="physicianame">Category<span style="color:red">*</span></label>
                @selectsurgerycategory("category",["id"=>"subcategory-category"])
              </div>
              <div class='invalid-feedback'></div>
              <div class="col-md-12  form-group mb-3 ">
                <label for="physicianame">Sub Category<span style="color:red">*</span></label>
                @text("sub_category", ["placeholder" => "Enter Sub category "])
              </div>
              <div class='invalid-feedback'></div>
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
      </form>
    </div>
  </div> 
</div>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  
    var renderSubcategoryTable =  function() {
        var columns=[
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'category.category', name: 'category.category'}, 
            {data: 'sub_category', name: 'sub_category'},    
            {data: 'users.f_name', name: 'users.f_name',render: function(data, type, full, meta){
                        if(data!='' && data!='NULL' && data!=undefined){
                            return data + ' ' + full.users.l_name;
                        }else{ return '';} 
                        }
                    },
            {data: 'updated_at', name: 'updated_at',
                render: function(data, type, row) {
                var date = new Date(data);
                return date.toLocaleDateString(); // Formats the date according to the user's locale
                }
            },      
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ];
        var table = util.renderDataTable('SubCategoryList', "{{ route('org_medication_subcategory_list') }}", columns, "{{ asset('') }}");   
    };

    
    function refreshSurgeryCategoryDropdown(dropdownIds) {  
      console.log(dropdownIds);
        $.ajax({
            url: '/org/getSurgeryCategories', // Replace with your actual route
            type: 'GET',
            success: function (data) { 
              console.log(data);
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

  $(document).ready(function() {
   renderSubcategoryTable();
    
        $("#addSubcategory").click(function(){
            $("#AddSubcategoryForm")[0].reset(),
            $(".invalid-feedback").text(""),
            $(".form-control").removeClass("is-invalid"),
            refreshSurgeryCategoryDropdown('subcategory-category');
            $("#add_subcategory_modal").modal("show");
        });
        
        var onSubCategorySaveData = function (formObj, fields, response) {
            var form_name = 'AddSubcategoryForm';//fields.values.form_name;
              if (response.status == 200) {
                  // $('#add_subcategory_modal').modal('hide');
                  // renderSubcategoryTable();
                  // $("#AddSubcategoryForm")[0].reset();
                  // var scrollPos = $(".main-content").offset().top;
                  // $(window).scrollTop(scrollPos);
                  // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                  //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                  //                 '<strong> Sub Category saved successfully!</strong></div>';     
                  // $("#subcategory_success").html(txt);
                  // $("#subcategory_success").show();
                  // // Hide the alert after 5 seconds
                  // setTimeout(function () {
                  //     $("#subcategory_success").fadeOut('slow', function() {
                  //         $(this).remove(); // Remove the alert element from the DOM
                  //     });
                  // }, 5000);
                  renderSubcategoryTable();
                  $("#subcategory_success").show();
                  var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Sub Category Added Successfully!</strong></div>';
                  $("#subcategory_success").html(txt);
                  // $("#success").html('<strong>User Saved Successfully!</strong>');        
                  $('#AddSubcategoryForm').trigger("reset");
                  $('#add_subcategory_modal').modal('hide');
                  var scrollPos = $(".main-content").offset().top;
                  $(window).scrollTop(scrollPos);
                  setTimeout(function () { $("#subcategory_success").hide(); }, 5000);
            
              }
        };
        
        form.ajaxForm("AddSubcategoryForm", onSubCategorySaveData, function () {
            return true;
        });
       
        $('body').on('click', '.editSubCategory', function (){
            var id = $(this).data('id'); 
                $("input").removeClass("is-invalid");
                $("select").removeClass("is-invalid");
                $('.invalid-feedback').html('');
                refreshSurgeryCategoryDropdown('subcategory-category-edit');
                $('#edit_subcategory_modal').modal('show');
                $.get("/org/ajax/populateSubCategory" +'/' + id +'/subcategorypopulate', function (data) {
                    // alert(data.editSubCategoryForm.static.category);
                    $('#hidden_subcategory_id').val(id);
                    // debugger;
                    $('#category-edit').html(data);
                    $('#subcategory-category-edit').val(data.editSubCategoryForm.static.category).trigger('change');
                    $('#subcategory-edit').val(data.editSubCategoryForm.static.sub_category);
                });
        });

        
            var onSubcategoryUpdate = function (formObj, fields, response) {
              var checkstr = confirm("Are you sure you want to update this surgery sub-category?");
              if(checkstr == true){
                var form_name = 'EditSubcategoryForm';//fields.values.form_name;
                if (response.status == 200) {
                    // $('#edit_subcategory_modal').modal('hide');
                    // renderSubcategoryTable();
                    // var scrollPos = $(".main-content").offset().top;
                    // $(window).scrollTop(scrollPos);
                    // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                    //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                    //                 '<strong> Sub category updated successfully!</strong></div>';     
                    // $("#subcategory_success").html(txt);
                    // $("#subcategory_success").show();
                    // // Hide the alert after 5 seconds
                    // setTimeout(function () {
                    //     $("#subcategory_success").fadeOut('slow', function() {
                    //         $(this).remove(); // Remove the alert element from the DOM
                    //     });
                    // }, 5000);

                    
                    renderSubcategoryTable();
                      $("#subcategory_success").show();
                      var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Sub category data Updated Successfully!</strong></div>';
                      $("#subcategory_success").html(txt);
                      //$('#user_details').trigger("reset");
                      $('#edit_subcategory_modal').modal('hide');
                      var scrollPos = $(".main-content").offset().top;
                      $(window).scrollTop(scrollPos);
                      setTimeout(function () { $("#subcategory_success").hide(); }, 5000);
                }
              }else{
                  return false;
              }
            };
            
            form.ajaxForm("EditSubcategoryForm", onSubcategoryUpdate, function () {
                return true;
            });


            
        //  $('body').on('click', '.changeSubCategorystatus', function () { 
        //     var data = $(this).data("id");
        //     var parts = data.split('/'); 
        //     var id = parts[0];
        //     var status = parts[1];
        //     if(status == 1){
        //       var checkstr = confirm("Are you sure you want to deactivate this surgery sub-category?");
        //     }else{
        //       var checkstr = confirm("Are you sure you want to activate this surgery sub-category?");
        //     }
        //     if(checkstr == true){
        //         $.ajax({
        //             type: "get",
        //             url: "/org/changeSubCategorystatus"+'/'+ id,
        //             success: function (data){
        //             renderSubcategoryTable();
        //             var scrollPos = $(".main-content").offset().top;
        //             $(window).scrollTop(scrollPos);
        //             var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
        //                             '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        //                             '<strong> Sub category status updated successfully!</strong></div>';     
        //             $("#subcategory_success").html(txt);
        //             $("#subcategory_success").show();
        //             // Hide the alert after 5 seconds
        //             setTimeout(function () {
        //                 $("#subcategory_success").fadeOut('slow', function() {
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

        $('body').on('click', '.changeSubCategorystatus', function () {
          var id = $(this).data('id');
          var title =$(this).attr('data-original-title');
          
          if (confirm("Are you sure you want to "+ title +" this surgery sub-category")) {
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });
              $.ajax({
                  type: 'post',
                  url: '/org/changeSubCategorystatus/' + id,
                  // data: {"_token": "{{ csrf_token() }}","id": id},
                  data: { "id": id },
                  success: function (response) {
                    renderSubcategoryTable();
                      $("#subcategory_success").show();
                      var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Sub category '+ response +' Successfully!</strong></div>';
                      $("#subcategory_success").html(txt);
                      var scrollPos = $(".main-content").offset().top;
                      $(window).scrollTop(scrollPos);
                      setTimeout(function () {
                          $("#subcategory_success").hide();
                      }, 5000);
                  }
              });
          } else { return false; }
        });

  });

</script>
