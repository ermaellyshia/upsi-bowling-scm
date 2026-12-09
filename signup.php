<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $pass]);
        header("Location: index.php?registered=1");
    } catch (PDOException $e) {
        $error = "Email already exists.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up | UPSI Bowling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="card card-glass p-5 border-0">
                <div class="auth-header">
                    <img src="assets/img/logo.png" alt="Logo" height="80" class="mb-3">
                    <h3 class="fw-bold mb-1">Create Account</h3>
                    <p class="text-muted">Join us to start booking lanes</p>
                </div>
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">FULL NAME</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control" placeholder="e.g. user@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">PASSWORD</label>
                        <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg shadow-sm mb-3">Sign Up</button>
                    
                    <div class="text-center">
                        <span class="text-muted">Already have an account?</span> <a href="index.php" class="text-primary-custom fw-bold text-decoration-none">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
