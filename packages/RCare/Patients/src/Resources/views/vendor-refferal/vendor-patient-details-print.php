<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Vendor Referral</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f7f9fc;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .container {
            background-color: white;
            max-width: 800px;
            margin: auto;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 20px;
            border-bottom: 3px solid #007bff;
        }

        .header img {
            height: 60px;
            margin-bottom: 10px;
        }

        .header h3 {
            color: #007bff;
            font-size: 24px;
            margin: 0;
        }

       
        .info-row {
            margin-bottom: 12px;
        }

        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 200px;
        }

        .info-value {
            display: inline-block;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ccc;
        }

        .signature-line {
            margin-top: 30px;
            height: 50px;
            border-bottom: 1px solid #000;
            width: 250px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="<?php echo public_path('assets/images/logo.png') ?>" alt="Logo">
            <h3>Periop Ortho</h3>
        </div>
        <h4 class="header">Patient Vendor Referral</h4>
        <?php //dd($vendorUser->email);?>
        <div class="info-row">
            <span class="info-label">Patient Name:</span>
            <span class="info-value">
                <?php echo ($patient['static']['fname'] ?? '') . ' ' . ($patient['static']['lname'] ?? ''); ?>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Email:</span>
            <span class="info-value"><?php echo $patient['static']['email'] ?? ''; ?></span>
        </div>

        <div class="info-row">
            <span class="info-label">Mobile:</span>
            <span class="info-value"><?php 
            $countryCode = $patient['static']['country_code'] ?? '';
            $mobile      = $patient['static']['mob'] ?? '';
            echo $countryCode . ' ' . $mobile;
            ?></span>
        </div>

        <!-- <div class="info-row">
            <span class="info-label">DOB:</span>
            <span class="info-value">
                <?php
                    //echo !empty($patient['static']['dob']) ? date('m/d/Y', strtotime($patient['static']['dob'])) : '';
                ?>
            </span>
        </div> -->

        <div class="info-row">
            <span class="info-label">Gender:</span>
            <span class="info-value">
                <?php
                    $genderMap = [
                        0 => 'Male',
                        1 => 'Female',
                        2 => 'Other',
                        3 => 'Prefer not to say'
                    ];
                    $genderCode = $patient['static']['gender'] ?? null;
                    echo $genderMap[$genderCode] ?? 'Unknown';
                ?>
            </span>
        </div>

        <!-- <div class="info-row">
            <span class="info-label">Surgery Name:</span>
            <span class="info-value">  <?php //echo $surgeryRecord->surgeryName->name ?? ''; ?> </span>
        </div>

        <div class="info-row">
            <span class="info-label">Surgery Date:</span>
            <span class="info-value">
               <?php 
                   // echo !empty($surgeryRecord->surgery_date)? \Carbon\Carbon::parse($surgeryRecord->surgery_date)->format('m/d/Y'): ''; 
                ?>
            </span>
        </div> -->

        <div class="info-row">
            <span class="info-label">Vendor Name:</span>
            <span class="info-value"> <?php echo $vendor->vendor_name ?? ''; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Vendor Fax Number:</span>
            <span class="info-value"> <?php echo $vendor->fax_number ?? ''; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Vendor Email Id:</span>
            <span class="info-value"> <?php echo $vendorUser->email ?? ''; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Vendor Type:</span>
            <span class="info-value"><?php echo $vendorType->name ?? ''; ?></span>
        </div>

        <!-- <div class="info-row">
            <span class="info-label">Scheduled Date:</span>
            <span class="info-value">
                <?php //echo !empty($patientVendorRefferalData->schedule_start_date) ? date('m/d/Y', strtotime($patientVendorRefferalData->schedule_start_date)): ''; ?>
            </span>
        </div> -->

        <!-- <div class="info-row">
            <span class="info-label">Execution Time (CST):</span>
            <span class="info-value">
                <?php
                    //if (!empty($patientVendorRefferalData->schedule_time)) {
                        // $time = new DateTime($patientVendorRefferalData->schedule_time, new DateTimeZone('UTC'));
                        // $time->setTimezone(new DateTimeZone('America/Chicago')); // CST/CDT
                        // echo $time->format('h:i:s A');
                        //echo $patientVendorRefferalData->schedule_time;
                    //}
                ?>
            </span>
        </div> -->

        <div class="info-row">
            <span class="info-label">Comments:</span>
            <span class="info-value"><?php echo $patientVendorRefferalData->comment ?? ''; ?></span>
        </div>

        <div class="info-row">
            <span class="info-label">Relevant Clinical Notes:</span>
            <span class="info-value"><?php echo $patientVendorRefferalData->relevant_clinical_notes ?? ''; ?></span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Site Specific Instructions:</span>
            <span class="info-value"><?php echo $patientVendorRefferalData->site_specific_instructions ?? ''; ?></span>
        </div>

        
        <div class="info-row">
            <span class="info-label">Devices:</span>
            <span class="info-value">
                <?php 
                    if (!empty($devices) && is_array($devices)) {
                        echo implode(', ', $devices);
                    } else {
                        echo 'N/A';
                    }
                ?>
            </span>
        </div>

        <?php if (!empty($patientVendorRefferalData->attachment_documents)) : ?>
            <a href="<?php echo $patientVendorRefferalData->attachment_documents; ?>" target="_blank">
                View Uploaded Document
            </a>
        <?php else : ?>
            N/A
        <?php endif; ?>

    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="info-row">
            <span class="info-label">Date:</span>
            <span class="info-value"><?php echo \Carbon\Carbon::now()->format('m/d/Y'); ?></span>
        </div>
        <div class="signature-line"></div>
        <div class="info-value">Signature</div>
    </div>

</body>
</html>
