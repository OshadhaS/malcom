<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Malcom Photography</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        .about-section {
            background-color: #C0C0C0;
            padding: 60px 0;
        }

        .about-text {
            text-align: justify;
        }

        .awards-section {
            padding: 60px 0;
        }

        .testimonial-card {
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        }

        .footer {
            background-color: #333;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>
    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="images/mal.jpg" class="img-fluid" alt="Photographer">
                </div>
                <div class="col-md-6">
                    <h2>About Malcolm Lismore</h2>
                    <p class="about-text">Malcolm Lismore is a professional photographer with over 15 years of experience in capturing life’s most special moments. From weddings to commercial shoots, his attention to detail and passion for photography has earned him a reputation as one of the best in the industry. Whether you are looking to capture your wedding day, corporate events, or artistic portrait sessions, Malcolm is dedicated to delivering timeless photos that you will cherish forever.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Awards Section -->
    <section class="awards-section text-center bg-light">
        <div class="container">
            <h2 class="mb-5">Awards & Recognitions</h2>
            <div class="row">
                <div class="col-md-4">
                    <i class="fas fa-award fa-3x"></i>
                    <h4 class="mt-3">Best Wedding Photographer 2022</h4>
                    <p>Recognized as the best wedding photographer by the Wedding Photography Guild.</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-camera-retro fa-3x"></i>
                    <h4 class="mt-3">Top Event Photographer 2021</h4>
                    <p>Awarded for excellence in capturing event moments for leading companies.</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-star fa-3x"></i>
                    <h4 class="mt-3">Photography Excellence Award 2020</h4>
                    <p>Honored by the Global Photography Association for exceptional creativity.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="container mt-5">
        <h2 class="text-center mb-4">Client Testimonials</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card testimonial-card">
                    <div class="card-body">
                        <p class="card-text">"Malcolm did an amazing job capturing our wedding day! His photos are stunning and tell the story of the day beautifully."</p>
                        <h6 class="card-subtitle mb-2 text-muted">- Jessica & John</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card testimonial-card">
                    <div class="card-body">
                        <p class="card-text">"His creativity is second to none. The portraits we got from Malcolm were exactly what we envisioned."</p>
                        <h6 class="card-subtitle mb-2 text-muted">- Sarah K.</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card testimonial-card">
                    <div class="card-body">
                        <p class="card-text">"Our corporate event was perfectly captured by Malcolm. The photos were professional and really captured the energy of the day."</p>
                        <h6 class="card-subtitle mb-2 text-muted">- Global Corp Events Team</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- FontAwesome for Icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>

</body>

</html>