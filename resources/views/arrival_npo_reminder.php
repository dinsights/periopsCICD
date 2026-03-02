<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .container {
            width: 90%;
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        h2 {
            color: #2c3e50;
        }
        p {
            margin: 8px 0;
        }
        .footer {
            margin-top: 20px;
            font-size: 0.9em;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reminder: <?php echo !empty($surgery_name) ? $surgery_name : '';?> Surgery – Tomorrow</h2>
        <p>Dear <strong> <?php echo !empty($patient_name) ? $patient_name : '';?>,</strong></p>

        <p>
            This is a friendly reminder regarding your upcoming surgery scheduled for <strong>
                 <?php echo $surgery_date;?></strong>.
        </p>

        <p>Please review the important details below: </p>

        <p> <strong> Surgery Details </strong></p> 

        <p><strong>Doctor Name:</strong> <?php echo $provider_name?></p>
        <p><strong>Procedure:</strong><?php echo !empty($surgery_name) ? $surgery_name : '';?></p>
        <p><strong>Arrival Time:</strong><?php echo !empty($arrival_time) ? $arrival_time :'';?></p>
        <p><strong>Arrival Location:</strong><?php echo !empty($arrival_location) ? $arrival_location :'';?></p>
        <p> <strong>Pre-Surgery Instructions </strong></p>

        <p>Please do not eat or drink anything for <strong> <?php echo !empty($npo_hours) ? $npo_hours : '';?> hours  </strong> before your surgery (NPO).

        You may take approved medications with a small sip of water, unless instructed otherwise by your physician.

        Arrive on time to allow for check-in and pre-operative preparation.

        If you have any questions or experience any changes in your health before surgery, please contact our office as soon as possible.</p>

        <p>We look forward to taking care of you.</p>
        <p>
            <p><strong><?php echo !empty($practice_name) ? $practice_name:'';?></strong></p> 
            <p><strong><?php echo !empty($practice_phone_number) ? $practice_phone_number:'';?></strong></p>
        </p>

        <div class="footer">
            <p><strong>Thank you, </strong> </p>
            <p><img class="ps-3 img-fluid" src="<?php echo asset('assets/images/logo.png') ?>" alt="PeriOp Logo" style="max-width: 120px;"></p>
        </div>
    </div>
</body>
</html>
