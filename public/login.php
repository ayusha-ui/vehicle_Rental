<?php
require '../config/db.php';
include '../includes/header.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {

        // Fetch user from database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Check password
        if ($user && password_verify($password, $user['password'])) {

            // Store user info in session
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['success']  = "Welcome back, {$user['username']}!";

            header("Location: index.php");
            exit;
        }

        $error = "Invalid username or password.";
    }
}
?>

<div class="form-container">
    <h3>Login</h3>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= clean($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Username</label>
            <input type="text"
                   name="username"
                   required
                   value="<?= clean($_POST['username'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p class="form-footer">
        Don't have an account?
        <a href="register.php">Create one here</a>
    </p>
</div>

<?php include '../includes/footer.php'; ?>