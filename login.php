<?php

session_start();
require 'app/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Get user
    $stmt = $conn->prepare("
        SELECT * 
        FROM users 
        WHERE email = :email
    ");

    $stmt->execute([
        ':email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 1. Check if user exists
    if (!$user) {
        $error = "Invalid email or password.";
    }

    // 2. Check password
    elseif (!password_verify($password, $user['password'])) {
        $error = "Invalid email or password.";
    }

    // 3. Check verification
    elseif ((int)$user['verified'] !== 1) {
        $error = "Please verify your email before logging in.";
    }

    // 4. Login success
    else {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: gallery.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h1>Login</h1>

<?php if (!empty($error)): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button><br><br>
    <a href="register.php">Register</a> Or <a href="resend-verification.php">Resend verification email</a>
<p>
    <a href="forgot_password.php">
        Forgot your password?
    </a>
</p>
</form>

</body>
</html>