<?php
//mehdi Bendjaballah
session_start();                                              

if (!isset($_SESSION["user_id"], $_SESSION["role"])) {       
    header("Location: login.php");                           
    exit;
}
if ($_SESSION["role"] != "prof") {                           
    header("Location: access_denied.php");                   
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Session page</title>
 
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/attendance.js"></script>
</head>
<body>
  <h1>Advanced Web Programming - Session 2</h1>
  <p>Logged in as <?php echo htmlspecialchars($_SESSION["username"]); ?>.
     <a href="logout.php">Log out</a></p>

  <table border="1" id="attendance" data-session="2">
    <tr><th>Student ID</th><th>Last Name</th><th>First Name</th>
        <th>Present</th><th>Participated</th></tr>
    <tr data-student="1">
      <td>20240071</td><td>zaoui</td><td>yasser</td>
      <td><input type="checkbox" onchange="saveCheckbox(this, 'present')"></td>
      <td><input type="checkbox" onchange="saveCheckbox(this, 'participated')"></td>
    </tr>
    <tr data-student="2">
      <td>20240088</td><td>Bendjaballah</td><td>mehdi</td>
      <td><input type="checkbox" onchange="saveCheckbox(this, 'present')"></td>
      <td><input type="checkbox" onchange="saveCheckbox(this, 'participated')"></td>
    </tr>
    <tr data-student="3">
      <td>20240678</td><td>Mansouri</td><td>Yacine</td>
      <td><input type="checkbox" onchange="saveCheckbox(this, 'present')"></td>
      <td><input type="checkbox" onchange="saveCheckbox(this, 'participated')"></td>
    </tr>
  </table>
  <p id="status"></p>
</body>
</html>