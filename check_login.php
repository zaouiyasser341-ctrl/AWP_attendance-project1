<?php
//zaoui yasser
require_once("database.php");                                       

$username = mysqli_real_escape_string($dbLocalhost, $_POST["username"] ?? ""); 
$password = $_POST["password"] ?? "";

$dbRecords = mysqli_query($dbLocalhost,
    "SELECT * FROM user_account WHERE username='$username'")        
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

if (mysqli_num_rows($dbRecords) == 1) {                              
    $arrRecord = mysqli_fetch_assoc($dbRecords);

    if (password_verify($password, $arrRecord["password"])) {        
        session_start();                                             
        session_regenerate_id(true);                                 
        $_SESSION["user_id"]  = $arrRecord["user_id"];
        $_SESSION["username"] = $arrRecord["username"];
        $_SESSION["role"]     = $arrRecord["role"];

        if ($arrRecord["role"] == "student")  { header("Location: student.php"); }
        elseif ($arrRecord["role"] == "prof") { header("Location: professor.php"); }
        else                                  { header("Location: admin.php"); }
        exit;                                                       
    }
}

echo "Incorrect username or password. <a href='login.php'>Try again</a>";