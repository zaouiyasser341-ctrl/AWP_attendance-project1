//mehdi Bendjaballah
<?php
session_start();
if (!isset($_SESSION["user_id"]))   { header("Location: login.php"); exit; }
if ($_SESSION["role"] != "prof")    { header("Location: access_denied.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Professor</title></head>
<body>
  <h1>Professor page</h1>
  <p>Welcome <?php echo htmlspecialchars($_SESSION["username"]); ?>.</p>
  <p><a href="professor_session.php">Open the session page</a> | <a href="logout.php">Log out</a></p>
</body>
</html>