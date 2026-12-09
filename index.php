<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'];

    // 1. HARDCODED ADMIN CHECK
    // You can change the admin email and password here
    if ($email === 'admin@upsi.edu.my' && $password === 'admin123') {
        $_SESSION['user_id'] = 0; // Admin doesn't need a real DB ID
        $_SESSION['role'] = 'admin';
        $_SESSION['name'] = 'System Administrator';
        
        header("Location: admin_dashboard.php");
        exit;
    } 
    
    // 2. DATABASE CHECK FOR REGULAR USERS
    else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(email) = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Check if this user is actually an admin in DB (optional safety)
            if ($user['role'] === 'admin') {
                $error = "Please use the hardcoded admin credentials.";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = 'user';
                $_SESSION['name'] = $user['full_name'];
                
                header("Location: user_dashboard.php");
                exit;
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | UPSI Bowling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <div class="auth-container">
        <div class="auth-card">
            <div class="card card-glass p-5 text-center border-0">
                <div class="auth-header">
                    <img src="assets/img/logo.png" alt="Logo" height="80" class="mb-3">
                    <h3 class="fw-bold mb-1">Welcome Back</h3>
                    <p class="text-muted">Login to book your lane</p>
                </div>
                
                <?php if(isset($error)) echo "<div class='alert alert-danger py-2'>$error</div>"; ?>

                <form method="POST" class="text-start">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control" placeholder="e.g. user@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">PASSWORD</label>
                        <div class="input-group">
                            <input type="password" name="password" id="passwordInput" class="form-control border-end-0" placeholder="Enter your password" required>
                            <span class="input-group-text bg-white border-start-0" role="button" onclick="togglePassword()">
                                <i class="bi bi-eye text-muted" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg shadow-sm mb-3">Sign In</button>
                    
                    <div class="text-center">
                        <span class="text-muted">New here?</span> <a href="signup.php" class="text-primary-custom fw-bold text-decoration-none">Create an Account</a>
                    </div>
                </form>

                <div class="mt-4 pt-3 border-top">
                    <div class="accordion accordion-flush" id="adminHint">
                        <div class="accordion-item bg-transparent">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent shadow-none p-0 text-muted small" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne">
                                    <i class="bi bi-info-circle me-2"></i>Admin Credentials
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse">
                                <div class="accordion-body p-2 small text-muted text-start bg-light rounded mt-2">
                                    <strong>Email:</strong> admin@upsi.edu.my<br>
                                    <strong>Pass:</strong> admin123
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
