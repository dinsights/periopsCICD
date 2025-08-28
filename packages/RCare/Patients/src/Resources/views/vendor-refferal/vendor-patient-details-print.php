
<h2>Patient Vendor Referral</h2>
<?php //dd();?>
<div class="section">
    <label>Patient Name:</label>
    <span><?php echo $patient['static']['fname'] . '-' . $patient['static']['lname']; ?></span>
</div>

<div class="section">
    <label>Email:</label>
    <span><?php echo $patient['static']['email'] ?? '-' ?></span>
</div>

<div class="section">
    <label>Mobile:</label>
    <span><?php echo $patient['static']['mob'] ?? '-' ?></span>
</div>

<div class="section">
    <label>DOB:</label>
    <span><?php echo  \Carbon\Carbon::parse($patient['static']['dob'])->format('m/d/Y') ?? '-' ?></span>
</div>

<div class="section">
    <label>Vendor Type:</label>
    <span><?php echo $vendorType[0]->name ?? '-' ?></span>
</div>

<div class="section">
    <label>Vendor Name:</label>
    <span><?php echo $vendorName[0]->vendor_name ?? '-' ?></span>
</div>

<div class="section">
    <label>Scheduled Date:</label>
    <span>
    <?php echo $patientVendorRefferalData[0]->schedule_start_date 
        ? \Carbon\Carbon::parse($patientVendorRefferalData[0]->schedule_start_date)->format('m/d/Y') 
        : ''; ?>
    </span>
</div>

<div class="section"> 
    <label>Scheduled Time:</label>
    <span><?php echo \Carbon\Carbon::parse($patientVendorRefferalData[0]->schedule_time)->format('h:i A') ?></span>
        <?php echo $patientVendorRefferalData[0]->schedule_time 
        ? \Carbon\Carbon::parse($patientVendorRefferalData[0]->schedule_time)->format('h:i A') 
        : ''; ?>
    </span>
</div>

<div class="section">
    <label>Surgery Name:</label>
    <span><?php echo $surgery->surgeryName->name ?></span>
</div>

<div class="section">
    <label>Surgery Date:</label>
    <span><?php echo \Carbon\Carbon::parse($surgery->surgery_date)->format('h:i A') ?></span>
</div>

<div class="section">
    <label>Comments:</label>
    <p><?php echo $patient->vendorReferral->comment ?? '-' ?></p>
</div>
