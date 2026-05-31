<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Login required");

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sakura's Art</title>
    <link rel="stylesheet" href="chickenpaint/resources/css/chickenpaint.css">

</head>
<body>
    <h1>ChickenPaint Studio</h1>
    <input type="text" id="title" placeholder="Drawing Title">
    <button onclick="saveDrawing()">Save Drawing</button>

    <div id="paint_container"></div>

    <script src="chickenpaint/resources/js/chickenpaint.js"></script>

    <script>
const paint = new ChickenPaint({
    uiElem: document.getElementById("paint_container"),
    width: 1200,
    height: 800
});

function saveDrawing() {

    const image = paint.canvas.toDataURL("image/png");

    fetch("../api/save_drawing.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            image: image,
            title: document.getElementById("title").value
        })
    })
    .then(r => r.text())
    .then(console.log);
}
</script>


</body>
</html>