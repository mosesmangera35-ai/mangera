<?php
// Database connection & session (we'll make db.php in next steps if needed)
include 'db.php';  // ← Create this file soon if not already

session_start();

$msg = "";
$msg_type = "info";  // default

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Trim inputs to avoid extra spaces
    $first_name     = trim($_POST['first_name'] ?? '');
    $last_name      = trim($_POST['last_name'] ?? '');
    $student_id     = trim($_POST['student_id'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $phone          = trim($_POST['phone'] ?? '');
    $course         = trim($_POST['course'] ?? '');
    $remarks        = trim($_POST['remarks'] ?? '');
    $password_raw   = $_POST['password'] ?? '';

    // Basic server-side validation
    if (empty($first_name) || empty($last_name) || empty($student_id) || empty($email) || empty($phone) || empty($password_raw)) {
        $msg = "Please fill in all required fields marked with *.";
        $msg_type = "danger";
    } elseif (strlen($password_raw) < 6) {
        $msg = "Password must be at least 6 characters long.";
        $msg_type = "danger";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Please enter a valid email address.";
        $msg_type = "danger";
    } else {
        // Hash password securely
        $password_hash = password_hash($password_raw, PASSWORD_DEFAULT);

        // Prepared statement to prevent SQL injection
        $stmt = $conn->prepare("
            INSERT INTO students 
            (first_name, last_name, student_id, email, phone, course_enrolled, remarks, password_hash) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("ssssssss", $first_name, $last_name, $student_id, $email, $phone, $course, $remarks, $password_hash);

        if ($stmt->execute()) {
            $msg = "Registration successful! You can now log in via the Student Portal.";
            $msg_type = "success";
        } else {
            // Common error: duplicate entry (student_id or email unique)
            if ($conn->errno == 1062) {
                $msg = "Student ID or Email already registered. Please use different details.";
            } else {
                $msg = "An error occurred: " . $stmt->error;
            }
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
    <title>My Institute – Admissions</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding-top: 80px; /* space for fixed navbar */
        }

        .form-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            overflow: hidden;
            border: none;
        }

        .form-header {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            color: white;
            padding: 2.5rem 1.5rem;
            text-align: center;
        }

        .form-header h2 {
            margin: 0;
            font-weight: 600;
        }

        .btn-submit {
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(13,110,253,0.3);
        }

        .form-label {
            font-weight: 500;
            color: #495057;
        }

        .required::after {
            content: " *";
            color: #dc3545;
        }
    </style>
</head>
<body>

<!-- Navigation (temporary inline – we'll extract to header.php later) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">My Institute</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
                <li class="nav-item"><a class="nav-link active" href="admissions.php">Admissions</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="student_portal.php">Student Portal</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <div class="form-card animate__animated animate__fadeIn animate__slow">

                <div class="form-header">
                    <h2>Student Admissions</h2>
                    <p class="lead mb-0 opacity-75">Join our community of innovators and leaders</p>
                </div>

                <div class="card-body p-4 p-md-5">

                    <?php if (!empty($msg)): ?>
                        <div class="alert alert-<?php echo $msg_type; ?> animate__animated animate__bounceIn" role="alert">
                            <?php echo htmlspecialchars($msg); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="needs-validation" novalidate>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label required">First Name</label>
                                <input type="text" class="form-control form-control-lg" id="first_name" name="first_name" required value="<?php echo htmlspecialchars($first_name ?? ''); ?>">
                            </div>

                            <div class="col-md-6">
                                <label for="last_name" class="form-label required">Last Name</label>
                                <input type="text" class="form-control form-control-lg" id="last_name" name="last_name" required value="<?php echo htmlspecialchars($last_name ?? ''); ?>">
                            </div>

                            <div class="col-12">
                                <label for="student_id" class="form-label required">Student ID / Registration Number</label>
                                <input type="text" class="form-control form-control-lg" id="student_id" name="student_id" required value="<?php echo htmlspecialchars($student_id ?? ''); ?>">
                                <div class="form-text text-muted">This will be your login ID. Must be unique.</div>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label required">Email Address</label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
                            </div>

                            <div class="col-12">
                                <label for="phone" class="form-label required">Phone Number</label>
                                <input type="tel" class="form-control form-control-lg" id="phone" name="phone" required value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                            </div>

                            <div class="col-12">
                                <label for="course" class="form-label">Course Interested In</label>
                                <select class="form-select form-select-lg" id="course" name="course">
                                    <option value="">Select a course (optional)</option>
                                    <option value="Diploma in Information Technology" <?php echo ($course ?? '') === 'Diploma in Information Technology' ? 'selected' : ''; ?>>Diploma in Information Technology</option>
                                    <option value="Certificate in Business Management" <?php echo ($course ?? '') === 'Certificate in Business Management' ? 'selected' : ''; ?>>Certificate in Business Management</option>
                                    <option value="Diploma in Hospitality & Tourism" <?php echo ($course ?? '') === 'Diploma in Hospitality & Tourism' ? 'selected' : ''; ?>>Diploma in Hospitality & Tourism</option>
                                    <option value="Other">Other (specify in remarks)</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="remarks" class="form-label">Remarks / Additional Comments</label>
                                <textarea class="form-control" id="remarks" name="remarks" rows="4"><?php echo htmlspecialchars($remarks ?? ''); ?></textarea>
                            </div>

                            <div class="col-12">
                                <label for="password" class="form-label required">Create Password</label>
                                <input type="password" class="form-control form-control-lg" id="password" name="password" required minlength="6">
                                <div class="form-text text-muted">Minimum 6 characters.</div>
                            </div>
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-primary btn-lg btn-submit">
                                Submit Application
                            </button>
                        </div>

                        <p class="text-center mt-4 text-muted small">
                            By submitting, you agree to our <a href="#" class="text-primary">Terms & Conditions</a> and <a href="#" class="text-primary">Privacy Policy</a>.
                        </p>

                    </form>

                </div>
            </div>

            <div class="text-center mt-5 text-muted">
                Already registered? <a href="student_portal.php" class="text-primary fw-medium">Login to Student Portal</a>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>