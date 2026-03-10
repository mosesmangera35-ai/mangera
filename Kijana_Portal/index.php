<?php
// We will include header.php later — for now this is standalone testable
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Institute – Home</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Google Fonts (optional but looks more professional) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #0b5ed7;
            --gray-dark: #343a40;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8f9fa;
            color: #212529;
            line-height: 1.6;
        }

        .hero {
            background: linear-gradient(rgba(13, 110, 253, 0.85), rgba(13, 110, 253, 0.92)),
                        url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') center/cover no-repeat;
            color: white;
            min-height: 80vh;
            display: flex;
            align-items: center;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.3));
        }

        .navbar {
            background: rgba(13, 110, 253, 0.95) !important;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .btn-hero {
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .feature-card {
            transition: all 0.35s ease;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .feature-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }

        .feature-icon {
            font-size: 3.2rem;
            margin-bottom: 1.2rem;
            color: var(--primary);
        }

        footer {
            background: var(--gray-dark);
            color: white;
            padding: 4rem 0 2rem;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <strong>KIJANA TECHNICAL TRAINING</strong>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="admissions.php">Admissions</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="student_portal.php">Student Portal</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero text-center">
    <div class="container position-relative animate__animated animate__fadeIn">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInUp animate__delay-1s">
                    Shape Your Future Today
                </h1>
                <p class="lead fs-4 mb-5 animate__animated animate__fadeInUp animate__delay-2s">
                    Quality education • Modern skills • Real opportunities
                </p>
                <div class="d-flex justify-content-center gap-4 flex-wrap">
                    <a href="admissions.php" class="btn btn-light btn-lg btn-hero animate__animated animate__fadeInUp animate__delay-3s">
                        Apply Now
                    </a>
                    <a href="courses.php" class="btn btn-outline-light btn-lg btn-hero animate__animated animate__fadeInUp animate__delay-3s">
                        Explore Courses
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features / Why Choose Us -->
<section class="py-5 py-lg-7 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold animate__animated animate__fadeIn">Why Choose My Institute?</h2>
            <div class="divider mx-auto mt-3" style="width:80px;height:4px;background:var(--primary);border-radius:2px;"></div>
        </div>

        <div class="row g-4 g-lg-5">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card text-center p-4 p-lg-5 bg-light h-100 animate__animated animate__fadeInUp">
                    <div class="feature-icon">📚</div>
                    <h4 class="fw-semibold mb-3">Industry-Relevant Programs</h4>
                    <p class="text-muted">Curriculum designed with input from industry leaders to ensure graduates are job-ready.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card text-center p-4 p-lg-5 bg-light h-100 animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="feature-icon">👩‍🏫</div>
                    <h4 class="fw-semibold mb-3">Experienced Lecturers</h4>
                    <p class="text-muted">Learn from qualified professionals with real-world experience and passion for teaching.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card text-center p-4 p-lg-5 bg-light h-100 animate__animated animate__fadeInUp animate__delay-2s">
                    <div class="feature-icon">🏢</div>
                    <h4 class="fw-semibold mb-3">Modern Facilities</h4>
                    <p class="text-muted">Well-equipped computer labs, library, and student support services in a conducive learning environment.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white text-center">
    <div class="container animate__animated animate__fadeIn">
        <h3 class="display-6 fw-bold mb-4">Ready to Start Your Journey?</h3>
        <p class="lead mb-4">Join hundreds of successful graduates who started right here.</p>
        <a href="admissions.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold">
            Apply Today →
        </a>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5>My Institute</h5>
                <p>Empowering futures through quality education since 2010.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Contact</h5>
                <p>
                    Nairobi, Kenya<br>
                    +254 700 123 456<br>
                    info@myinstitute.ac.ke
                </p>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="courses.php" class="text-white text-decoration-none">Courses</a></li>
                    <li><a href="admissions.php" class="text-white text-decoration-none">Admissions</a></li>
                    <li><a href="student_portal.php" class="text-white text-decoration-none">Student Portal</a></li>
                    <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>
        </div>
        <hr class="bg-white opacity-25">
        <p class="text-center mb-0 small">
            © <?php echo date("Y"); ?> My Institute. All rights reserved.
        </p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>