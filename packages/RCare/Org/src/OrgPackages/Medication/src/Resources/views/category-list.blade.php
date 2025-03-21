@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
<div class="tsf-step-content">
  <div class="row">
    <div class="col-lg-12 mb-3">
      <div class="card">
        <div id="category_success"></div>
        <div class=" card-body">
          <div class="row">
           <div class="col-md-10">
            <!-- <h4 class="card-title mb-3">Physicians Type</h4> -->
          </div>
          <div class="col-md-2">
            <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="AddCategory"> Add Category</a>  
          </div>
          <div class="separator-breadcrumb border-top"></div>
          <!-- <div id="provider_type_success"></div> -->
          
          @include('Theme::layouts.flash-message')
          <div class="table-responsive">
            <table id="CategoryList" class="display table table-striped table-bordered" style="width:100%">
              <thead>
                <tr>
                  <th width='20px'>Sr No.</th>
                  <th width='20px'>Category</th> 
                  <th width='20px'>Last Modifed By</th>
                  <th width='20px'>Last Modifed On</th>   
                  <th width='20px'>Action</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <div class="mc-footer">
         <div class="row">
          <div class="col-lg-12 text-right" id="call-save-button" >
          </div>
        </div>
      </div>
    </div>
    </div>
    </div>
</div>
</div>


<div class="modal fade" id="edit_category_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
     <div class="modal-header">
      <h4 class="modal-title" id="modelHeading1">Edit Category</h4>
      <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('update_org_category') }}" method="POST" id="EditCategoryForm" name="EditCategoryForm" class="form-horizontal">
        {{ csrf_field() }}
        <div class="modal-body">  
          <input type="hidden" name="id" id="hidden_category_id">
          <div class="form-group">
            <div class="row">
              <div class="col-md-12  form-group mb-3 ">
               <label for="categoryname">Category<span style="color:red">*</span></label>
                  @text("category",["id" =>"module-category-edit"])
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


