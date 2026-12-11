<?php
//mehdi Bendjaballah

session_start();
if (($_SESSION["role"] ?? "") != "prof") { die("Not allowed"); }

require_once("database.php");

$field = $_POST["field"] ?? "";
if ($field != "present" && $field != "participated") { die("Bad field"); } 

$value     = (int) ($_POST["value"] ?? 0);
$sessionId = (int) ($_POST["session_id"] ?? 0);
$studentId = (int) ($_POST["student_id"] ?? 0);


mysqli_query($dbLocalhost,
    "INSERT INTO attendance (session_id, student_id, $field)
     VALUES ($sessionId, $studentId, $value)
     ON DUPLICATE KEY UPDATE $field = $value")
    or die("Problem saving: " . mysqli_error($dbLocalhost));

echo "Saved";