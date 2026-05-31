<?php

require 'app/db.php';

$error = '';
$success = '';

$token = $_GET['token'] ?? '';

$stmt = $conn->prepare("
    SELECT id
    FROM users
    WHERE
        reset_token = :token
        AND reset_expires > NOW()
");

$stmt->execute([
    ':token' => $token
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die('Invalid or expired reset link.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($password !== $confirmPassword) {

        $error = 'Passwords do not match.';

    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {

        $error =
            'Password must be at least 8 characters and contain an uppercase letter and number.';

    } else {

        $hashedPassword =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );

        $stmt = $conn->prepare("
            UPDATE users
            SET
                password = :password,
                reset_token = NULL,
                reset_expires = NULL
            WHERE id = :id
        ");

        $stmt->execute([
            ':password' => $hashedPassword,
            ':id' => $user['id']
        ]);

        $success =
            'Password successfully changed.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>

<h1>Reset Password</h1>

<?php if ($error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;">
        <?= htmlspecialchars($success) ?>
    </p>

    <p>
        <a href="login.php">
            Login
        </a>
    </p>
<?php endif; ?>

<?php if (!$success): ?>

<form method="POST">

    <label>New Password:</label><br>

    <input
        type="password"
        name="password"
        required
    >

    <br><br>

    <label>Confirm Password:</label><br>

    <input
        type="password"
        name="confirm_password"
        required
    >

    <br><br>

    <button type="submit">
        Reset Password
    </button>

</form>

<?php endif; ?>

</body>
</html>