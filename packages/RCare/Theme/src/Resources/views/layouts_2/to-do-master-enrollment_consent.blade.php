<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Periop Ortho – Enrollment Consent</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f7f7f7;
            font-family: Arial, sans-serif;
        }

        .container {
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h1 { color: #0066cc; }
        h3 { font-size: 1.2rem; }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        .info-table .label {
            background: #f1f1f1;
            font-weight: bold;
            width: 40%;
        }

        .consent-label {
            font-weight: bold;
            /*font-size: 1.1rem;*/
        }
 
        .submit-btn {
            background: #0066cc;
            color: #fff;
            padding: 10px 25px;
            border-radius: 5px;
            border: none;
        }

        .submit-btn:hover {
            background: #004a99;
        }
    </style>
</head>

<body>

<?php if($patient[0]->enrollment_consent != '1'){ ?>

<div class="container">

    <h1>
        Welcome, <?= $patient[0]->fname ?> <?= $patient[0]->lname ?> <?= $patient[0]->suffix ?> 👋
    </h1>

    <p>Please review and accept the consent to proceed.</p>

    <form id="enrollment_concent_form"> 
        @csrf

        <input type="hidden" id="pid" name="pid" value="<?= $patient[0]->pid ?>">

        <!-- ================= BASIC CONSENT ================= -->
        <div class="section mb-3">
            <h3>I consent to the use of Periop Ortho for my perioperative care.</h3>
            <p>Persons/Organizations receiving medical records: <strong>Periop Ortho</strong></p>
        </div>

        <!-- ================= PATIENT DETAILS ================= -->
        <div class="row">
            <div class="col-md-6">
                <h3>Patient Details</h3>
                <table class="info-table">
                    <tr>
                        <td class="label">Name</td>
                        <td><?= $patient[0]->fname ?> <?= $patient[0]->lname ?></td>
                    </tr>
                    <tr>
                        <td class="label">Gender</td>
                        <td>
                            <?= $patient[0]->gender == 0 ? 'Male' :
                               ($patient[0]->gender == 1 ? 'Female' :
                               ($patient[0]->gender == 2 ? 'Other' : 'Prefer Not to Say')) ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="label">DOB</td>
                        <td><?= date('m-d-Y', strtotime($patient[0]->dob)) ?></td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <h3>Clinic Details</h3>
                <table class="info-table">
                    <tr>
                        <td class="label">Clinic</td>
                        <td><?= $patient[0]->practices['name'] ?? 'N/A' ?></td>
                    </tr>
                    <tr>
                        <td class="label">Phone</td>
                        <td><?= $patient[0]->practices['phone'] ?? 'N/A' ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- ================= MODAL LINK ================= -->
        <div class="mt-4">
            <p>
                Please review the
                <a href="#" data-toggle="modal" data-target="#consentModal">
                    <strong>Terms & Conditions and Privacy Policy</strong>
                </a> before proceeding.<span style="color:red">*</span>
            </p>
        </div>

        <!-- ================= CHECKBOX ================= -->
        <div class="mt-2 p-1 border rounded bg-light">
            <input type="checkbox" id="enrollment_consent" name="enrollment_consent">
            <label for="enrollment_consent" class="consent-label ml-2">
                I accept the terms and conditions
            </label>
        </div>


        <!-- ================= SUBMIT ================= -->
        <div class="mt-4">
            <button type="button" id="submit-btn" class="submit-btn">Next</button>
        </div>

    </form>
</div>

<?php } else { ?>

<div class="container text-center">
    <h1>Enrollment Consent Captured</h1>
    <p>Thank you for choosing Periop Ortho.</p>
</div>

<?php } ?>

<!-- ================= CONSENT MODAL ================= -->
<div class="modal fade" id="consentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Consent & Authorization Agreement</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">

                <h5>Purpose of Use or Disclosure</h5>
                <ul>
                    <li>Personal medical records</li>
                    <li>Care coordination</li>
                    <li>Pre and post operative care</li>
                    <li>Research (Periop Ortho)</li>
                </ul>

                <hr>

                <h5>Information Covered</h5>
                <ul>
                    <li>Medical history</li>
                    <li>Medication list</li>
                    <li>Problem list</li>
                    <li>Clinical notes</li>
                </ul>

                <hr>

                <h5>Authorization Statements</h5>
                <p>
                    I understand I may revoke this authorization in writing at any time.
                    Revocation does not apply to information already disclosed.
                </p>
                <p>
                    I understand this authorization is voluntary and treatment is not
                    conditioned on signing except as permitted by law.
                </p>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<!-- ================= JS ================= -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
$('#submit-btn').on('click', function () {

    if (!$('#enrollment_consent').is(':checked')) {
        $('.consent-label').css('color', 'red');
        alert('Please accept the terms and conditions.');
        return;
    }


    var pid = $('#pid').val();
    var formData = $('#enrollment_concent_form').serialize();

    $.ajax({
        url: '/ajax/save/enrollment_consent/' + pid,
        type: 'POST',
        data: formData,
        success: function () {
            alert('Consent saved successfully.');
            window.location.href = '/enroll_question/' + pid;
        },
        error: function () {
            alert('Error saving consent.');
        }
    });
});
</script>

</body>
</html>
