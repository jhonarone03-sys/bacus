<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        header("Location: index.php");
    } else {
        $error = "Username already exists.";
    }
}
?>
<!DOCTYPE html>
<html>
<body>
<div class="login-container">
  <h2>Create Account</h2>

  <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

  <form method="POST">
      <input type="text" name="username" placeholder="Choose Username" required>
      <input type="password" name="password" placeholder="Choose Password" required>
      <button type="submit">Register</button>
  </form>

  <a href="index.php">Back to Login</a>
</div>
</body>
</html>
