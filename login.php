//zaoui yasser
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>
 
  <form action="check_login.php" method="POST">
    <label>Username: <input type="text" name="username" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <input type="submit" value="Login">
  </form>
  <p>No account yet? <a href="signup.php">Sign up</a></p>
</body>
</html>