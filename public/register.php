<?php
require '../config/db.php';
include '../includes/header.php';

/* If user is already logged in, go back */
if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = '';

/* Run only after form submit */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $address = trim($_POST['address']);
    $phone   = trim($_POST['phone']);

    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm)
    || empty($address) || empty($phone)) {
        $error = "All fields are required.";
    } elseif (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";

    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";

    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";

    } else {

        /* Check username */
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = "Username already taken.";

        } else {

            /* Check email */
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $error = "Email already registered.";

            } else {

                /* Save new user */
                $hashed = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare(
                    "INSERT INTO users (username, email, password, address, phone, role)
                   VALUES (?, ?, ?, ?, ?, 'customer')"
                );

                if ($stmt->execute([$username, $email, $hashed, $address, $phone])) {
                    $_SESSION['success'] = "Registration successful! Please login.";
                    header("Location: login.php");
                    exit;
                }

                $error = "Registration failed. Try again.";
            }
        }
    }
}
?>

<div class="form-container">
    <h3>Create Account</h3>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= clean($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required minlength="3"
                   value="<?= clean($_POST['username'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required
                   value="<?= clean($_POST['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" required
                   value="<?= clean($_POST['address'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" required
                  value="<?= clean($_POST['phone'] ?? '') ?>">
        </div>


        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required minlength="6">
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
        </div>

        <button type="submit" class="btn btn-primary">Create Account</button>
    </form>

    <p class="form-footer">
        Already have an account?
        <a href="login.php">Sign in here</a>
    </p>
</div>

<?php include '../includes/footer.php'; ?>