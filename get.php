<!DOCTYPE html>
<html>
<head>
    <title>GET Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>GET - Personal Info</h2>

    <form method="get">
        <input type="text" name="fname" placeholder="First Name" required>
        <input type="text" name="mname" placeholder="Middle Name" required>
        <input type="text" name="lname" placeholder="Last Name" required>
        <input type="date" name="dob" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="submit" value="Submit" class="btn-green">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "GET" && !empty($_GET)) {
        echo '<div class="result-get">';
        echo "<strong>Submitted Data:</strong><br>";
        echo "First Name: " . $_GET["fname"] . "<br>";
        echo "Middle Name: " . $_GET["mname"] . "<br>";
        echo "Last Name: " . $_GET["lname"] . "<br>";
        echo "Date of Birth: " . $_GET["dob"] . "<br>";
        echo "Address: " . $_GET["address"];
        echo '</div>';
    }
    ?>
</div>

</body>
</html>