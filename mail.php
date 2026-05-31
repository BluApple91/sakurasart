function sendVerificationEmail($email, $token) {

    $link = "http://localhost/SakurasArt/verify.php?token=" . $token;

    $subject = "Verify your account";
    $message = "Click to verify your account:\n\n" . $link;

    mail($email, $subject, $message);
}