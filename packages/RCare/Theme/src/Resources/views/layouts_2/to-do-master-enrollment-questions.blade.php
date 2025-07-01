<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Periop Ortho</title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico')}}">
    <link rel="stylesheet" href="{{ asset('assets/styles/external-css/fonts-googleapis.css')}}">
    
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

        .question {
            margin-bottom: 20px;
        }

        .question label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        /* .options {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
        } */

        .medication-input {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .medication-input input {
            flex: 1;
            padding: 5px;
            margin-right: 10px;
        }

        .plus-icon, .remove-icon {
            font-size: 20px;
            color: #007bff;
            cursor: pointer;
            margin-left: 10px;
        }

        .plus-icon:hover, .remove-icon:hover {
            color: #0056b3;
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

        h2 { font-size: 1rem; }

@media (min-width: 576px) {
    h2  { font-size: 1rem; }
}
@media (min-width: 768px) {
    h2  { font-size: 1rem; }
}
@media (min-width: 992px) {
    h2 { font-size: 1.2rem; }
}
@media (min-width: 1200px) {
    h2  { font-size: 1.5rem; }
}
    </style>
</head>
<body>
    <div class="container" id="success" style="display:none"><h5 style="color: green;text-align: center;">Thank you for choosing Periop Ortho as your care coordinator in partnership with your physician. We have received your enrollment consent successfully. </h5></div>
    <div class="container" id="saved">
        <h1>Welcome, <?php echo $patient[0]->fname;?> <?php echo $patient[0]->lname;?> <?php echo $patient[0]->suffix;?>! 👋</h1>
        <p>Please answers the following questions.</p>
        <form action="" method="post" id="enrollment_questions_form" name="enrollment_questions_form">
            @csrf <!-- Laravel CSRF Token -->
            <input type="hidden" name="pid" id="pid" value="<?php echo $patient[0]->pid ?>">

            <div class="section">
                <h3>Health Questionnaire</h3>
                <div class="question">
                <label>Do you have diabetes?</label>
                <div class="options">
                    <label>
                        <input type="radio" name="diabetes" value="1" required> Yes
                    </label>
                    <label>
                        <input type="radio" name="diabetes" value="0" required> No
                    </label>
                </div>
            </div>
            <div class="question">
                <label>Do you have high blood pressure?</label>
                <div class="options">
                    <label>
                        <input type="radio" name="blood_pressure" value="1" required> Yes
                    </label>
                    <label>
                        <input type="radio" name="blood_pressure" value="0" required> No
                    </label>
                </div>
            </div>
            <div class="question">
                <label>Do you smoke?</label>
                <div class="options">
                    <label>
                        <input type="radio" name="smoke" value="1" required> Yes
                    </label>
                    <label>
                        <input type="radio" name="smoke" value="0" required> No
                    </label>
                </div>
            </div>
            
            <div class="question">
                <label>Are you currently taking any medications?</label>
                <div class="options">
                    <label>
                        <input type="radio" name="any_medications" value="1" required onclick="toggleMedications(true)">
                        Yes
                    </label>
                    <label>
                        <input type="radio" name="any_medications" value="0" required onclick="toggleMedications(false)">
                        No
                    </label>
                </div>
                <div id="medications-container" class="medications-container" style="display:none;">
                    <div id="medication-inputs">
                        <div class="medication-input">
                            <input type="text" name="medications[]" placeholder="Enter medication name">
                            <i class="fas fa-minus-circle remove-icon" style ="color:red" onclick="removeSpecificInput(this)" title="Remove Medication"></i>
                        </div>

                    </div>
                    <div class="button-container">
                        <i class="fas fa-plus-circle plus-icon" id="plus_icon_medication_btn" onclick="addMedicationInput()" title="Add Medication"></i>
                    </div>
                </div>

            </div>
            </div>

            <div class="submit-btn-container">
                <button type="button" class="submit-btn" id="submit-btn">Submit</button>
            </div>
        </form>
    </div>

    <!-- Add this in the <head> section -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Bootstrap JS and dependencies (optional) -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>

        function toggleMedications(show) {
        const medicationsContainer = document.getElementById("medications-container");
        const medicationInputs = document.getElementById("medication-inputs");

        if (show) {
            medicationsContainer.style.display = "block";
            // Ensure at least one input is present
            if (medicationInputs.childElementCount === 0) {
                addMedicationInput();
            }
        } else {
            medicationsContainer.style.display = "none";
            // Clear all inputs if "No" is selected
            medicationInputs.innerHTML = '';
        }
        updateRemoveButtons(); // Update visibility of "Remove" buttons
    }

    function addMedicationInput() {
        const medicationInputs = document.getElementById("medication-inputs");

        const newInputDiv = document.createElement("div");
        newInputDiv.className = "medication-input";

        newInputDiv.innerHTML = `
            <input type="text" name="medications[]" placeholder="Enter medication name">
            <i class="fas fa-minus-circle remove-icon" style ="color:red" onclick="removeSpecificInput(this)" title="Remove Medication"></i>
        `;

        medicationInputs.appendChild(newInputDiv);
        updateRemoveButtons(); // Update visibility of "Remove" buttons
    }

    function removeSpecificInput(button) {
        const inputDiv = button.parentNode;
        const medicationInputs = document.getElementById("medication-inputs");

        if (medicationInputs.childElementCount > 1) {
            medicationInputs.removeChild(inputDiv);
        } else {
            alert("At least one medication input is required.");
        }
        updateRemoveButtons(); // Update visibility of "Remove" buttons
    }

    function updateRemoveButtons() {
        const medicationInputs = document.getElementById("medication-inputs");
        const removeButtons = medicationInputs.querySelectorAll(".remove-icon");

        // Show "Remove" button only if there is more than one input
        removeButtons.forEach(button => {
            button.style.display = removeButtons.length > 1 ? "inline-block" : "none";
        });
    }

    // Initialize the "Remove" button visibility on page load
    document.addEventListener("DOMContentLoaded", () => {
        updateRemoveButtons();
    });

        
        $(document).ready(function () {
            $('#submit-btn').on('click', function (e) {
                e.preventDefault();
                var pid = $("#pid").val(); 
                // Check if the checkbox is checked
                // if (!$('#enrollment_consent').is(':checked')) {
                //     alert('Please accept the terms and conditions.');
                //     return;
                // }
                // Serialize form data
                var formData = $('#enrollment_questions_form').serialize();
                $.ajax({
                    url: '/ajax/save/enroll_question/'+pid, // Replace with your actual backend URL
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        $("#saved").hide();
                        $("#success").show();
                        // window.location.href = '/enroll_question/'+pid; 
                        window.location.href = '/questionnaire_response'; 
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
