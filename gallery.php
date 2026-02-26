<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Malcolm Lismore Photography</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            margin: 0;
            padding: 0;
            background-image: url('images/bk1.jpg');
            /* Background image for the page */
            background-size: cover;
            background-position: center;
            overflow: hidden;
            /* Prevent scrolling */
            position: relative;
            min-height: 100vh;
            /* Ensure the page height is at least the height of the viewport */
            display: flex;
            flex-direction: column;
            color: white;
            /* Set default text color */
        }

        .content-container {
            flex: 1;
            padding-top: 56px;
            /* Space for the fixed header (height of navbar) */
            padding-bottom: 60px;
            /* Space for the fixed footer */
        }

        .gallery-container {
            background-color: rgba(255, 255, 255, 0.8);
            /* Add opacity to the background */
            padding: 20px;
            border-radius: 8px;
            border-radius: 8px;
            margin: 0 auto;
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease-in-out;
            /* Add animation */
            border-radius: 10px;
            /* Make images slightly rounded */
        }

        .card-img-top:hover {
            transform: scale(1.1);
            /* Zoom in effect on hover */
        }

        .modal-content img {
            width: 100%;
        }

        .gallery-title {
            color: black;
            /* Set the color of the Gallery title to black */
        }

        footer {
            background-color: rgba(0, 0, 0, 0.5);
            /* Semi-transparent black background */
            color: white;
            text-align: center;
            padding: 20px 0;
            width: 100%;
            position: fixed;
            bottom: 0;
        }
    </style>
</head>

<body>
<?php include 'header.php'; ?>

    <?php
    //------------DB Connection----------------
    $sever_name = "localhost";
    $db_uname = "root";
    $db_pass = "";
    $db_name = "malcom";

    $conn = mysqli_connect($sever_name, $db_uname, $db_pass, $db_name);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    } else {

        // Query to get images from the database
        $sql = "SELECT * FROM imagegallery";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo '<div class="container mt-4">';
            echo '<div class="row">';

            // Loop through the results and display images
            while ($row = $result->fetch_assoc()) {
                $image_id = $row["image_id"];
                $image_name = $row["image_name"];
                $image_path = $row["image_path"];
                $image_type = $row["image_type"];

                echo '<div class="col-md-4">';
                //echo '<div class="card mb-4 shadow-sm">';
                echo '<img src="' . $image_path . '" class="card-img-top img-fluid" alt="' . $image_name . '" style="max-height: 250px; object-fit: cover;">';
                echo '<div class="card-body">';
                echo '<h5 class="card-title">' . htmlspecialchars($image_name) . '</h5>';
                echo '</div>'; // Close card-body
                //echo '</div>'; // Close card
                echo '</div>'; // Close column
            }

            echo '</div>'; // Close row
            echo '</div>'; // Close container


            

        } else {
            echo '<p>No images found in the gallery.</p>';
        }
    }
    // Close the database connection
    $conn->close();
    ?>



    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>




</body>


</html>