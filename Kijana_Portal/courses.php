<?php
// No database needed for this static page, but include header/db if you start using it later
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Institute – Courses</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding-top: 80px; /* space for fixed navbar */
        }

        .course-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.35s ease;
            background: white;
        }

        .course-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        .course-img {
            height: 220px;
            object-fit: cover;
            width: 100%;
        }

        .card-title {
            font-weight: 600;
            color: #0d6efd;
        }

        .btn-enroll {
            transition: all 0.3s ease;
        }

        .btn-enroll:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(13,110,253,0.25);
        }

        .section-title {
            font-weight: 700;
            color: #212529;
        }
    </style>
</head>
<body>

<!-- Navigation (temporary – will move to header.php later) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">My Institute</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="courses.php">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="admissions.php">Admissions</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="student_portal.php">Student Portal</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container py-5">
    <div class="text-center mb-5 animate__animated animate__fadeInDown">
        <h1 class="display-5 fw-bold section-title">Our Courses</h1>
        <p class="lead text-muted">Choose from quality programs designed for real-world success</p>
        <div class="divider mx-auto" style="width:100px; height:4px; background:#0d6efd; border-radius:2px;"></div>
    </div>

    <div class="row g-4 g-lg-5 justify-content-center">

        <!-- Course 1: IT -->
        <div class="col-md-6 col-lg-4">
            <div class="course-card h-100 animate__animated animate__zoomIn">
                <img src="https://cec.fiu.edu/degrees-programs/_assets/images/undergraduate/classroom-fiu-cec.webp" class="course-img" alt="IT Classroom">
                <div class="card-body p-4">
                    <h5 class="card-title">Diploma in Information Technology</h5>
                    <p class="card-text text-muted">
                        Build strong foundations in programming, networking, database management, web development, and cybersecurity. 
                        Ideal for those seeking careers in software development, IT support, or system administration.
                    </p>
                    <ul class="list-unstyled text-muted small mb-3">
                        <li><strong>Duration:</strong> 2 years</li>
                        <li><strong>Mode:</strong> Full-time / Part-time</li>
                        <li><strong>Key Skills:</strong> Python, Networking, Databases, Web Tech</li>
                    </ul>
                    <a href="admissions.php" class="btn btn-primary btn-enroll w-100">Enroll Now</a>
                </div>
            </div>
        </div>

        <!-- Course 2: Business Management -->
        <div class="col-md-6 col-lg-4">
            <div class="course-card h-100 animate__animated animate__zoomIn animate__delay-1s">
                <img src="https://www.chicagobooth.edu/-/media/project/chicago-booth/mba/academic-experience/the-classroom-experience/chicago-booth-classroom.jpg?cx=0.6&cy=0.33&cw=940&ch=749&hash=974E0B9E5ECFA2783B220A35204F8C70" class="course-img" alt="Business Lecture">
                <div class="card-body p-4">
                    <h5 class="card-title">Certificate in Business Management</h5>
                    <p class="card-text text-muted">
                        Gain essential knowledge in accounting, marketing, entrepreneurship, human resource management, and business strategy. 
                        Perfect for aspiring managers, entrepreneurs, or professionals looking to advance in the corporate world.
                    </p>
                    <ul class="list-unstyled text-muted small mb-3">
                        <li><strong>Duration:</strong> 1 year</li>
                        <li><strong>Mode:</strong> Full-time / Evening</li>
                        <li><strong>Key Skills:</strong> Leadership, Finance Basics, Marketing, Strategy</li>
                    </ul>
                    <a href="admissions.php" class="btn btn-primary btn-enroll w-100">Enroll Now</a>
                </div>
            </div>
        </div>

        <!-- Course 3: Hospitality & Tourism -->
        <div class="col-md-6 col-lg-4">
            <div class="course-card h-100 animate__animated animate__zoomIn animate__delay-2s">
                <img src="https://aaft.com/blog/wp-content/uploads/2025/03/136429.jpg" class="course-img" alt="Hospitality Training">
                <div class="card-body p-4">
                    <h5 class="card-title">Diploma in Hospitality & Tourism</h5>
                    <p class="card-text text-muted">
                        Hands-on training in hotel operations, tour guiding, customer service, event planning, and sustainable tourism practices. 
                        Designed for careers in hotels, travel agencies, airlines, and event management.
                    </p>
                    <ul class="list-unstyled text-muted small mb-3">
                        <li><strong>Duration:</strong> 2 years</li>
                        <li><strong>Mode:</strong> Full-time with internships</li>
                        <li><strong>Key Skills:</strong> Guest Service, Event Coordination, Tourism Marketing</li>
                    </ul>
                    <a href="admissions.php" class="btn btn-primary btn-enroll w-100">Enroll Now</a>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-5 animate__animated animate__fadeIn">
        <p class="lead mb-4">Ready to start your journey?</p>
        <a href="admissions.php" class="btn btn-lg btn-primary px-5 py-3">
            Apply Today →
        </a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>