<?php include('db.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
  <script>
  function validateLogin() {
    const email = document.forms["loginForm"]["email"].value;
    const password = document.forms["loginForm"]["password"].value;

    if (email === "" || password === "") {
      alert("Email and Password are required!");
      return false;
    }
    return true;
  }
  </script>
</head>
<body>
  <div class="container">
    <h2>Login</h2>
    <form name="loginForm" method="POST" onsubmit="return validateLogin()">
      <input type="email" name="email" placeholder="Email"><br>
      <input type="password" name="password" placeholder="Password"><br>
      <button type="submit" name="login">Login</button>
      <p>Don't have an account? <a href="register.php">Register</a></p>
    </form>

    <?php
    if (isset($_POST['login'])) {
      $email = $_POST['email'];
      $password = md5($_POST['password']);

      $sql = "SELECT * FROM user WHERE email='$email' AND password='$password'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        session_start();
        $_SESSION['name'] = $row['name'];
        header("Location: welcome.php");
      } else {
        echo "<p class='error'>Invalid email or password!</p>";
      }
    }
    ?>
  </div>
</body>
</html>
