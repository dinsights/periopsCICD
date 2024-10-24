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

         .medications-container {
            margin-top: 10px;
        }

        .medications-container input {
            display: block;
            margin-bottom: 5px;
            padding: 5px;
            width: 100%;
            box-sizing: border-box;
        }

        .medications-container .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
        }

        .medications-container button {
            padding: 5px 10px;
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
                        <input type="text" name="medications[]" placeholder="Enter medication name">
                    </div>
                    <div class="button-container">
                        <button type="button" onclick="addMedicationInput()">Add</button>
                        <button type="button" onclick="removeMedicationInput()">Remove</button> <!-- This button is hidden when there's only one input -->
                    </div>

                </div>
            </div>

            </div>

            <div class="submit-btn-container">
                <button type="button" class="submit-btn" id="submit-btn">Submit</button>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS and dependencies (optional) -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        // Function to show/hide medication input container
        function toggleMedications(isTaking) {
            const container = document.getElementById('medications-container');
            if (isTaking) {
                container.style.display = 'block';  // Show container if Yes is selected
                toggleRemoveButton(); // Ensure remove button is toggled correctly
            } else {
                container.style.display = 'none';   // Hide container if No is selected
                clearMedications(); // Clear any inputs
            }
        }

        // Function to add a new medication input field
        function addMedicationInput() {
            const inputsContainer = document.getElementById('medication-inputs');
            const newInput = document.createElement('input');
            newInput.type = 'text';
            newInput.name = 'medications[]';
            newInput.placeholder = 'Enter medication name';
            inputsContainer.appendChild(newInput);

            // Check and toggle the visibility of the remove button
            toggleRemoveButton();
        }

        // Function to remove the last medication input field
        function removeMedicationInput() {
            const inputsContainer = document.getElementById('medication-inputs');
            if (inputsContainer.children.length > 1) { // Keep at least one input field
                inputsContainer.removeChild(inputsContainer.lastElementChild);
            }

            // Check and toggle the visibility of the remove button
            toggleRemoveButton();
        }

        // Function to toggle the remove button visibility
        function toggleRemoveButton() {
            const inputsContainer = document.getElementById('medication-inputs');
            const removeButton = document.querySelector('.button-container button:nth-child(2)'); // The "Remove" button
            if (inputsContainer.children.length > 1) {
                removeButton.style.display = 'inline-block'; // Show "Remove" button
            } else {
                removeButton.style.display = 'none'; // Hide "Remove" button if only one input
            }
        }

        // Function to clear all medication input fields
        function clearMedications() {
            const inputsContainer = document.getElementById('medication-inputs');
            inputsContainer.innerHTML = '';  // Remove all child elements
            addMedicationInput(); // Add one input back
            toggleRemoveButton(); // Ensure remove button is toggled correctly
        }

        document.addEventListener('DOMContentLoaded', function() {
            toggleRemoveButton(); // Call it on page load to ensure correct initial state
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
