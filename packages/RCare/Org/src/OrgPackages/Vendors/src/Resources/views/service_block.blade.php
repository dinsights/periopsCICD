<div class="row btn_remove mb-2" id="btn_removeService_{{ $count }}">
    <div class="col-md-4 form-group mb-3 pl-3">
        <label for="service_id_{{ $count }}">Service Name</label><span class='error'>*</span>
        @selectservice("service_id_$count", ["id" => "service_id_$count", "class" => "form-control service-id"])
    </div>
    <div class="col-md-4 form-group mb-3">
        <label for="cpt_code_{{ $count }}">CPT Code</label><span class='error'>*</span>
        @text("cpt_code_$count", ["id" => "cpt_code_$count", "class" => "form-control"])
    </div>
    <div class="col-md-4 form-group mb-3">
        <label for="device_id_{{ $count }}">Select Devices</label>
        <!-- <span class='error'>*</span> -->
        @selectservicedevice("device_id_$count", ["id" => "device_id_$count", "class" => "select2", "multiple" => "multiple"])
    </div>
    <div class="col-md-1 d-flex align-items-end">
        <button type="button" class="btn btn-danger btn-sm removeServiceBtn" onclick="$('#btn_removeService_{{ $count }}').remove();" title="Remove Service">
            <i class="i-Remove"></i>
        </button>
    </div>
</div>
