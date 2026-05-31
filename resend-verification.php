<?php
session_start();
require "app/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];

    $stmt = $pdo->prepare("
        SELECT * FROM users 
        WHERE email = :email
    ");

    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("No account found.");
    }

    if ($user['verified'] == 1) {
        die("Account already verified.");
    }

    // create new token
    $token = bin2hex(random_bytes(32));

    $stmt = $pdo->prepare("
        UPDATE users 
        SET verification_token = :token
        WHERE id = :id
    ");

    $stmt->execute([
        ':token' => $token,
        ':id' => $user['id']
    ]);

    // send email
    $link = "http://localhost/SakurasArt/verify.php?token=$token";

    mail($email, "New verification link", "Click here:\n$link");

    echo "New verification email sent!";
}
?>

<form method="POST">
    <input type="email" name="email" placeholder="Your email" required>
    <button type="submit">Resend verification email</button>
</form>