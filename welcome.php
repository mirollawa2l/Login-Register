<?php
session_start();
if (!isset($_SESSION['name'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Welcome <?php echo $_SESSION['name']; ?> 🎉</h2>
    <form method="POST">
      <button type="submit" name="logout">Logout</button>
    </form>
    <?php
    if (isset($_POST['logout'])) {
      session_destroy();
      header("Location: login.php");
    }
    ?>
  </div>
</body>
</html>
