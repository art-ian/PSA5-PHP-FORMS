<?php
// ONLY set cookies once (first visit)
if (!isset($_COOKIE["fname"])) {
    setcookie("fname", "Artainian", time() + 10, "/");
}
if (!isset($_COOKIE["mname"])) {
    setcookie("mname", "C.", time() + 20, "/");
}
if (!isset($_COOKIE["lname"])) {
    setcookie("lname", "Abulencia", time() + 30, "/");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cookies Example</title>

    <!-- Auto refresh every 5 seconds -->
    <meta http-equiv="refresh" content="5">

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .box {
            width: 400px;
            margin: auto;
            background: white;
            padding: 20px;
            margin-top: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 10px gray;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Cookie Display</h2>

    <?php
    echo "<p>";

    if (isset($_COOKIE["fname"])) {
        echo "✅ First Name: " . $_COOKIE["fname"] . "<br>";
    } else {
        echo "⏳ First Name: Waiting (10 seconds)<br>";
    }

    if (isset($_COOKIE["mname"])) {
        echo "✅ Middle Name: " . $_COOKIE["mname"] . "<br>";
    } else {
        echo "⏳ Middle Name: Waiting (20 seconds)<br>";
    }

    if (isset($_COOKIE["lname"])) {
        echo "✅ Last Name: " . $_COOKIE["lname"] . "<br>";
    } else {
        echo "⏳ Last Name: Waiting (30 seconds)<br>";
    }

    echo "</p>";
    ?>

    <p><b>Auto refresh every 5 seconds</b></p>
</div>

</body>
</html>