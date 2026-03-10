<?php
session_start();
include 'db.php';  // Your database connection file

$error_msg = "";
$success_msg = "";

if (isset($_SESSION['student_id'])) {
    // User is already logged in → fetch their data
    $student_id = $_SESSION['student_id'];

    $stmt = $conn->prepare("
        SELECT first_name, last_name, student_id, email, phone, course_enrolled, remarks 
        FROM students 
        WHERE student_id = ?
    ");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
} 
elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle login attempt
    $input_student_id = trim($_POST['student_id'] ?? '');
    $input_password   = $_POST['password'] ?? '';

    if (empty($input_student_id) || empty($input_password)) {
        $error_msg = "Please enter both Student ID and Password.";
    } else {
        $stmt = $conn->prepare("
            SELECT student_id, password_hash, first_name 
            FROM students 
            WHERE student_id = ?
        ");
        $stmt->bind_param("s", $input_student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($input_password, $row['password_hash'])) {
                // Login successful
                $_SESSION['student_id'] = $row['student_id'];
                $success_msg = "Login successful! Welcome back.";
                header("Refresh:1"); // Refresh to show dashboard
                exit;
            } else {
                $error_msg = "Invalid password. Please try again.";
            }
        } else {
            $error_msg = "No account found with that Student ID.";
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
    <title>My Institute – Student Portal</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            padding-top: 80px;
        }

        .portal-card {
            background: rgba(255, 255, 255, 0.95);
            color: #212529;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
            overflow: hidden;
            backdrop-filter: blur(8px);
            border: none;
        }

        .portal-header {
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: white;
            padding: 2.5rem 1.5rem;
            text-align: center;
        }

        .portal-header h2 {
            margin: 0;
            font-weight: 600;
        }

        .dashboard-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
        }

        .btn-login, .btn-logout {
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-login:hover, .btn-logout:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .form-label {
            font-weight: 500;
            color: #495057;
        }
    </style>
</head>
<body>

<!-- Navigation (temporary – will extract later) -->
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
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link active" href="student_portal.php">Student Portal</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">

            <div class="portal-card animate__animated animate__fadeIn animate__slow">

                <div class="portal-header">
                    <h2>Student Portal</h2>
                    <p class="lead mb-0 opacity-90">Access your account and academic information</p>
                </div>

                <div class="p-4 p-md-5">

                    <?php if (isset($student)): ?>
                        <!-- Logged-in Dashboard -->
                        <div class="text-center mb-5 animate__animated animate__fadeInDown">
                            <h3 class="fw-bold">Welcome back, <?php echo htmlspecialchars($student['first_name']); ?>!</h3>
                            <p class="text-muted">Student Portal Dashboard</p>
                        </div>

                        <div class="dashboard-info mb-4">
                            <h5 class="mb-3">Your Profile Summary</h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>Full Name:</strong></span>
                                    <span><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>Student ID:</strong></span>
                                    <span><?php echo htmlspecialchars($student['student_id']); ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>Email:</strong></span>
                                    <span><?php echo htmlspecialchars($student['email']); ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>Phone:</strong></span>
                                    <span><?php echo htmlspecialchars($student['phone']); ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>Enrolled Course:</strong></span>
                                    <span><?php echo htmlspecialchars($student['course_enrolled'] ?: 'Not specified yet'); ?></span>
                                </li>
                            </ul>
                        </div>

                        <div class="text-center">
                            <a href="logout.php" class="btn btn-outline-danger btn-lg btn-logout">
                                Logout
                            </a>
                        </div>

                        <p class="text-center mt-4 text-muted small">
                            Need help? <a href="contact.php">Contact support</a>
                        </p>

                    <?php else: ?>
                        <!-- Login Form -->
                        <?php if (!empty($error_msg)): ?>
                            <div class="alert alert-danger animate__animated animate__shakeX mb-4">
                                <?php echo htmlspecialchars($error_msg); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($success_msg)): ?>
                            <div class="alert alert-success animate__animated animate__bounceIn mb-4">
                                <?php echo htmlspecialchars($success_msg); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="needs-validation" novalidate>

                            <div class="mb-4">
                                <label for="student_id" class="form-label fw-medium">Student ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="student_id" name="student_id" required autofocus>
                            </div>

                            <div class="mb-5">
                                <label for="password" class="form-label fw-medium">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control form-control-lg" id="password" name="password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg btn-login">
                                    Sign In
                                </button>
                            </div>

                            <div class="text-center mt-4">
                                <p class="mb-2">Don't have an account yet?</p>
                                <a href="admissions.php" class="btn btn-outline-primary">
                                    Register Now
                                </a>
                            </div>

                            <p class="text-center mt-4 text-muted small">
                                <a href="#" class="text-primary">Forgot password?</a> (Coming soon)
                            </p>

                        </form>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>