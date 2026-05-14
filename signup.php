<?php
include 'connection.php';
if (isset($_POST['sign'])) {
  $username = $_POST['name'];
  $email    = $_POST['email'];
  $password = $_POST['password'];
  $gender   = $_POST['gender'];
  $pass     = password_hash($password, PASSWORD_DEFAULT);
  $sql      = "select * from login where email='$email'";
  $result   = mysqli_query($connection, $sql);
  if (mysqli_num_rows($result) == 1) {
    echo "<script>alert('Account already exists.')</script>";
  } else {
    $query = "insert into login(name,email,password,gender) values('$username','$email','$pass','$gender')";
    if (mysqli_query($connection, $query)) {
      header("location:signin.php");
      exit;
    } else {
      echo "<script>alert('Registration failed. Please try again.')</script>";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — Food Donate</title>
  <link rel="stylesheet" href="loginstyle.css">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
</head>
<body>
  <div class="auth-card">
    <div class="auth-logo">Food <span>Donate</span></div>
    <p class="auth-title">Create an account</p>
    <p class="auth-sub">Join us and start donating food today</p>

    <form action="" method="post">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Your full name" required>
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="you@example.com" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="password-wrap">
          <input type="password" name="password" id="password" placeholder="Create a password" required>
          <i class="uil uil-eye-slash toggle-pw" id="togglePw"></i>
        </div>
      </div>
      <div class="form-group">
        <label>Gender</label>
        <div class="radio-group">
          <label><input type="radio" name="gender" value="male" required> Male</label>
          <label><input type="radio" name="gender" value="female"> Female</label>
        </div>
      </div>
      <button type="submit" name="sign" class="auth-btn">Create Account</button>
    </form>

    <div class="auth-switch">
      Already have an account? <a href="signin.php">Sign in</a>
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
