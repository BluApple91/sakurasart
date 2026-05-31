<?php

session_start();
require 'app/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    // Get current user
    $stmt = $conn->prepare("
        SELECT password
        FROM users
        WHERE id = :id
    ");

    $stmt->execute([
        ':id' => $_SESSION['user_id']
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {

        $error = "User not found.";

    } elseif (!password_verify(
        $currentPassword,
        $user['password']
    )) {

        $error = "Current password is incorrect.";

    } elseif ($newPassword !== $confirmPassword) {

        $error = "Passwords do not match.";

    } elseif (strlen($newPassword) < 8) {

        $error = "Password must be at least 8 characters.";

    } else {

        $hashedPassword = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare("
            UPDATE users
            SET password = :password
            WHERE id = :id
        ");

        $stmt->execute([
            ':password' => $hashedPassword,
            ':id' => $_SESSION['user_id']
        ]);

        $success = "Password changed successfully.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
</head>
<body>

<h1>Change Password</h1>

<?php if ($error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;">
        <?= htmlspecialchars($success) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Current Password:</label><br>
    <input type="password"
           name="current_password"
           required><br><br>

    <label>New Password:</label><br>
    <input type="password"
           name="new_password"
           required><br><br>

    <label>Confirm New Password:</label><br>
    <input type="password"
           name="confirm_password"
           required><br><br>

    <button type="submit">
        Change Password
    </button>

</form>

</body>
</html>