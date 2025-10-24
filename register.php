<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register (AJAX)</title>
  <link rel="stylesheet" href="style.css">

  <script>
  function validateAndSubmit() {
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const confirm = document.getElementById("confirm").value;
    const message = document.getElementById("message");

    // Basic validations
    if (!name || !email || !password || !confirm) {
      message.innerHTML = "⚠️ All fields are required!";
      message.style.color = "red";
      return false;
    }

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
      message.innerHTML = "⚠️ Invalid email format!";
      message.style.color = "red";
      return false;
    }

    if (password !== confirm) {
      message.innerHTML = "⚠️ Passwords do not match!";
      message.style.color = "red";
      return false;
    }

    // AJAX request
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "register_action.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
      if (xhr.responseText === "exists") {
        message.innerHTML = "❌ Email already exists!";
        message.style.color = "red";
      } else if (xhr.responseText === "success") {
        message.innerHTML = "✅ Registration successful!";
        message.style.color = "green";
      } else {
        message.innerHTML = "❌ Error occurred. Try again.";
        message.style.color = "red";
      }
    };
    xhr.send("name=" + encodeURIComponent(name) + "&email=" + encodeURIComponent(email) + "&password=" + encodeURIComponent(password));

    return false; // Prevent form reload
  }
  </script>
</head>

<body>
  <div class="container">
    <h2>Register</h2>
    <form onsubmit="return validateAndSubmit();">
      <input type="text" id="name" placeholder="Full Name"><br>
      <input type="email" id="email" placeholder="Email"><br>
      <input type="password" id="password" placeholder="Password"><br>
      <input type="password" id="confirm" placeholder="Confirm Password"><br>
      <button type="submit">Register</button>
      <p id="message"></p>
      <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
  </div>
</body>
</html>