<div class="modal fade" id="add_category_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Add Category</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('create_org_category') }}" name="AddCategoryForm" id="AddCategoryForm" method="post">
        {{ csrf_field() }}
        <div class="modal-body">
          <div class="form-group">
            <div class="row">
              <div class="col-md-12  form-group mb-3 ">
               <label for="physicianame">Category<span style="color:red">*</span></label>
               @text("category")
             </div>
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
<script type="text/javascript">
  var renderCategoryTable =  function() {
      var columns=[
          {data: 'DT_RowIndex', name: 'DT_RowIndex'},
          {data: 'category', name: 'category'},    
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
      var table = util.renderDataTable('CategoryList', "{{ route('org_medication_category_list') }}", columns, "{{ asset('') }}");   
  };

  $(document).ready(function() {
   renderCategoryTable();
       $("#AddCategory").click(function(){
            $("#AddCategoryForm")[0].reset(),
            $(".invalid-feedback").text(""),
            $(".form-control").removeClass("is-invalid"),
            $("#AddCategoryForm")[0].reset(),
            $("#add_category_modal").modal("show");
        });

        
        var onCategorySaveData = function (formObj, fields, response) {
            var form_name = 'AddCategoryForm';//fields.values.form_name;
            if (response.status == 200) {
                // $('#add_category_modal').modal('hide');
                // renderCategoryTable();
                // $("#AddCategoryForm")[0].reset();
                // var scrollPos = $(".main-content").offset().top;
                // $(window).scrollTop(scrollPos);
                // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                //                 '<strong> Category saved successfully!</strong></div>';     
                // $("#category_success").html(txt);
                // $("#category_success").show();
                // // Hide the alert after 5 seconds
                // setTimeout(function () {
                //     $("#category_success").fadeOut('slow', function() {
                //         $(this).remove(); // Remove the alert element from the DOM
                //     });
                // }, 5000);

                renderCategoryTable();
                $("#category_success").show();
                var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Category Added Successfully!</strong></div>';
                $("#category_success").html(txt);
                // $("#success").html('<strong>User Saved Successfully!</strong>');        
                $('#AddCategoryForm').trigger("reset");
                $('#add_category_modal').modal('hide');
                var scrollPos = $(".main-content").offset().top;
                $(window).scrollTop(scrollPos);
<<<<<<< HEAD
                setTimeout(function () { $("#category_success").hide(); }, 5000);
                // refreshSurgeryCategoryDropdown();

=======
                var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                '<strong> Category saved successfully!</strong></div>';     
                $("#category_success").html(txt);
                $("#category_success").show();
                // Hide the alert after 5 seconds
                // setTimeout(function () {
                //     $("#category_success").fadeOut('slow', function() {
                //         $(this).remove(); // Remove the alert element from the DOM
                //     });
                // }, 5000);
               setTimeout(function () { $("#category_success").hide(); }, 5000);
                
>>>>>>> 1033af3130436a162b7793292399236163ba6bf6
            }
        };
        
        form.ajaxForm("AddCategoryForm", onCategorySaveData, function () {
            return true;
        });
       
        $('body').on('click', '.editCategory', function (){
            var id = $(this).data('id');
                $("input").removeClass("is-invalid");
                $("select").removeClass("is-invalid");
                $('.invalid-feedback').html('');
                $('#edit_category_modal').modal('show');
                $.get("/org/ajax/populateCategory" +'/' + id +'/categorypopulate', function (data) {
                    // alert(data.editCategoryForm.static.category);
                    $('#hidden_category_id').val(id); 
                    $('#module-category-edit').val(data.editCategoryForm.static.category);
                });
        });

        
            var onCategoryUpdate = function (formObj, fields, response) {
              var checkstr = confirm("Are you sure you want to update this surgery category?");
              if(checkstr == true){
                var form_name = 'EditCategoryForm';//fields.values.form_name;
                if (response.status == 200) {
                  // $('#edit_category_modal').modal('hide');
                  // renderCategoryTable(); 
                  // var scrollPos = $(".main-content").offset().top;
                  // $(window).scrollTop(scrollPos);
                  // var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                  //                 '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                  //                 '<strong> Category updated successfully!</strong></div>';     
                  // $("#category_success").html(txt);
                  // $("#category_success").show();
                  // // Hide the alert after 5 seconds
                  // setTimeout(function () {
                  //     $("#category_success").fadeOut('slow', function() {
                  //         $(this).remove(); // Remove the alert element from the DOM
                  //     });
                  // }, 5000);

                  renderCategoryTable();
                  $("#category_success").show();
                  var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Category data Updated Successfully!</strong></div>';
                  $("#category_success").html(txt);
                  //$('#user_details').trigger("reset");
                  $('#edit_category_modal').modal('hide');
                  var scrollPos = $(".main-content").offset().top;
                  $(window).scrollTop(scrollPos);
<<<<<<< HEAD
                  setTimeout(function () { $("#category_success").hide(); }, 5000);
                  // refreshSurgeryCategoryDropdown();
=======
                  var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                  '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                  '<strong> Category updated successfully!</strong></div>';     
                  $("#category_success").html(txt);
                  $("#category_success").show();
                  // Hide the alert after 5 seconds
                  // setTimeout(function () {
                  //     $("#category_success").fadeOut('slow', function() {
                  //       $(this).find('.alert').remove(); // Remove the alert element from the DOM
                  //     });
                  // }, 5000);
                  setTimeout(function () { $("#category_success").hide(); }, 5000);
>>>>>>> 1033af3130436a162b7793292399236163ba6bf6

                }
              }else{
                return false;
              }
            };
            
            form.ajaxForm("EditCategoryForm", onCategoryUpdate, function () {
                return true;
            });


            
<<<<<<< HEAD
        //  $('body').on('click', '.changeCategorystatus', function () {
        //     var data = $(this).data("id");
        //     var parts = data.split('/'); 
        //     var id = parts[0];
        //     var status = parts[1];
        //     if(status == 1){
        //       var checkstr = confirm("Are you sure you want to deactivate this surgery category?");
        //     }else{
        //       var checkstr = confirm("Are you sure you want to activate this surgery category?");
        //     }
        //     if(checkstr == true){
        //         $.ajax({
        //             type: "get",
        //             url: "/org/changeCategorystatus"+'/'+ id,
        //             success: function (data){
        //             renderCategoryTable(); 
        //             var scrollPos = $(".main-content").offset().top;
        //             $(window).scrollTop(scrollPos);
        //             var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
        //                             '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        //                             '<strong> Category status updated successfully!</strong></div>';     
        //             $("#category_success").html(txt);
        //             $("#category_success").show();
        //             // Hide the alert after 5 seconds
        //             setTimeout(function () {
        //                 $("#category_success").fadeOut('slow', function() {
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
        
        $('body').on('click', '.changeCategorystatus', function () {
          var id = $(this).data('id');
          var title =$(this).attr('data-original-title');
          
          if (confirm("Are you sure you want to "+ title +" this surgery category")) {
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });
              $.ajax({
                  type: 'post',
                  url: '/org/changeCategorystatus/' + id,
                  // data: {"_token": "{{ csrf_token() }}","id": id},
                  data: { "id": id },
                  success: function (response) {
                    renderCategoryTable();
                      $("#category_success").show();
                      var txt = '<div class="alert alert-success alert-block " style="margin-left: 1.1em;margin-right: 1.1em;"><button type="button" class="close" data-dismiss="alert">× </button><strong>Category '+ response +' Successfully!</strong></div>';
                      $("#category_success").html(txt);
                      var scrollPos = $(".main-content").offset().top;
                      $(window).scrollTop(scrollPos);
                      setTimeout(function () {
                          $("#category_success").hide();
                      }, 5000);
                      // refreshSurgeryCategoryDropdown();
                  }
              });
          } else { return false; }
=======
         $('body').on('click', '.changeCategorystatus', function () {
            var data = $(this).data("id");
            var parts = data.split('/'); 
            var id = parts[0];
            var status = parts[1];
            if(status == 1){
              var checkstr = confirm("Are you sure you want to deactivate this surgery category?");
            }else{
              var checkstr = confirm("Are you sure you want to activate this surgery category?");
            }
            if(checkstr == true){
                $.ajax({
                    type: "get",
                    url: "/org/changeCategorystatus"+'/'+ id,
                    success: function (data){
                    renderCategoryTable(); 
                    var scrollPos = $(".main-content").offset().top;
                    $(window).scrollTop(scrollPos);
                    var txt = '<div class="alert alert-success alert-block" style="margin-left: 1.1em;margin-right: 1.1em;">' +
                                    '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                                    '<strong> Category status updated successfully!</strong></div>';     
                    $("#category_success").html(txt);
                    $("#category_success").show();
                    // Hide the alert after 5 seconds
                    // setTimeout(function () {
                    //     $("#category_success").fadeOut('slow', function() {
                    //       $(this).find('.alert').remove(); // Remove the alert element from the DOM
                    //     });
                    // }, 5000);
                      setTimeout(function () {
                        $("#category_success").hide();
                    }, 5000);
                    },
                    error: function (data) {
                        console.log('Error:', data);
                    }
                });
            }else{
                return false;
            }
>>>>>>> 1033af3130436a162b7793292399236163ba6bf6
        });

        
  });

</script>