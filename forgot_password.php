<?php

require 'app/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);

    $stmt = $conn->prepare("
        SELECT id
        FROM users
        WHERE email = :email
    ");

    $stmt->execute([
        ':email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        $resetToken = bin2hex(random_bytes(32));

        $expires = date(
            'Y-m-d H:i:s',
            strtotime('+1 hour')
        );

        $stmt = $conn->prepare("
            UPDATE users
            SET
                reset_token = :token,
                reset_expires = :expires
            WHERE id = :id
        ");

        $stmt->execute([
            ':token' => $resetToken,
            ':expires' => $expires,
            ':id' => $user['id']
        ]);

        $resetLink =
            "http://localhost/SakurasArt/reset_password.php?token=" .
            $resetToken;

        mail(
            $email,
            'Reset Your Password',
            "Click this link to reset your password:\n\n" .
            $resetLink,
            'From: noreply@NuclearKitten.net'
        );

        // For local testing
        $message =
            'Password reset link generated:<br>' .
            '<a href="' .
            htmlspecialchars($resetLink) .
            '">Reset Password</a>';
    } else {

        // Don't reveal whether the email exists
        $message =
            'If that email exists, a reset link has been sent.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>

<h1>Forgot Password</h1>

<?php if ($message): ?>
    <p><?= $message ?></p>
<?php endif; ?>

<form method="POST">

    <label>Email:</label><br>

    <input
        type="email"
        name="email"
        required
    >

    <br><br>

    <button type="submit">
        Send Reset Link
    </button>

</form>

</body>
</html>