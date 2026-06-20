<!DOCTYPE html>
<html>
<head>
    <title>POST Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>POST - Personal Info</h2>

    <form method="post">
        <input type="text" name="fname" placeholder="First Name" required>
        <input type="text" name="mname" placeholder="Middle Name" required>
        <input type="text" name="lname" placeholder="Last Name" required>
        <input type="date" name="dob" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="submit" value="Submit" class="btn-blue">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo '<div class="result-post">';
        echo "<strong>Submitted Data:</strong><br>";
        echo "First Name: " . $_POST["fname"] . "<br>";
        echo "Middle Name: " . $_POST["mname"] . "<br>";
        echo "Last Name: " . $_POST["lname"] . "<br>";
        echo "Date of Birth: " . $_POST["dob"] . "<br>";
        echo "Address: " . $_POST["address"];
        echo '</div>';
    }
    ?>
</div>

</body>
</html>