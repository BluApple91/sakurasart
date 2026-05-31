<?php

session_start();
require "app/db.php";

/**
 * Get all drawings with username + like count
 */
$stmt = $conn->query("
    SELECT 
        drawings.id,
        drawings.title,
        drawings.filename,
        drawings.user_id,
        users.username,
        COUNT(likes.id) AS like_count
    FROM drawings
    JOIN users ON drawings.user_id = users.id
    LEFT JOIN likes ON drawings.id = likes.drawing_id
    GROUP BY 
        drawings.id,
        drawings.title,
        drawings.filename,
        drawings.user_id,
        users.username
    ORDER BY drawings.id DESC
");

$drawings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gallery</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 800px;
            margin: auto;
        }

        .card {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        img {
            max-width: 100%;
            border-radius: 6px;
        }

        .topbar {
            margin-bottom: 20px;
        }

        .comment {
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>🎨 Gallery</h1>

    <!-- TOP BAR -->
    <div class="topbar">
        <?php if (isset($_SESSION['user_id'])): ?>
            Logged in as <b><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></b> |
            <a href="draw.php">Draw</a> |
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>

    <hr>

    <!-- DRAWINGS LOOP -->
    <?php foreach ($drawings as $drawing): ?>

        <div class="card">

            <!-- IMAGE -->
            <img src="uploads/<?= htmlspecialchars($drawing['filename']) ?>" alt="drawing">

            <!-- TITLE -->
            <h2><?= htmlspecialchars($drawing['title'] ?? 'No title') ?></h2>

            <!-- USER -->
            <p>
                by <b><?= htmlspecialchars($drawing['username'] ?? 'Unknown user') ?></b>
            </p>

            <!-- LIKES -->
            <p>❤️ <?= (int)$drawing['like_count'] ?> likes</p>

            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST" action="like.php">
                    <input type="hidden" name="drawing_id" value="<?= (int)$drawing['id'] ?>">
                    <button type="submit">Like / Unlike</button>
                </form>
            <?php endif; ?>

            <hr>

            <!-- COMMENTS -->
            <h3>💬 Comments</h3>

            <?php
            $stmt = $conn->prepare("
                SELECT comments.comment, comments.created_at, users.username
                FROM comments
                JOIN users ON comments.user_id = users.id
                WHERE comments.drawing_id = :id
                ORDER BY comments.created_at DESC
            ");

            $stmt->execute([
                ':id' => $drawing['id']
            ]);

            $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <?php if ($comments): ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment">
                        <b><?= htmlspecialchars($comment['username'] ?? 'User') ?>:</b>
                        <?= htmlspecialchars($comment['comment'] ?? '') ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p><i>No comments yet</i></p>
            <?php endif; ?>

            <!-- COMMENT FORM -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST" action="comment.php">
                    <input type="hidden" name="drawing_id" value="<?= (int)$drawing['id'] ?>">

                    <input 
                        type="text" 
                        name="comment" 
                        placeholder="Write a comment..."
                        required
                        style="width: 70%; padding: 5px;"
                    >

                    <button type="submit">Post</button>
                </form>
            <?php else: ?>
                <p><i>Login to comment</i></p>
            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</div>

</body>
</html>