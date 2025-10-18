<?php
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        echo "<script>alert('Signup successful!'); window.location.href='Sign-in.html';</script>";
    } else {
        echo "<script>alert('Signup failed! Try again.'); window.history.back();</script>";
    }
    $stmt->close();
    $conn->close();
}
?>
