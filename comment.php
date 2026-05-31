<?php

session_start();
require 'app/db.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in");
}

$userId = $_SESSION['user_id'];
$drawingId = $_POST['drawing_id'];
$comment = trim($_POST['comment']);

if ($comment === '') {
    die("Empty comment");
}

$stmt = $conn->prepare("
    INSERT INTO comments (user_id, drawing_id, comment)
    VALUES (:user_id, :drawing_id, :comment)
");

$stmt->execute([
    ':user_id' => $userId,
    ':drawing_id' => $drawingId,
    ':comment' => $comment
]);

header("Location: gallery.php");
exit();