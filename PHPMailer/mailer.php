<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/Exception.php';
require_once __DIR__ . '/PHPMailer.php';
require_once __DIR__ . '/SMTP.php';
require_once __DIR__ . '/config.php';

function sendEmail($toEmail, $toName, $subject, $htmlBody) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USERNAME;
        $mail->Password   = MAIL_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_PORT;

        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($toEmail, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// ── Email Templates ────────────────────────────────────────────────────

function contactConfirmationEmail($name, $message) {
    return "
    <div style='font-family:Poppins,sans-serif;max-width:600px;margin:auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08)'>
      <div style='background:#06C167;padding:32px;text-align:center'>
        <h1 style='color:#fff;margin:0;font-size:24px'>Food <span style='color:#000'>Donate</span></h1>
        <p style='color:rgba(255,255,255,0.85);margin:8px 0 0;font-size:14px'>Sri Venkateswara College of Engineering</p>
      </div>
      <div style='padding:32px'>
        <h2 style='color:#111;font-size:20px;margin-bottom:8px'>Hi $name! 👋</h2>
        <p style='color:#555;font-size:15px;line-height:1.7'>Thank you for reaching out to us. We've received your message and will get back to you within <strong>24 hours</strong>.</p>
        <div style='background:#f5f5f5;border-left:4px solid #06C167;padding:16px;border-radius:8px;margin:20px 0'>
          <p style='color:#333;font-size:14px;margin:0'><strong>Your message:</strong><br>$message</p>
        </div>
        <p style='color:#555;font-size:14px;line-height:1.7'>In the meantime, you can:</p>
        <ul style='color:#555;font-size:14px;line-height:2'>
          <li>🍱 <a href='http://localhost/food-waste-management-system/fooddonateform.php' style='color:#06C167'>Donate food</a> to those in need</li>
          <li>📍 Check nearby NGOs on our <a href='http://localhost/food-waste-management-system/home.html' style='color:#06C167'>home page map</a></li>
        </ul>
        <div style='margin-top:28px;padding-top:20px;border-top:1px solid #eee;text-align:center;color:#aaa;font-size:12px'>
          Food Donate &copy; 2026 &nbsp;|&nbsp; Sri Venkateswara College of Engineering, Sriperumbudur
        </div>
      </div>
    </div>";
}

function adminContactNotificationEmail($name, $email, $message) {
    return "
    <div style='font-family:Poppins,sans-serif;max-width:600px;margin:auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08)'>
      <div style='background:#111;padding:32px;text-align:center'>
        <h1 style='color:#06C167;margin:0;font-size:22px'>New Contact Message</h1>
        <p style='color:#aaa;margin:8px 0 0;font-size:13px'>Food Donate Admin Notification</p>
      </div>
      <div style='padding:32px'>
        <table style='width:100%;border-collapse:collapse;font-size:14px'>
          <tr><td style='padding:10px;background:#f9f9f9;font-weight:600;width:30%'>Name</td><td style='padding:10px;border-bottom:1px solid #eee'>$name</td></tr>
          <tr><td style='padding:10px;background:#f9f9f9;font-weight:600'>Email</td><td style='padding:10px;border-bottom:1px solid #eee'><a href='mailto:$email' style='color:#06C167'>$email</a></td></tr>
          <tr><td style='padding:10px;background:#f9f9f9;font-weight:600'>Message</td><td style='padding:10px'>$message</td></tr>
        </table>
        <div style='margin-top:24px;text-align:center'>
          <a href='mailto:$email' style='background:#06C167;color:#fff;padding:12px 28px;border-radius:50px;text-decoration:none;font-weight:600;font-size:14px'>Reply to $name</a>
        </div>
      </div>
    </div>";
}

function donationConfirmationEmail($name, $food, $category, $quantity, $address, $district) {
    return "
    <div style='font-family:Poppins,sans-serif;max-width:600px;margin:auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08)'>
      <div style='background:#06C167;padding:32px;text-align:center'>
        <h1 style='color:#fff;margin:0;font-size:24px'>Food <span style='color:#000'>Donate</span></h1>
        <p style='color:rgba(255,255,255,0.85);margin:8px 0 0;font-size:14px'>Donation Confirmed! 🎉</p>
      </div>
      <div style='padding:32px'>
        <h2 style='color:#111;font-size:20px;margin-bottom:4px'>Thank you, $name! 💚</h2>
        <p style='color:#555;font-size:15px;line-height:1.7'>Your food donation has been received. Our team will arrange a <strong>free door-to-door pickup</strong> shortly.</p>
        <div style='background:#f0fdf7;border-radius:12px;padding:20px;margin:20px 0'>
          <h3 style='color:#06C167;margin:0 0 14px;font-size:16px'>📦 Donation Details</h3>
          <table style='width:100%;font-size:14px;border-collapse:collapse'>
            <tr><td style='padding:8px 0;color:#888;width:40%'>Food Name</td><td style='color:#333;font-weight:600'>$food</td></tr>
            <tr><td style='padding:8px 0;color:#888'>Category</td><td style='color:#333;font-weight:600'>$category</td></tr>
            <tr><td style='padding:8px 0;color:#888'>Quantity</td><td style='color:#333;font-weight:600'>$quantity</td></tr>
            <tr><td style='padding:8px 0;color:#888'>District</td><td style='color:#333;font-weight:600'>$district</td></tr>
            <tr><td style='padding:8px 0;color:#888'>Pickup Address</td><td style='color:#333;font-weight:600'>$address</td></tr>
          </table>
        </div>
        <div style='background:#fff3cd;border-radius:8px;padding:14px;font-size:13px;color:#856404'>
          ⏰ <strong>What happens next?</strong> An admin will review your donation and assign a delivery person. You'll be contacted for pickup coordination.
        </div>
        <div style='margin-top:28px;text-align:center'>
          <a href='http://localhost/food-waste-management-system/profile.php' style='background:#06C167;color:#fff;padding:12px 28px;border-radius:50px;text-decoration:none;font-weight:600;font-size:14px'>View My Donations →</a>
        </div>
        <div style='margin-top:28px;padding-top:20px;border-top:1px solid #eee;text-align:center;color:#aaa;font-size:12px'>
          Food Donate &copy; 2026 &nbsp;|&nbsp; Sri Venkateswara College of Engineering, Sriperumbudur
        </div>
      </div>
    </div>";
}

function adminDonationNotificationEmail($donorName, $donorEmail, $food, $category, $quantity, $address, $district, $phoneno) {
    return "
    <div style='font-family:Poppins,sans-serif;max-width:600px;margin:auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08)'>
      <div style='background:#111;padding:32px;text-align:center'>
        <h1 style='color:#06C167;margin:0;font-size:22px'>🍱 New Food Donation!</h1>
        <p style='color:#aaa;margin:8px 0 0;font-size:13px'>Food Donate Admin Notification</p>
      </div>
      <div style='padding:32px'>
        <p style='color:#555;font-size:14px'>A new donation has been submitted. Please review and assign a delivery person.</p>
        <table style='width:100%;border-collapse:collapse;font-size:14px;margin-top:16px'>
          <tr style='background:#f9f9f9'><td style='padding:10px;font-weight:600;width:35%'>Donor Name</td><td style='padding:10px'>$donorName</td></tr>
          <tr><td style='padding:10px;font-weight:600;border-bottom:1px solid #eee'>Donor Email</td><td style='padding:10px;border-bottom:1px solid #eee'><a href='mailto:$donorEmail' style='color:#06C167'>$donorEmail</a></td></tr>
          <tr style='background:#f9f9f9'><td style='padding:10px;font-weight:600'>Phone</td><td style='padding:10px'>$phoneno</td></tr>
          <tr><td style='padding:10px;font-weight:600;border-bottom:1px solid #eee'>Food</td><td style='padding:10px;border-bottom:1px solid #eee'>$food</td></tr>
          <tr style='background:#f9f9f9'><td style='padding:10px;font-weight:600'>Category</td><td style='padding:10px'>$category</td></tr>
          <tr><td style='padding:10px;font-weight:600;border-bottom:1px solid #eee'>Quantity</td><td style='padding:10px;border-bottom:1px solid #eee'>$quantity</td></tr>
          <tr style='background:#f9f9f9'><td style='padding:10px;font-weight:600'>District</td><td style='padding:10px'>$district</td></tr>
          <tr><td style='padding:10px;font-weight:600'>Pickup Address</td><td style='padding:10px'>$address</td></tr>
        </table>
        <div style='margin-top:24px;text-align:center'>
          <a href='http://localhost/food-waste-management-system/admin/admin.php' style='background:#06C167;color:#fff;padding:12px 28px;border-radius:50px;text-decoration:none;font-weight:600;font-size:14px'>Go to Admin Dashboard →</a>
        </div>
      </div>
    </div>";
}
?>
