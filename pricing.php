<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing - Malcolm Lismore Photography</title>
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
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            /* Ensure the page height is at least the height of the viewport */
        }

        .content-container {
            flex: 1;
            padding-top: 56px;
            /* Space for the fixed header (height of navbar) */
            padding-bottom: 20px;
            /* Space for the fixed footer */
            color: black;
            /* Set text color to black */
        }

        .pricing-container {
            background-color: rgba(255, 255, 255, 0.8);
            /* Add opacity to the background */
            padding: 20px;
            border-radius: 8px;
            margin: 0 auto;
            max-width: 800px;
            /* Set a max-width for better appearance */
        }

        footer {
            width: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* Semi-transparent black background */
            color: white;
            text-align: center;
            padding: 20px 0;
            position: relative;
            bottom: 0;
        }

        .counter {
            font-size: 3rem;
            font-weight: bold;
        }

        .row
        {
            padding: 10px;
        }

    </style>
</head>

<body>

    <!-- Include Navbar -->
    <?php include 'header.php'; ?>

    <!-- Main Content -->
    <div class="content-container">
        <div class="container mt-5 pricing-container">
            <h2 class="text-center mb-4">Pricing</h2>
            <p class="text-center mb-5">Explore our diverse photography packages designed to meet your needs and budget.</p>

            <div class="row">
                <!-- Scottish landscape -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header text-center bg-dark text-white">
                        Scottish landscape photography
                        </div>
                        <div class="card-body text-center">
                            <h3 class="card-title">$200</h3>
                            <p class="card-text">Ideal for nature lovers </p>
                            <ul class="list-unstyled">
                                <li>5 hours of coverage</li>
                            
                            </ul>
                            <a href="#" class="btn btn-secondary">Book Now</a>
                        </div>
                    </div>
                </div>

                <!-- Natural Wildlife-->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header text-center bg-info text-white">
                        Natural Wildlife Photography
                        </div>
                        <div class="card-body text-center">
                            <h3 class="card-title">$250</h3>
                            <p class="card-text">Perfect for nature lovers </p>
                            <ul class="list-unstyled">
                                <li>5 hours of coverage</li>
                           
                            </ul>
                            <a href="#" class="btn btn-dark">Book Now</a>
                        </div>
                    </div>
                </div>

                <!-- Coastal Birds -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header text-center bg-secondary text-white">
                        Coastal Birds Photography 
                        </div>
                        <div class="card-body text-center">
                            <h3 class="card-title">$300</h3>
                            <p class="card-text">Best for nature lovers </p>
                            <ul class="list-unstyled">
                                <li>5 hours of coverage</li>
                             
                            </ul>
                            <a href="#" class="btn btn-info">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Weddings Package  -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header text-center bg-dark text-white">
                            Weddings Package
                        </div>
                        <div class="card-body text-center">
                            <h3 class="card-title">$700</h3>
                            <p class="card-text">Ideal for Weddings </p>
                            <ul class="list-unstyled">
                                <li>full day coverage</li>

                            </ul>
                            <a href="#" class="btn btn-secondary">Book Now</a>
                        </div>
                    </div>
                </div>

                <!-- portraits Package -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header text-center bg-info text-white">
                        Portraits Photography
                        </div>
                        <div class="card-body text-center">
                            <h3 class="card-title">$400</h3>
                            <p class="card-text">Perfect for portrait lovers </p>
                            <ul class="list-unstyled">
                                <li>4 hours of coverage</li>

                            </ul>
                            <a href="#" class="btn btn-dark">Book Now</a>
                        </div>
                    </div>
                </div>

                <!-- special events -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header text-center bg-secondary text-white">
                        Special Events
                        </div>
                        <div class="card-body text-center">
                            <h3 class="card-title">$500</h3>
                            <p class="card-text">Best for special events </p>
                            <ul class="list-unstyled">
                                <li>Full day coverage</li>

                            </ul>
                            <a href="#" class="btn btn-info">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>



        </div>


    </div>
    </div>

    <!-- Include Footer -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>


</body>

</html>