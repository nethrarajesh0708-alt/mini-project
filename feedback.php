<?php
session_start();
include 'connection.php';
require_once 'PHPMailer/mailer.php';

if (isset($_POST['feedback'])) {
  $email   = mysqli_real_escape_string($connection, $_POST['email']);
  $name    = mysqli_real_escape_string($connection, $_POST['name']);
  $msg     = mysqli_real_escape_string($connection, $_POST['message']);

  // Save to DB
  $query     = "insert into user_feedback(name,email,message) values('$name','$email','$msg')";
  $query_run = mysqli_query($connection, $query);

  if ($query_run) {
    // 1. Send confirmation to the user
    sendEmail(
      $email, $name,
      "We received your message — Food Donate",
      contactConfirmationEmail($name, $msg)
    );

    // 2. Notify admin
    sendEmail(
      ADMIN_EMAIL, "Food Donate Admin",
      "New Contact Message from $name",
      adminContactNotificationEmail($name, $email, $msg)
    );

    header("location:contact.html?sent=1");
    exit;
  } else {
    echo '<script>alert("Message could not be saved. Please try again.")</script>';
  }
}
?>
