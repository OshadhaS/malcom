

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Malcolm Lismore Photography</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            margin: 0;
            padding: 0;
            background-image: url('images/bk1.jpg'); /* Background image for the page */
            background-size: cover;
            background-position: center;
            overflow: hidden; /* Prevent scrolling */
            position: relative;
            min-height: 100vh; /* Ensure the page height is at least the height of the viewport */
            display: flex;
            flex-direction: column;
        }
        .content-container {
            flex: 1;
            padding-top: 56px; /* Space for the fixed header (height of navbar) */
            padding-bottom: 60px; /* Space for the fixed footer */
            color: black; /* Set text color to black */
        }
        .contact-container {
            background-color: rgba(255, 255, 255, 0.8); /* Add opacity to the background */
            padding: 20px;
            border-radius: 8px;
            margin: 0 auto;
        }
        footer {
            width: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent black background */
            color: white;
            text-align: center;
            padding: 20px 0;
            position: relative;
            bottom: 0;
        }
    </style>
</head>
<body>

<!-- Include Navbar -->
<?php include 'header.php'; ?>

<!-- Main Content -->
<div class="content-container">
    <div class="container mt-5 contact-container">
        <h2>Contact Us</h2>
        <form action="submit_enquiry.php" method="POST">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea class="form-control" id="message" name="message" rows="3" required style="padding: 10px;" ></textarea>
            </div>
            <button type="submit" class="btn btn-dark" >Submit</button>
        </form>
    </div>
</div>

<!-- Include Footer -->
<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
