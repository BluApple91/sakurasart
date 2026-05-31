<?php
require "app/db.php";

$token = $_GET['token'] ?? '';

$stmt = $conn->prepare("
    SELECT id FROM users 
    WHERE verification_token = :token
");

$stmt->execute([':token' => $token]);
$user = $stmt->fetch();

if ($user) {

    $stmt = $conn->prepare("
        UPDATE users 
        SET verified = 1, verification_token = NULL
        WHERE id = :id
    ");

    $stmt->execute([':id' => $user['id']]);

    echo "<p>Account verified!</p>";
    echo '<p><a href="login.php">Click here to log in</a></p>';

} else {

    echo "<p>Invalid or expired token.</p>";
    echo '<p><a href="register.php">Back to registration</a></p>';

}
?>