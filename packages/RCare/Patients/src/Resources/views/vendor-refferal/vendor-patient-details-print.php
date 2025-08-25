<!DOCTYPE html>
<html>
<head>
    <title>Patient Vendor Referral</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        .section {
            margin-bottom: 15px;
        }
        h2 {
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
        }
        label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Patient Vendor Referral</h2>
    <?php //dd($surgery);?>
    <div class="section">
        <label>Patient Name:</label>
        <span>{{ $patient['static']['fname'] ?? '-' }} {{ $patient['static']['lname'] ?? '' }}</span>
    </div>

    <div class="section">
        <label>Email:</label>
        <span>{{ $patient['static']['email'] ?? '-' }}</span>
    </div>

    <div class="section">
        <label>Mobile:</label>
        <span>{{ $patient['static']['mob'] ?? '-' }}</span>
    </div>

    <div class="section">
        <label>DOB:</label>
        <span>{{ \Carbon\Carbon::parse($patient['static']['dob'])->format('m/d/Y') ?? '-' }}</span>
    </div>

    <div class="section">
        <label>Vendor Type:</label>
        <span>{{ $patient->vendorReferral->vendor_type ?? '-' }}</span>
    </div>

    <div class="section">
        <label>Vendor Name:</label>
        <span>{{ $patient->vendorReferral->vendor->name ?? '-' }}</span>
    </div>

    <div class="section">
        <label>Scheduled Date:</label>
        <span>{{ \Carbon\Carbon::parse($patient->vendorReferral->schedule_start_date)->format('m/d/Y') }}</span>
    </div>

    <div class="section">
        <label>Scheduled Time:</label>
        <span>{{ \Carbon\Carbon::parse($patient->vendorReferral->schedule_time)->format('h:i A') }}</span>
    </div>

    <div class="section">
        <label>Surgery Name:</label>
        <span>{{ surgery->surgeryName->name }}</span>
    </div>

    <div class="section">
        <label>Surgery Date:</label>
        <span>{{ \Carbon\Carbon::parse($surgery->surgery_date)->format('h:i A') }}</span>
    </div>
    

    <div class="section">
        <label>Comments:</label>
        <p>{{ $patient->vendorReferral->comment ?? '-' }}</p>
    </div>
</body>
</html>
