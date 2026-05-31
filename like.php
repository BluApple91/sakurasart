<?php

session_start();
require 'app/db.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in");
}

$userId = $_SESSION['user_id'];
$drawingId = $_POST['drawing_id'];

// Check if already liked
$stmt = $conn->prepare("
    SELECT id 
    FROM likes 
    WHERE user_id = :user_id 
    AND drawing_id = :drawing_id
");

$stmt->execute([
    ':user_id' => $userId,
    ':drawing_id' => $drawingId
]);

$like = $stmt->fetch();

if ($like) {

    // Unlike
    $stmt = $conn->prepare("
        DELETE FROM likes
        WHERE user_id = :user_id
        AND drawing_id = :drawing_id
    ");

    $stmt->execute([
        ':user_id' => $userId,
        ':drawing_id' => $drawingId
    ]);

} else {

    // Like
    $stmt = $conn->prepare("
        INSERT INTO likes (user_id, drawing_id)
        VALUES (:user_id, :drawing_id)
    ");

    $stmt->execute([
        ':user_id' => $userId,
        ':drawing_id' => $drawingId
    ]);
}

echo "OK";