<?php
//zaoui yasser
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {         
    require_once("database.php");                   

    
    $username = trim($_POST["username"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";
    $role     = $_POST["role"] ?? "";

   
    if ($username == "" || $email == "" || $password == "" || $confirm == "" || $role == "") {
        $message = "All fields are required.";
    } elseif ($password != $confirm) {
        $message = "The password and the confirmation do not match.";
    } elseif (!in_array($role, ["student", "prof", "admin"])) {
        $message = "Invalid role.";
    } else {
        $u = mysqli_real_escape_string($dbLocalhost, $username);   
        $e = mysqli_real_escape_string($dbLocalhost, $email);

       
        $dbRecords = mysqli_query($dbLocalhost, "SELECT user_id FROM user_account WHERE username='$u'")
            or die("Problem reading table: " . mysqli_error($dbLocalhost));

        if (mysqli_num_rows($dbRecords) > 0) {
            $message = "This username is already taken.";
        } else {
            
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ok = mysqli_query($dbLocalhost,
                "INSERT INTO user_account (username, password, email, role) VALUES ('$u', '$hash', '$e', '$role')");

           
            if ($ok) { $message = "Account created. <a href='login.php'>Log in</a>"; }
            else     { $message = "Error: " . mysqli_error($dbLocalhost); }   
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>User Sign-up</title>
  <script src="js/getxmlhttprequest.js"></script>
  <script src="js/signup.js"></script>
</head>
<body>
  <h1>User Sign-up</h1>
  <p><?php echo $message; ?></p>

 
  <form action="signup.php" method="POST" onsubmit="return emailOk;">
    <label>Username: <input type="text" name="username" required></label><br>
    <label>Email: <input type="email" name="email" id="email" onblur="checkEmail();" required></label>
    <span id="emailMessage"></span><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <label>Confirm password: <input type="password" name="confirm" required></label><br>
    <label>Role:
      <select name="role" required>
        <option value="">Select a role</option>
        <option value="student">Student</option>
        <option value="prof">Professor</option>
        <option value="admin">Administrator</option>
      </select>
    </label><br>
    <input type="submit" value="Sign up">
  </form>
</body>
</html>