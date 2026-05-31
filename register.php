<?php
session_start();
require 'app/db.php';

$error = '';
$success = '';

// Generate CSRF token if missing
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF check
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('Invalid CSRF token');
    }

    // Sanitize input
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $plainPassword = $_POST['password'];

    // Validate fields
    if (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif (
    strlen($plainPassword) < 8 ||
!preg_match('/[A-Z]/', $plainPassword) ||
!preg_match('/[0-9]/', $plainPassword)
)
{
    $error =
        "Password must be at least 8 characters and contain a number and uppercase letter.";
}

    if (!$error) {

        // Check username
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);

        if ($stmt->fetch()) {
            $error = "Username already exists.";
        } else {

            // Check email
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);

            if ($stmt->fetch()) {
                $error = "Email already exists.";
            } else {

                // Create user
                $verificationToken = bin2hex(random_bytes(32));

$stmt = $conn->prepare("
    INSERT INTO users (
        username,
        email,
        password,
        verification_token,
        verified
    )
    VALUES (
        :username,
        :email,
        :password,
        :token,
        0
    )
");

$stmt->execute([
    ':username' => $username,
    ':email' => $email,
    ':password' => password_hash($plainPassword, PASSWORD_DEFAULT),
    ':token' => $verificationToken
]);

$verificationLink =
    "http://localhost/SakurasArt/verify.php?token=" . $verificationToken;

mail(
    $email,
    "Verify your Sakura's Art account",
    "Click the link below to verify your account:\n\n" . $verificationLink,
    "From: noreply@NuclearKitten.net"
);

$success = "Account created! Check your email to verify your account.";
                   
                    

                    // For local testing
                    echo '<p><a href="' . htmlspecialchars($verificationLink) . '">Verify Account (local test)</a></p>';

                    
                    
                }
            }
        }
    }

?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <p style="color:green;"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register</button>

</form>
Or <a href="login.php">Login</a>

</body>
</html>