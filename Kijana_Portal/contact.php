<?php
// Include database connection
include 'db.php';

$msg = "";
$msg_type = "info";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Server-side validation
    if (empty($name) || empty($email) || empty($message)) {
        $msg = "Please fill in all required fields.";
        $msg_type = "danger";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Please enter a valid email address.";
        $msg_type = "danger";
    } elseif (strlen($message) < 10) {
        $msg = "Your message should be at least 10 characters long.";
        $msg_type = "danger";
    } else {
        // Prepared statement - safe from SQL injection
        $stmt = $conn->prepare("
            INSERT INTO contact_messages (name, email, message) 
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $msg = "Thank you! Your message has been sent successfully. We'll get back to you soon.";
            $msg_type = "success";
        } else {
            $msg = "Sorry, there was an error sending your message. Please try again later.";
            $msg_type = "danger";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Institute – Contact Us</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%);
            min-height: 100vh;
            padding-top: 80px; /* for fixed navbar */
        }

        .contact-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            border: none;
        }

        .contact-header {
            background: linear-gradient(135deg, #198754, #157347);
            color: white;
            padding: 3rem 1.5rem;
            text-align: center;
        }

        .contact-header h2 {
            margin: 0;
            font-weight: 600;
        }

        .info-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .info-box:hover {
            transform: translateY(-5px);
        }

        .info-icon {
            font-size: 2.2rem;
            color: #198754;
            margin-bottom: 0.8rem;
        }

        .btn-submit {
            padding: 0.8rem 2.5rem;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(25,135,84,0.3);
        }
    </style>
</head>
<body>

<!-- Navigation (temporary – we'll move to header.php later) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">My Institute</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="admissions.php">Admissions</a></li>
                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="student_portal.php">Student Portal</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="row g-5">

                <!-- Left: Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-card animate__animated animate__fadeInLeft animate__slow">

                        <div class="contact-header">
                            <h2>Get in Touch</h2>
                            <p class="lead mb-0 opacity-75">We're here to help with your questions</p>
                        </div>

                        <div class="p-4 p-md-5">

                            <?php if (!empty($msg)): ?>
                                <div class="alert alert-<?php echo $msg_type; ?> animate__animated animate__bounceIn mb-4" role="alert">
                                    <?php echo htmlspecialchars($msg); ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" class="needs-validation" novalidate>

                                <div class="mb-4">
                                    <label for="name" class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg" id="name" name="name" required>
                                </div>

                                <div class="mb-4">
                                    <label for="email" class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control form-control-lg" id="email" name="email" required>
                                </div>

                                <div class="mb-4">
                                    <label for="message" class="form-label fw-medium">Your Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control form-control-lg" id="message" name="message" rows="7" required></textarea>
                                    <div class="form-text text-muted mt-2">
                                        Please provide as much detail as possible so we can assist you better.
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success btn-lg btn-submit">
                                        Send Message
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

                <!-- Right: Contact Info & Map Placeholder -->
                <div class="col-lg-5">
                    <div class="animate__animated animate__fadeInRight animate__slow">

                        <div class="info-box text-center">
                            <div class="info-icon">📍</div>
                            <h5>Our Location</h5>
                            <p class="mb-1">Nairobi CBD, Kenya</p>
                            <p class="text-muted small">Example Street, Opposite University Building</p>
                        </div>

                        <div class="info-box text-center">
                            <div class="info-icon">📞</div>
                            <h5>Phone & WhatsApp</h5>
                            <p class="mb-1">+254 700 123 456</p>
                            <p class="text-muted small">Monday – Friday: 8:00 AM – 5:00 PM</p>
                        </div>

                        <div class="info-box text-center">
                            <div class="info-icon">✉️</div>
                            <h5>Email</h5>
                            <p class="mb-1">info@myinstitute.ac.ke</p>
                            <p class="text-muted small">We usually respond within 24 hours</p>
                        </div>

                        <!-- Optional: You can embed Google Maps later -->
                        <div class="info-box text-center bg-light">
                            <p class="mb-0 text-muted small">
                                <strong>Follow us on social media</strong><br>
                                Facebook • Twitter/X • Instagram
                            </p>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>