<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    // Check if email exists
    $checkEmail = $conn->query("SELECT * FROM user WHERE email='$email'");
    if ($checkEmail->num_rows > 0) {
        echo "exists";
    } else {
        $sql = "INSERT INTO user (name, email, password) VALUES ('$name', '$email', '$password')";
        if ($conn->query($sql)) {
            echo "success";
        } else {
            echo "error";
        }
    }
}
?>
