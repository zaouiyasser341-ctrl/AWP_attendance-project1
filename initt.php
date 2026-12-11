//zaoui yasser
<?php
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("<p>Could not connect: " . mysqli_connect_error() . "</p>");

if (mysqli_query($dbLocalhost, "CREATE DATABASE IF NOT EXISTS attendance")) {
    echo "<p>Database 'attendance' is ready.</p>";
} else {
    die("<p>Error creating the database: " . mysqli_error($dbLocalhost) . "</p>");
}
mysqli_select_db($dbLocalhost, "attendance")
    or die("<p>Could not select the database: " . mysqli_error($dbLocalhost) . "</p>");

$sql = "CREATE TABLE IF NOT EXISTS user_account (
            user_id  INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50)  UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            email    VARCHAR(255) UNIQUE NOT NULL,
            role     ENUM('student', 'prof', 'admin') NOT NULL
        )";
echo mysqli_query($dbLocalhost, $sql)
    ? "<p>Table 'user_account' is ready.</p>"
    : "<p>Error: " . mysqli_error($dbLocalhost) . "</p>";


$sql = "CREATE TABLE IF NOT EXISTS attendance (
            session_id   INT NOT NULL,
            student_id   INT NOT NULL,
            present      TINYINT(1) NOT NULL DEFAULT 0,
            participated TINYINT(1) NOT NULL DEFAULT 0,
            PRIMARY KEY (session_id, student_id)
        )";
echo mysqli_query($dbLocalhost, $sql)
    ? "<p>Table 'attendance' is ready.</p>"
    : "<p>Error: " . mysqli_error($dbLocalhost) . "</p>";