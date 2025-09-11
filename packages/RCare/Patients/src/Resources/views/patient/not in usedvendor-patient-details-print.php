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

    <div class="section">
        <label>Patient Name:</label>
        <span>{{ $patient->fname }} {{ $patient->lname }}</span>
    </div>

    <div class="section">
        <label>Email:</label>
        <span>{{ $patient->email }}</span>
    </div>

    <div class="section">
        <label>Phone:</label>
        <span>{{ $patient->mob }}</span>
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
        <label>Comments:</label>
        <p>{{ $patient->vendorReferral->comment ?? '-' }}</p>
    </div>
</body>
</html>
