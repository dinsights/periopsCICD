@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
<div class="tsf-step-content">
  <div class="row">
    <div class="col-lg-12 mb-3">
      <div class="card">
        <div class="alert alert-success" id="success-alert" style="display: none;">
          <button type="button" class="close" data-dismiss="alert">x</button>
          <strong>Services Data Saved Successfully</strong><span id="text"></span>
        </div>
        <div id="provider_Services_success"></div>
        <div class=" card-body">
          <div class="row">
            <div class="col-md-10">
            </div>
            <div class="col-md-2">
              <a class="btn btn-success btn-sm mb-4" href="javascript:void(0)" id="addServices"> Add Services</a>
            </div>
            <div class="separator-breadcrumb border-top"></div>

            @include('Theme::layouts.flash-message')
            <div class="table-responsive">
              <table id="ServicesList" class="display table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                    <th width='10px'>Sr No.</th>
                    <th>Service Name</th>
                    <th>CPT Code</th>
                    <th>Devices</th>
                    <th>Last Modifed By</th>
                    <th>Last Modifed On</th>
                    <th>Actions</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <div class="mc-footer">
            <div class="row">
              <div class="col-lg-12 text-right" id="call-save-button">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="edit_services_modal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modelHeading1">Edit services</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form action="{{ route('update_org_services') }}" method="POST" id="EditServicesForm" name="EditServicesForm" class="form-horizontal">
        {{ csrf_field() }}
        <div class="modal-body">
          <input type="hidden" name="id" id="hidden_Services_id">
          <input type="hidden" name="vendor_id" id="hidden_vendor_id">
          <div class="form-group">
            <div class="row">
              <div class="col-md-6 form-group mb-3">
                 <label for="f_name"><span class="error">*</span> Service Name</label>
                 @text("f_name", ["id" => "editf_name", "class" => "capital-first "])
              </div>
              <div class="col-md-6 form-group mb-3">
                 <label for="cpt_code"> CPT Code</label>
                 @text("cpt_code", ["id" => "editcpt_code"])
              </div>
              <div class="col-md-12 form-group mb-3">
                  <label for="devices"><span class="error">*</span> Devices</label>
                  
                  <div id="device-list-edit">
                    <div class="input-group mb-2 device-input">
                      <input type="text" name="devices[]" class="form-control" placeholder="Enter device name" required>
                       <!-- <i class="i-Remove btn btn-danger btn-remove-device" title="Remove Devices"></i> -->
                    </div>
                  </div>
                   <i class="plus-icons i-Add" id="add-device-btn-edit" class="btn btn-secondary btn-sm" title="Add Devices"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <div class="mc-footer">
            <div class="row">
              <div class="col-lg-12 text-right">
                <button type="submit" class="btn  btn-primary m-1">Update</button>
                <button type="button" class="btn btn-outline-secondary m-1" data-dismiss="modal">Cancel</button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="add_services_modal" aria-hidden="true">
  <div class="modal-dialog">
     <div class="modal-content">
       <div class="modal-header">
         <h4 class="modal-title" id="modelHeading1">Add Services</h4>
         <button type="button" class="close" data-dismiss="modal">&times;</button>
       </div>
       <form action="{{ route('create_org_services') }}" name="AddServicesForm" id="AddServicesForm" method="post">
         {{ csrf_field() }}
         <div class="modal-body">
           <div class="form-group">
             <div class="row">
               <input type="hidden" name="role" value="2">
               <div class="col-md-6 form-group mb-3">
                 <label for="f_name"><span class="error">*</span> Service Name</label>
                 @text("f_name", ["id" => "f_name", "class" => "capital-first "])
               </div>
               
               <div class="col-md-6 form-group mb-3">
                 <label for="cpt_code"> CPT Code</label>
                 @text("cpt_code", ["id" => "cpt_code"])
               </div>
               <div class="col-md-12 form-group mb-3">
                  <label for="devices"><span class="error">*</span> Devices</label>
                  
                  <div id="device-list">
                    <div class="input-group mb-2 device-input">
                      <input type="text" name="devices[]" class="form-control" placeholder="Enter device name" required>
                       <!-- <i class="i-Remove btn btn-danger btn-remove-device" title="Remove Devices"></i> -->
                    </div>
                  </div>
                   <i class="plus-icons i-Add" id="add-device-btn" class="btn btn-secondary btn-sm" title="Add Devices"></i>
                </div>

             </div>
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
       </form>
     </div>
   </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const addDeviceBtn = document.getElementById('add-device-btn');
    const deviceList = document.getElementById('device-list');

    addDeviceBtn.addEventListener('click', function () {
      const div = document.createElement('div');
      div.classList.add('input-group', 'mb-2', 'device-input');
      div.innerHTML = `
        <input type="text" name="devices[]" class="form-control" placeholder="Enter device name" required>
          <i class="i-Remove btn btn-danger btn-remove-device" title="Remove Devices"></i>
      `;
      deviceList.appendChild(div);
    });

    deviceList.addEventListener('click', function (e) {
      if (e.target.classList.contains('btn-remove-device')) {
        const inputGroup = e.target.closest('.device-input');
        if (inputGroup) inputGroup.remove();
      }
    });


    const addDeviceBtnEdit = document.getElementById('add-device-btn-edit');
    const deviceListEdit = document.getElementById('device-list-edit');

    addDeviceBtnEdit.addEventListener('click', function () {
      const div = document.createElement('div');
      div.classList.add('input-group', 'mb-2', 'device-input-edit');
      div.innerHTML = `
        <input type="text" name="devices[]" class="form-control" placeholder="Enter device name" required>
          <i class="i-Remove btn btn-danger btn-remove-device-edit" title="Remove Devices"></i>
      `;
      deviceListEdit.appendChild(div);
    });

    deviceListEdit.addEventListener('click', function (e) {
      if (e.target.classList.contains('btn-remove-device-edit')) {
        const inputGroup = e.target.closest('.device-input-edit');
        if (inputGroup) inputGroup.remove();
      }
    });
  });
</script>

