<?php
session_start();

// Save colors into session ONLY if not set
if (!isset($_SESSION["colors"])) {
    $_SESSION["colors"] = [
        $_POST["color1"],
        $_POST["color2"],
        $_POST["color3"],
        $_POST["color4"],
        $_POST["color5"]
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result Colors</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .color-box {
            width: 100%;
            padding: 20px;
            margin: 10px 0;
            color: white;
            font-weight: bold;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Your Favorite Colors</h2>
	<h2>The Result Colors</h2>

    <?php
    foreach ($_SESSION["colors"] as $color) {
        echo "<div class='color-box' style='background:$color'>";
        echo $color;
        echo "</div>";
    }
    ?>

    <br>
    <a href="reset.php">🔄 Reset Colors</a>
</div>

</body>
</html>