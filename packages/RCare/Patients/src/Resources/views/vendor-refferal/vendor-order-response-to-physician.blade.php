<div class="mt-3">
    @include('Theme::layouts.flash-message')

    <div id="response-msg"></div>

    <div class="table-responsive">
        <table id="vendororder-physician-resposne-history-list" class="display table table-striped table-bordered nowrap" style="width: 100%; font-size: small;">
            <thead>
                <tr>
                    <th>Sr No.</th>
                    <th>Order ID</th>
                    <th>Patient Name</th>
                    <th>Physician Name</th>
                    <!-- <th>Vendor Name</th> -->
                    <th>Notes</th>
                    <th>Uploaded File</th>
                    <th>Record Date</th>
                </tr>
            </thead>
            <tbody>
                <!-- Populated by DataTable -->
            </tbody>
        </table>
    </div>
</div>


   