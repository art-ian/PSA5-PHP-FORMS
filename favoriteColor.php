<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Favorite Colors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Enter 5 Favorite Colors</h2>

    <form action="resultColors.php" method="post">
        <input type="text" name="color1" placeholder="Color 1 (e.g. red)" required>
        <input type="text" name="color2" placeholder="Color 2 (e.g. blue)" required>
        <input type="text" name="color3" placeholder="Color 3" required>
        <input type="text" name="color4" placeholder="Color 4" required>
        <input type="text" name="color5" placeholder="Color 5" required>

        <input type="submit" value="Send Colors" class="btn-blue">
    </form>
</div>

</body>
</html>
``