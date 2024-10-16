<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeriOp HealtCare</title>
    <style>
            body {
                text-align: center; 
                margin: 0;
                padding: 0;
                background-color: white; /* Set background to white */
                font-family: Arial, sans-serif; /* Add a default font */
            }
            .container {
                max-width: 600px; /* Set a max width for the container */
                margin: auto; /* Center the container */
                padding: 40px;
                border: 1px solid #ccc; /* Light gray border */
                border-radius: 8px; /* Rounded corners */
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Shadow effect */
                background-color: #f9f9f9; /* Light gray background for the container */
            }
            img {
                width: 100%; /* Make images responsive */
                height: auto; /* Maintain aspect ratio */
                border-radius: 8px; /* Rounded corners for images */
            }
            .button-container {
                margin-top: 20px;
            }
        button {
            padding: 10px 15px; /* Add padding to buttons */
            margin: 5px; /* Space between buttons */
            border: none; /* Remove default border */
            border-radius: 5px; /* Rounded corners for buttons */
            cursor: pointer; /* Pointer cursor on hover */
            background-color: #007bff; /* Bootstrap primary color */
            color: white; /* Text color */
            transition: background-color 0.3s; /* Smooth background color transition */
        }
        button:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }
        #prevBtn, #finishBtn {
            display: none; /* Hide buttons by default */
        }
    </style> 
</head>
<body>

    <div class="container">
        <h2></h2>

        <!-- Image container -->
        <?php $image_base_url = asset('assets/images/periOp_reminders/'); ?>
        <img id="image" src="{{ $image_base_url }}/1.png" alt="Image"> 

        <!-- Buttons -->
        <div class="button-container">
            <button id="prevBtn">Previous</button>
            <button id="nextBtn">Next</button>
            <button id="finishBtn">Finish</button>
        </div>
    </div>

    <script>
        // Array of image sources
        const images = ['1.png', '2.png', '3.png'];
        let currentIndex = 0;

        // Get the image element and buttons
        const imageElement = document.getElementById('image');
        const nextBtn = document.getElementById('nextBtn');
        const prevBtn = document.getElementById('prevBtn');
        const finishBtn = document.getElementById('finishBtn');

        // Function to update image and button visibility
        function updateImageAndButtons() {
            imageElement.src = `{{ $image_base_url }}/${images[currentIndex]}`;
            prevBtn.style.display = currentIndex === 0 ? 'none' : 'inline-block';
            nextBtn.style.display = currentIndex === images.length - 1 ? 'none' : 'inline-block';
            finishBtn.style.display = currentIndex === images.length - 1 ? 'inline-block' : 'none';
        }

        // Function to go to the next image
        nextBtn.addEventListener('click', function() {
            if (currentIndex < images.length - 1) {
                currentIndex++;
            }
            updateImageAndButtons();
        });

        // Function to go to the previous image
        prevBtn.addEventListener('click', function() {
            if (currentIndex > 0) {
                currentIndex--;
            }
            updateImageAndButtons();
        });

        // Function to close the page when "Finish" is clicked
        finishBtn.addEventListener('click', function() {
            window.close(); // Close the window/tab
        });

        // Initialize the slideshow
        updateImageAndButtons();
    </script>

</body>
</html>
