<?php
session_start();
include 'connection.php';
$msg = 0;
if (isset($_POST['sign'])) {
  $email    = mysqli_real_escape_string($connection, $_POST['email']);
  $password = mysqli_real_escape_string($connection, $_POST['password']);
  $sql      = "select * from login where email='$email'";
  $result   = mysqli_query($connection, $sql);
  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    if (password_verify($password, $row['password'])) {
      $_SESSION['email']  = $email;
      $_SESSION['name']   = $row['name'];
      $_SESSION['gender'] = $row['gender'];
      header("location:home.html");
      exit;
    } else { $msg = 1; }
  } else {
    echo "<script>alert('Account does not exist.')</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — Food Donate</title>
  <link rel="stylesheet" href="loginstyle.css">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
</head>
<body>
  <div class="auth-card">
    <div class="auth-logo">Food <span>Donate</span></div>
    <p class="auth-title">Welcome back!</p>
    <p class="auth-sub">Sign in to your account to continue</p>

    <?php if ($msg == 1): ?>
      <div class="error-msg">
        <i class="uil uil-exclamation-circle"></i> Incorrect password. Please try again.
      </div>
    <?php endif; ?>

    <form action="" method="post">
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="you@example.com" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="password-wrap">
          <input type="password" name="password" id="password" placeholder="Enter your password" required>
          <i class="uil uil-eye-slash toggle-pw" id="togglePw"></i>
        </div>
      </div>
      <button type="submit" name="sign" class="auth-btn">Sign In</button>
    </form>

    <div class="auth-switch">
      Don't have an account? <a href="signup.php">Register here</a>
    </div>
  </div>

  <script>
    document.getElementById('togglePw').addEventListener('click', function () {
      const pw = document.getElementById('password');
      const isText = pw.type === 'text';
      pw.type = isText ? 'password' : 'text';
      this.classList.toggle('uil-eye', isText);
      this.classList.toggle('uil-eye-slash', !isText);
    });
  </script>
</body>
</html>
