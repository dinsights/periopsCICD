<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Periop Ortho</title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
        }

        .container {
            margin: 50px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #0066cc;
        }

        .section {
            margin-bottom: 20px;
        }

        .section h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .info-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        .info-table td.label {
            background-color: #f1f1f1;
            font-weight: bold;
        }

        .checkbox {
            margin-top: 20px;
        }

        .submit-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .submit-btn:hover {
            background-color: #004a99;
        }
        
        h3 { font-size: 1rem; }

        @media (min-width: 576px) {
            h3  { font-size: 1rem; }
        }
        @media (min-width: 768px) {
            h3  { font-size: 1rem; }
        }
        @media (min-width: 992px) {
            h3  { font-size: 1.2rem; }
        }
        @media (min-width: 1200px) {
            h3  { font-size: 1.5rem; }
        }
    </style>
</head>
<body>
    <?php if($patient[0]->enrollment_consent !='1'){ ?>
    <div class="container">
        <h1>Welcome, <?php echo $patient[0]->fname;?> <?php echo $patient[0]->lname;?> <?php echo $patient[0]->suffix;?>! 👋</h1>
        <p>Please review the consent form and accept the terms and conditions to proceed.</p>
        <form action="" method="post" id="enrollment_concent_form" name="enrollment_concent_form">
            @csrf <!-- Laravel CSRF Token -->
            <div class="section">
                <h3>I consent to the use of Periop Ortho for my perioperative care.</h3>
                <p>Persons/Organization receiving medical records: Periop Ortho and <?php if(isset($patient[0]->practices['name'])){
                echo $patient[0]->practices['name'].' '. $patient[0]->practices['location']; 
                }?>
                Hospital.</p>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="section">
                        <h3>Patient's Details</h3>
                        <input type="hidden" name ="pid" id ="pid" value = <?php echo $patient[0]->pid ?>>
                        <table class="info-table">
                            <tr>
                                <td class="label">Name:</td>
                                <td><?php echo $patient[0]->fname." ". $patient[0]->lname?></td>
                            </tr>
                            <tr>
                                <td class="label">Gender:</td>
                                <td><?php if ($patient[0]->gender == 0){
                                    echo "Male";
                                }else if($patient[0]->gender == 1){
                                    echo "Female";
                                }else if($patient[0]->gender == 2){
                                    echo "Other";
                                }else {
                                    echo "Prefer Not to Say";
                                }?></td> 
                            </tr>
                            <tr>
                                <td class="label">Date of Birth:</td>
                                <td><?php echo date('m-d-Y', strtotime($patient[0]->dob))?></td>
                            </tr>
                            <tr>
                                <td class="label">Patient's Address:</td>
                                <td>
                                <?php
                                    if (!empty($patient) && isset($patient[0])) {
                                        $addressParts = array_filter([
                                            $patient[0]->address ?? '',
                                            $patient[0]->city ?? '',
                                            $patient[0]->state ?? '',
                                            $patient[0]->pincode ?? ''
                                        ]);

                                        if (!empty($addressParts)) {
                                            echo implode(', ', $addressParts);
                                        } else {
                                            echo 'N/A'; // or leave blank: echo '';
                                        }
                                    } else {
                                        echo 'N/A'; // or leave blank if no patient record
                                    }
                                ?>
                                </td>

                            </tr>
                        </table>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="section">
                        <h3>Persons/Organizations Providing Medical Records</h3>
                        <table class="info-table">
                            <tr>
                                <td class="label">Clinic Name:</td>
                                <td><?php 
                                if(isset($patient[0]->practices['name'])){
                                    echo $patient[0]->practices['name'].' '. $patient[0]->practices['location']; 
                                }
                                    
                                ?></td>
                            </tr>
                            <tr>
                                <td class="label">Address:</td>
                                <td><?php
                                if(isset($patient[0]->practices['address'])){
                                    echo $patient[0]->practices['address'];
                                }
                                ?></td>
                            </tr>
                            <tr>
                                <td class="label">Phone:</td>
                                <td><?php
                                if(isset($patient[0]->practices['phone'])){
                                    echo $patient[0]->practices['phone'] ;
                                }
                                 ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>Purpose of USE or Disclosure</h3>
                <p>This information for which I am authorizing disclosure will be used for the following purposes:</p>
                <ul>
                    <li>My personal records</li>
                    <li>Sharing with other health care providers as needed</li>
                    <li>Preoperative evaluation and peri-operative care</li>
                    <li>Research purposes of Periop Ortho and <b><?php if(isset($patient[0]->practices['location'])){ echo $patient[0]->practices['location'];} ?></b> Hospital</li>
                    <li>Other:</li>
                </ul>
            </div>

            <div class="section">
                <h3>Specific Description of Information</h3>
                <ul>
                    <li>Patient health history</li>
                    <li>Medication history and list</li>
                    <li>Problem list</li>
                    <li>Clinic notes from health records</li>
                </ul>
            </div>

            <div class="section">
                <h3>Authorization Statements</h3>
                <p>The patient or the patient’s representative must read and initial the following statements:</p>
                <p>I understand that I have the right to revoke this authorization anytime. I understand that I must provide my revocation in writing to the entity privacy coordinator. I understand that the revocation does not apply to the information that has already been released in response to this authorization and hence cannot be revoked. I understand that the revocation will not apply to my health insurance provider when the law provides my insurance company with the right to contest a claim under my policy.</p>
                <p>I understand that I may revoke this authorization at any time by notifying the Periop Ortho Health System Privacy Officer in writing, however, it will not affect the extent to which Periop Ortho took action in reliance on the authorization.</p>
                <p>I understand that Periop Ortho may not condition the provision of treatment, payment, enrollment in a health plan, or eligibility for benefits on signing this authorization, except under the following circumstances:</p>
                <p>I accept to participate in research projects for research purposes of Periop Ortho and The <b><?php if(isset($patient[0]->practices['location'])){ echo $patient[0]->practices['location'];} ?></b> Hospital System on signing my authorization to use and disclose PHI in the research.</p>
                <p>Initial enrollment in health plans can be conditioned on signing an authorization for the health plan to review PHI to make eligibility determinations.</p>
                <p>Furnishing healthcare services to me at the request of a third party can be conditioned on me signing an authorization for disclosure for the PHI to the third party requesting the treatment.</p>
            </div>

            <div class="checkbox">
                <input type="checkbox" id="enrollment_consent" name="enrollment_consent">
                <label for="enrollment_consent">I accept the terms and conditions.</label>
            </div>

            <div class="submit-btn-container">
                <button type="button" class="submit-btn" id="submit-btn">Next</button>
            </div>
        </form>
    </div>
    <?php } else { ?>
    <div class="container">
        <h1>Enrollment consent response has been captured.</h1>
        <p>Thank you for choosing Periop Ortho as your care coordinator in partnership with your physician. We have received your enrollment consent successfully.</p>
    </div> 
    <?php } ?>

    <!-- Bootstrap JS and dependencies (optional) -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#submit-btn').on('click', function (e) {
                e.preventDefault();
                var pid = $("#pid").val(); 
                // Check if the checkbox is checked
                if (!$('#enrollment_consent').is(':checked')) {
                    alert('Please accept the terms and conditions.');
                    return;
                }
                // Serialize form data
                var formData = $('#enrollment_concent_form').serialize();
                $.ajax({
                    url: '/ajax/save/enrollment_consent/'+pid, // Replace with your actual backend URL
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        // Handle success response 
                        alert('Thank you for choosing Periop Ortho as your care coordinator partner. Please save this number for future reference. You will get important reminders and information about your preoperative and postoperative care, surgery in the coming days.!');
                        // Redirect to another page after successful submission
                        window.location.href = '/enroll_question/'+pid; // Replace with your actual URL
                    },
                    error: function (xhr, status, error) {
                        // Handle error response
                        alert('Error submitting the form. Please try again.');
                    }
                });
            });
        });
    </script>
</body>
</html>
