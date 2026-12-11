//zaoui yasser
<?php
require_once("database.php");
$email = mysqli_real_escape_string($dbLocalhost, $_GET["email"] ?? "");
$dbRecords = mysqli_query($dbLocalhost,
    "SELECT user_id FROM user_account WHERE email='$email'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

if (mysqli_num_rows($dbRecords) > 0) {
    echo "<span style='color:red'>Email already used</span>";
} else {
    echo "<span style='color:green'>Email available</span>";
}